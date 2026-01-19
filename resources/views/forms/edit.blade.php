@extends('layouts.app')

@section('title', 'تعديل النموذج')
@section('page-title', 'تعديل النموذج')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-pencil-square me-2"></i>
            تعديل النموذج: {{ $form->name }}
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ route('forms.update', $form) }}" method="POST" id="formForm">
            @csrf
            @method('PUT')

            <!-- Form Basic Info -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="name" class="form-label">اسم النموذج <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name', $form->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="description" class="form-label">الوصف</label>
                    <input type="text" class="form-control @error('description') is-invalid @enderror" 
                           id="description" name="description" value="{{ old('description', $form->description) }}">
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $form->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">
                        تفعيل النموذج
                    </label>
                </div>
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                <strong>ملاحظة:</strong> اسم الجدول: <code>{{ $form->table_name }}</code>
            </div>

            <hr class="my-4">

            <!-- Form Fields -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>حقول النموذج</h5>
                    <button type="button" class="btn btn-sm btn-primary" id="addFieldBtn">
                        <i class="bi bi-plus-circle me-1"></i>إضافة حقل
                    </button>
                </div>
                <div id="fieldsContainer">
                    @if(old('fields'))
                        @foreach(old('fields') as $index => $field)
                            @include('forms.partials.field-row', ['index' => $index, 'field' => $field, 'fieldTypes' => $fieldTypes])
                        @endforeach
                    @else
                        @foreach($form->fields as $index => $field)
                            @include('forms.partials.field-row', ['index' => $index, 'field' => $field, 'fieldTypes' => $fieldTypes, 'isEdit' => true])
                        @endforeach
                    @endif
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>تحديث
                </button>
                <a href="{{ route('forms.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-1"></i>إلغاء
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
let fieldIndex = {{ old('fields') ? count(old('fields')) : ($form->fields->count() > 0 ? $form->fields->count() : 1) }};
const fieldTypes = @json($fieldTypes);

document.getElementById('addFieldBtn').addEventListener('click', function() {
    const container = document.getElementById('fieldsContainer');
    const fieldRow = createFieldRow(fieldIndex);
    container.insertAdjacentHTML('beforeend', fieldRow);
    fieldIndex++;
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('removeFieldBtn')) {
        const fieldRow = e.target.closest('.field-row');
        if (document.querySelectorAll('.field-row').length > 1) {
            fieldRow.remove();
        } else {
            alert('يجب أن يحتوي النموذج على حقل واحد على الأقل');
        }
    }
});

function createFieldRow(index, field = null) {
    const fieldTypesOptions = Object.entries(fieldTypes).map(([value, label]) => 
        `<option value="${value}" ${field && field.field_type === value ? 'selected' : ''}>${label}</option>`
    ).join('');

    const fieldName = field ? (field.field_name || '') : '';
    const label = field ? (field.label || '') : '';
    const fieldType = field ? (field.field_type || 'text') : 'text';
    const sortOrder = field ? (field.sort_order ?? index) : index;
    const isRequired = field ? (field.is_required ? 'checked' : '') : '';
    const placeholder = field ? (field.placeholder || '') : '';
    const defaultValue = field ? (field.default_value || '') : '';
    const maxLength = field ? (field.max_length || '') : '';
    const helpText = field ? (field.help_text || '') : '';
    const options = field && field.options ? (Array.isArray(field.options) ? field.options.join('\n') : field.options) : '';
    const showOptions = ['select', 'radio', 'checkbox'].includes(fieldType) ? 'block' : 'none';
    const fieldId = field && field.id ? field.id : '';

    return `
        <div class="field-row card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">حقل #${index + 1}</h6>
                    <button type="button" class="btn btn-sm btn-danger removeFieldBtn">
                        <i class="bi bi-trash"></i> حذف
                    </button>
                </div>
                ${fieldId ? `<input type="hidden" name="fields[${index}][id]" value="${fieldId}">` : ''}
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">اسم الحقل (field_name) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="fields[${index}][field_name]" value="${fieldName}" required>
                        <small class="text-muted">اسم الحقل في قاعدة البيانات</small>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">التسمية (Label) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="fields[${index}][label]" value="${label}" required>
                        <small class="text-muted">النص المعروض للمستخدم</small>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">نوع الحقل <span class="text-danger">*</span></label>
                        <select class="form-select field-type-select" name="fields[${index}][field_type]" required>
                            ${fieldTypesOptions}
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">ترتيب</label>
                        <input type="number" class="form-control" name="fields[${index}][sort_order]" value="${sortOrder}" min="0">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">إلزامي</label>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="fields[${index}][is_required]" value="1" ${isRequired}>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Placeholder</label>
                        <input type="text" class="form-control" name="fields[${index}][placeholder]" value="${placeholder}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">القيمة الافتراضية</label>
                        <input type="text" class="form-control" name="fields[${index}][default_value]" value="${defaultValue}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">الحد الأقصى للطول</label>
                        <input type="number" class="form-control" name="fields[${index}][max_length]" value="${maxLength}" min="1">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">نص مساعد</label>
                        <input type="text" class="form-control" name="fields[${index}][help_text]" value="${helpText}">
                    </div>
                    <div class="col-md-12 options-field" style="display: ${showOptions};">
                        <label class="form-label">الخيارات (سطر واحد لكل خيار)</label>
                        <textarea class="form-control" name="fields[${index}][options]" rows="3" placeholder="خيار 1&#10;خيار 2&#10;خيار 3">${options}</textarea>
                        <small class="text-muted">لحقول select, radio, checkbox</small>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Show/hide options field based on field type
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('field-type-select')) {
        const fieldRow = e.target.closest('.field-row');
        const optionsField = fieldRow.querySelector('.options-field');
        const fieldType = e.target.value;
        
        if (['select', 'radio', 'checkbox'].includes(fieldType)) {
            optionsField.style.display = 'block';
            optionsField.querySelector('textarea').required = true;
        } else {
            optionsField.style.display = 'none';
            optionsField.querySelector('textarea').required = false;
        }
    }
});
</script>
@endpush
@endsection

