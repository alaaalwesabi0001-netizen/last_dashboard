<?php

namespace App\Http\Controllers;

use App\Models\GovernmentFacility;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GovernmentFacilityController extends Controller
{
    /**
     * Display a listing of the government facilities.
     */
    public function index(Request $request)
    {
        $query = GovernmentFacility::query();

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('title_en', 'like', '%' . $request->search . '%')
                  ->orWhere('short_description', 'like', '%' . $request->search . '%')
                  ->orWhere('providing_authority', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by facility type
        if ($request->has('facility_type') && $request->facility_type) {
            $query->where('facility_type', $request->facility_type);
        }

        // Filter by featured
        if ($request->has('featured') && $request->featured !== '') {
            $query->where('is_featured', $request->featured);
        }

        $facilities = $query->orderBy('display_order')->orderBy('created_at', 'desc')->paginate(15);

        // Get unique facility types for filter
        $facilityTypes = GovernmentFacility::whereNotNull('facility_type')
            ->distinct()
            ->pluck('facility_type')
            ->filter()
            ->values();

        return view('government-facilities.index', compact('facilities', 'facilityTypes'));
    }

    /**
     * Show the form for creating a new government facility.
     */
    public function create()
    {
        return view('government-facilities.create');
    }

    /**
     * Store a newly created government facility in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'short_description_en' => 'nullable|string',
            'full_description' => 'nullable|string',
            'full_description_en' => 'nullable|string',
            'providing_authority' => 'nullable|string|max:255',
            'providing_authority_en' => 'nullable|string|max:255',
            'facility_type' => 'nullable|string|max:100',
            'facility_type_en' => 'nullable|string|max:100',
            'requirements' => 'nullable|string',
            'requirements_en' => 'nullable|string',
            'benefits' => 'nullable|string',
            'benefits_en' => 'nullable|string',
            'application_link' => 'nullable|url|max:255',
            'contact_info' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'document_file' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'slug' => 'nullable|string|max:255|unique:government_facilities,slug',
            'slug_en' => 'nullable|string|max:255|unique:government_facilities,slug_en',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'display_order' => 'nullable|integer|min:0',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'published_at' => 'nullable|date',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
            $count = GovernmentFacility::where('slug', $validated['slug'])->count();
            if ($count > 0) {
                $validated['slug'] .= '-' . ($count + 1);
            }
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('government-facilities', 'public');
        }

        // Handle document file upload
        if ($request->hasFile('document_file')) {
            $validated['document_file'] = $request->file('document_file')->store('government-facilities/documents', 'public');
        }

        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['display_order'] = $validated['display_order'] ?? 0;

        GovernmentFacility::create($validated);

        return redirect()->route('government-facilities.index')
            ->with('success', 'تم إنشاء التسهيل الحكومي بنجاح');
    }

    /**
     * Display the specified government facility.
     */
    public function show(GovernmentFacility $governmentFacility)
    {
        $governmentFacility->increment('views_count');
        return view('government-facilities.show', compact('governmentFacility'));
    }

    /**
     * Show the form for editing the specified government facility.
     */
    public function edit(GovernmentFacility $governmentFacility)
    {
        return view('government-facilities.edit', compact('governmentFacility'));
    }

    /**
     * Update the specified government facility in storage.
     */
    public function update(Request $request, GovernmentFacility $governmentFacility)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'short_description_en' => 'nullable|string',
            'full_description' => 'nullable|string',
            'full_description_en' => 'nullable|string',
            'providing_authority' => 'nullable|string|max:255',
            'providing_authority_en' => 'nullable|string|max:255',
            'facility_type' => 'nullable|string|max:100',
            'facility_type_en' => 'nullable|string|max:100',
            'requirements' => 'nullable|string',
            'requirements_en' => 'nullable|string',
            'benefits' => 'nullable|string',
            'benefits_en' => 'nullable|string',
            'application_link' => 'nullable|url|max:255',
            'contact_info' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'document_file' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'slug' => 'nullable|string|max:255|unique:government_facilities,slug,' . $governmentFacility->id,
            'slug_en' => 'nullable|string|max:255|unique:government_facilities,slug_en,' . $governmentFacility->id,
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'display_order' => 'nullable|integer|min:0',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'published_at' => 'nullable|date',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
            $count = GovernmentFacility::where('slug', $validated['slug'])->where('id', '!=', $governmentFacility->id)->count();
            if ($count > 0) {
                $validated['slug'] .= '-' . ($count + 1);
            }
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($governmentFacility->image) {
                \Storage::disk('public')->delete($governmentFacility->image);
            }
            $validated['image'] = $request->file('image')->store('government-facilities', 'public');
        }

        // Handle document file upload
        if ($request->hasFile('document_file')) {
            // Delete old document
            if ($governmentFacility->document_file) {
                \Storage::disk('public')->delete($governmentFacility->document_file);
            }
            $validated['document_file'] = $request->file('document_file')->store('government-facilities/documents', 'public');
        }

        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['display_order'] = $validated['display_order'] ?? 0;

        $governmentFacility->update($validated);

        return redirect()->route('government-facilities.index')
            ->with('success', 'تم تحديث التسهيل الحكومي بنجاح');
    }

    /**
     * Remove the specified government facility from storage.
     */
    public function destroy(GovernmentFacility $governmentFacility)
    {
        // Delete image
        if ($governmentFacility->image) {
            \Storage::disk('public')->delete($governmentFacility->image);
        }

        // Delete document
        if ($governmentFacility->document_file) {
            \Storage::disk('public')->delete($governmentFacility->document_file);
        }

        $governmentFacility->delete();

        return redirect()->route('government-facilities.index')
            ->with('success', 'تم حذف التسهيل الحكومي بنجاح');
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(GovernmentFacility $governmentFacility)
    {
        $governmentFacility->update(['is_featured' => !$governmentFacility->is_featured]);

        $message = $governmentFacility->is_featured 
            ? 'تم تمييز التسهيل بنجاح' 
            : 'تم إلغاء تمييز التسهيل بنجاح';

        return redirect()->back()->with('success', $message);
    }

    /**
     * Toggle active status
     */
    public function toggleActive(GovernmentFacility $governmentFacility)
    {
        $governmentFacility->update(['is_active' => !$governmentFacility->is_active]);

        $message = $governmentFacility->is_active 
            ? 'تم تفعيل التسهيل بنجاح' 
            : 'تم إلغاء تفعيل التسهيل بنجاح';

        return redirect()->back()->with('success', $message);
    }

    /**
     * AJAX search for government facilities
     */
    public function ajax_search(Request $request)
    {
        $search_by_text = $request->search_by_text ?? '';
        $status = $request->status ?? 'all';
        $facility_type = $request->facility_type ?? 'all';
        $featured = $request->featured ?? 'all';

        $query = GovernmentFacility::query();

        // Search by text
        if ($search_by_text != '') {
            $query->where(function($q) use ($search_by_text) {
                $q->where('title', 'like', '%' . $search_by_text . '%')
                  ->orWhere('title_en', 'like', '%' . $search_by_text . '%')
                  ->orWhere('short_description', 'like', '%' . $search_by_text . '%')
                  ->orWhere('providing_authority', 'like', '%' . $search_by_text . '%');
            });
        }

        // Filter by status
        if ($status != 'all') {
            $query->where('status', $status);
        }

        // Filter by facility type
        if ($facility_type != 'all') {
            $query->where('facility_type', $facility_type);
        }

        // Filter by featured
        if ($featured != 'all') {
            $query->where('is_featured', $featured);
        }

        $facilities = $query->orderBy('display_order')->orderBy('created_at', 'desc')->paginate(15);

        return view('government-facilities.ajax_search', ['data' => $facilities]);
    }
}
