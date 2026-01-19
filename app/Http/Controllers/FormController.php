<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\FormField;
use App\Models\FormSubmission;
use App\Services\DynamicFormService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FormController extends Controller
{
    protected $formService;

    public function __construct(DynamicFormService $formService)
    {
        $this->formService = $formService;
    }

    /**
     * Display a listing of the forms.
     */
    public function index(Request $request)
    {
        $this->checkPermission('view', 'forms.index');

        $query = Form::withCount(['fields', 'submissions']);

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('slug', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->status);
        }

        $forms = $query->latest()->paginate(15);

        return view('forms.index', compact('forms'));
    }

    /**
     * Show the form for creating a new form.
     */
    public function create()
    {
        $this->checkPermission('insert', 'forms.create');

        $fieldTypes = [
            'text' => 'نص',
            'textarea' => 'نص طويل',
            'number' => 'رقم',
            'email' => 'بريد إلكتروني',
            'tel' => 'هاتف',
            'date' => 'تاريخ',
            'datetime' => 'تاريخ ووقت',
            'select' => 'قائمة منسدلة',
            'radio' => 'خيارات راديو',
            'checkbox' => 'مربع اختيار',
            'file' => 'ملف',
            'image' => 'صورة',
            'password' => 'كلمة مرور',
            'hidden' => 'مخفي',
            'url' => 'رابط'
        ];

        return view('forms.create', compact('fieldTypes'));
    }

    /**
     * Store a newly created form in storage.
     */
    public function store(Request $request)
    {
        $this->checkPermission('insert', 'forms.store');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'fields' => 'required|array|min:1',
            'fields.*.field_name' => 'required|string|max:255',
            'fields.*.label' => 'required|string|max:255',
            'fields.*.field_type' => 'required|string|in:text,textarea,number,email,tel,date,datetime,select,radio,checkbox,file,image,password,hidden,url',
            'fields.*.sort_order' => 'nullable|integer|min:0',
            'fields.*.is_required' => 'boolean',
            'fields.*.placeholder' => 'nullable|string|max:255',
            'fields.*.default_value' => 'nullable|string|max:255',
            'fields.*.max_length' => 'nullable|integer|min:1',
            'fields.*.help_text' => 'nullable|string',
            'fields.*.options' => 'nullable|string', // JSON string for select/radio/checkbox
        ]);

        try {
            // Generate slug and table name
            $slug = Str::slug($validated['name'], '-');
            $tableName = 'form_' . Str::snake($validated['name']);
            
            // Ensure unique slug
            $originalSlug = $slug;
            $counter = 1;
            while (Form::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }

            // Ensure unique table name
            $originalTableName = $tableName;
            $counter = 1;
            while (DB::getSchemaBuilder()->hasTable($tableName)) {
                $tableName = $originalTableName . '_' . $counter;
                $counter++;
            }

            // Prepare fields for table creation
            $fieldsForTable = [];
            foreach ($validated['fields'] as $fieldData) {
                $fieldsForTable[] = [
                    'field_name' => $fieldData['field_name'],
                    'field_type' => $fieldData['field_type'],
                ];
            }

            // Create dynamic table first (outside transaction because DDL operations don't support transactions)
            $this->formService->createFormTable($tableName, $fieldsForTable);

            // Now create form and fields inside transaction
            DB::beginTransaction();
            try {
                // Create form
                $form = Form::create([
                    'name' => $validated['name'],
                    'table_name' => $tableName,
                    'slug' => $slug,
                    'description' => $validated['description'] ?? null,
                    'is_active' => $request->has('is_active') ? 1 : 0,
                ]);

                // Create form fields
                $sortOrder = 0;
                foreach ($validated['fields'] as $fieldData) {
                    // Parse options if provided
                    $options = null;
                    if (!empty($fieldData['options']) && in_array($fieldData['field_type'], ['select', 'radio', 'checkbox'])) {
                        $optionsArray = array_filter(array_map('trim', explode("\n", $fieldData['options'])));
                        $options = !empty($optionsArray) ? $optionsArray : null;
                    }

                    // Create form field
                    FormField::create([
                        'form_id' => $form->id,
                        'field_name' => $fieldData['field_name'],
                        'label' => $fieldData['label'],
                        'field_type' => $fieldData['field_type'],
                        'sort_order' => $fieldData['sort_order'] ?? $sortOrder++,
                        'is_required' => isset($fieldData['is_required']) ? 1 : 0,
                        'placeholder' => $fieldData['placeholder'] ?? null,
                        'default_value' => $fieldData['default_value'] ?? null,
                        'max_length' => $fieldData['max_length'] ?? null,
                        'help_text' => $fieldData['help_text'] ?? null,
                        'options' => $options,
                    ]);
                }

                // Log activity
                $this->logCreate('نموذج', $form->id);

                DB::commit();

                return redirect()->route('forms.index')
                    ->with('success', 'تم إنشاء النموذج بنجاح');
            } catch (\Exception $e) {
                DB::rollBack();
                // If form creation fails, try to drop the created table
                try {
                    $this->formService->deleteFormTable($tableName);
                } catch (\Exception $dropException) {
                    // Ignore drop errors
                }
                throw $e;
            }
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء إنشاء النموذج: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified form.
     */
    public function show(Form $form)
    {
        $this->checkPermission('view', 'forms.show');

        $form->load(['fields' => function($query) {
            $query->orderBy('sort_order');
        }, 'submissions']);

        return view('forms.show', compact('form'));
    }

    /**
     * Submit form data
     */
    public function submit(Request $request, Form $form)
    {
        $this->checkPermission('insert', 'forms.submit');

        // Load form fields
        $form->load('fields');
        
        // Build validation rules
        $rules = [];
        foreach ($form->fields as $field) {
            $fieldName = Str::snake($field->field_name);
            $rules[$fieldName] = [];
            
            if ($field->is_required) {
                $rules[$fieldName][] = 'required';
            } else {
                $rules[$fieldName][] = 'nullable';
            }
            
            // Add type-specific validation
            switch ($field->field_type) {
                case 'email':
                    $rules[$fieldName][] = 'email';
                    break;
                case 'number':
                    $rules[$fieldName][] = 'numeric';
                    break;
                case 'date':
                    $rules[$fieldName][] = 'date';
                    break;
                case 'datetime':
                    $rules[$fieldName][] = 'date';
                    break;
                case 'url':
                    $rules[$fieldName][] = 'url';
                    break;
            }
            
            if ($field->max_length) {
                $rules[$fieldName][] = 'max:' . $field->max_length;
            }
            
            $rules[$fieldName] = implode('|', $rules[$fieldName]);
        }

        $validated = $request->validate($rules);

        try {
            // Prepare data for dynamic table
            $dataToInsert = [];
            foreach ($form->fields as $field) {
                $fieldName = Str::snake($field->field_name);
                $value = $validated[$fieldName] ?? null;
                
                // Handle different field types
                if ($value !== null) {
                    switch ($field->field_type) {
                        case 'checkbox':
                            $dataToInsert[$fieldName] = $value ? 1 : 0;
                            break;
                        case 'number':
                            $dataToInsert[$fieldName] = $value;
                            break;
                        default:
                            $dataToInsert[$fieldName] = $value;
                    }
                } else {
                    // Use default value if provided
                    if ($field->default_value) {
                        $dataToInsert[$fieldName] = $field->default_value;
                    }
                }
            }

            // Insert data into dynamic table
            $recordId = DB::table($form->table_name)->insertGetId($dataToInsert);

            // Create form submission record
            FormSubmission::create([
                'form_id' => $form->id,
                'submission_table' => $form->table_name,
                'record_id' => $recordId,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'metadata' => [
                    'submitted_at' => now()->toDateTimeString(),
                    'user_id' => auth()->id()
                ]
            ]);

            // Update form submissions count
            $form->increment('submissions_count');

            // Log activity
            $this->logActivity('create', "تم إرسال بيانات للنموذج: {$form->name} (ID: {$form->id})");

            return redirect()->route('forms.show', $form)
                ->with('success', 'تم حفظ البيانات بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء حفظ البيانات: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified form.
     */
    public function edit(Form $form)
    {
        $this->checkPermission('update', 'forms.edit');

        $form->load('fields');

        $fieldTypes = [
            'text' => 'نص',
            'textarea' => 'نص طويل',
            'number' => 'رقم',
            'email' => 'بريد إلكتروني',
            'tel' => 'هاتف',
            'date' => 'تاريخ',
            'datetime' => 'تاريخ ووقت',
            'select' => 'قائمة منسدلة',
            'radio' => 'خيارات راديو',
            'checkbox' => 'مربع اختيار',
            'file' => 'ملف',
            'image' => 'صورة',
            'password' => 'كلمة مرور',
            'hidden' => 'مخفي',
            'url' => 'رابط'
        ];

        return view('forms.edit', compact('form', 'fieldTypes'));
    }

    /**
     * Update the specified form in storage.
     */
    public function update(Request $request, Form $form)
    {
        $this->checkPermission('update', 'forms.update');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'fields' => 'required|array|min:1',
            'fields.*.field_name' => 'required|string|max:255',
            'fields.*.label' => 'required|string|max:255',
            'fields.*.field_type' => 'required|string|in:text,textarea,number,email,tel,date,datetime,select,radio,checkbox,file,image,password,hidden,url',
            'fields.*.sort_order' => 'nullable|integer|min:0',
            'fields.*.is_required' => 'boolean',
            'fields.*.placeholder' => 'nullable|string|max:255',
            'fields.*.default_value' => 'nullable|string|max:255',
            'fields.*.max_length' => 'nullable|integer|min:1',
            'fields.*.help_text' => 'nullable|string',
            'fields.*.options' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Update form basic info
            $form->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'is_active' => $request->has('is_active') ? 1 : 0,
            ]);

            // Get existing field IDs
            $existingFieldIds = $form->fields->pluck('id')->toArray();
            $newFieldIds = [];

            $sortOrder = 0;
            foreach ($validated['fields'] as $fieldData) {
                // Parse options if provided
                $options = null;
                if (!empty($fieldData['options']) && in_array($fieldData['field_type'], ['select', 'radio', 'checkbox'])) {
                    $optionsArray = array_filter(array_map('trim', explode("\n", $fieldData['options'])));
                    $options = !empty($optionsArray) ? $optionsArray : null;
                }

                // Update or create field
                if (isset($fieldData['id']) && in_array($fieldData['id'], $existingFieldIds)) {
                    // Update existing field
                    $field = FormField::find($fieldData['id']);
                    $field->update([
                        'field_name' => $fieldData['field_name'],
                        'label' => $fieldData['label'],
                        'field_type' => $fieldData['field_type'],
                        'sort_order' => $fieldData['sort_order'] ?? $sortOrder++,
                        'is_required' => isset($fieldData['is_required']) ? 1 : 0,
                        'placeholder' => $fieldData['placeholder'] ?? null,
                        'default_value' => $fieldData['default_value'] ?? null,
                        'max_length' => $fieldData['max_length'] ?? null,
                        'help_text' => $fieldData['help_text'] ?? null,
                        'options' => $options,
                    ]);
                    $newFieldIds[] = $field->id;
                } else {
                    // Create new field
                    $field = FormField::create([
                        'form_id' => $form->id,
                        'field_name' => $fieldData['field_name'],
                        'label' => $fieldData['label'],
                        'field_type' => $fieldData['field_type'],
                        'sort_order' => $fieldData['sort_order'] ?? $sortOrder++,
                        'is_required' => isset($fieldData['is_required']) ? 1 : 0,
                        'placeholder' => $fieldData['placeholder'] ?? null,
                        'default_value' => $fieldData['default_value'] ?? null,
                        'max_length' => $fieldData['max_length'] ?? null,
                        'help_text' => $fieldData['help_text'] ?? null,
                        'options' => $options,
                    ]);
                    $newFieldIds[] = $field->id;
                }
            }

            // Delete removed fields
            $fieldsToDelete = array_diff($existingFieldIds, $newFieldIds);
            if (!empty($fieldsToDelete)) {
                FormField::whereIn('id', $fieldsToDelete)->delete();
            }

            // Note: Table structure update is complex and may require migration
            // For now, we'll just update the form fields metadata
            // Full table update would require dropping/recreating or using migrations

            // Log activity
            $this->logUpdate('نموذج', $form->id);

            DB::commit();

            return redirect()->route('forms.index')
                ->with('success', 'تم تحديث النموذج بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث النموذج: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified form from storage.
     */
    public function destroy(Form $form)
    {
        $this->checkPermission('delete', 'forms.destroy');

        DB::beginTransaction();
        try {
            // Delete dynamic table
            $this->formService->deleteFormTable($form->table_name);

            $formId = $form->id;
            $formName = $form->name;

            // Delete form (cascade will delete fields and submissions)
            $form->delete();

            // Log activity
            $this->logDelete('نموذج', $formId);

            DB::commit();

            return redirect()->route('forms.index')
                ->with('success', 'تم حذف النموذج بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء حذف النموذج: ' . $e->getMessage());
        }
    }

    /**
     * Toggle active status
     */
    public function toggleActive(Form $form)
    {
        $this->checkPermission('update', 'forms.toggle-active');

        $form->update(['is_active' => !$form->is_active]);

        // Log activity
        $action = $form->is_active ? 'تفعيل' : 'إلغاء تفعيل';
        $this->logActivity('update', "تم {$action} النموذج: {$form->name} (ID: {$form->id})");

        $message = $form->is_active 
            ? 'تم تفعيل النموذج بنجاح' 
            : 'تم إلغاء تفعيل النموذج بنجاح';

        return redirect()->back()->with('success', $message);
    }

    /**
     * AJAX search for forms
     */
    public function ajax_search(Request $request)
    {
        $this->checkPermission('view', 'forms.ajax-search');

        $search_by_text = $request->search_by_text ?? '';
        $status = $request->status ?? 'all';

        $query = Form::withCount(['fields', 'submissions']);

        // Search by text
        if ($search_by_text != '') {
            $query->where(function($q) use ($search_by_text) {
                $q->where('name', 'like', '%' . $search_by_text . '%')
                  ->orWhere('slug', 'like', '%' . $search_by_text . '%')
                  ->orWhere('description', 'like', '%' . $search_by_text . '%');
            });
        }

        // Filter by status
        if ($status != 'all') {
            $query->where('is_active', $status);
        }

        $forms = $query->latest()->paginate(15);

        return view('forms.ajax_search', ['data' => $forms]);
    }
}

