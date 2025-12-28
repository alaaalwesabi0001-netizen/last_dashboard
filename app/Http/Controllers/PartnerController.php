<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PartnerController extends Controller
{
    /**
     * Display a listing of the partners.
     */
    public function index(Request $request)
    {
        $query = Partner::query();

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('name_en', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('partner_type', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by partner type
        if ($request->has('partner_type') && $request->partner_type) {
            $query->where('partner_type', $request->partner_type);
        }

        // Filter by featured
        if ($request->has('featured') && $request->featured !== '') {
            $query->where('is_featured', $request->featured);
        }

        // Filter by active
        if ($request->has('active') && $request->active !== '') {
            $query->where('is_active', $request->active);
        }

        $partners = $query->orderBy('display_order')->orderBy('created_at', 'desc')->paginate(15);

        // Get unique partner types for filter
        $partnerTypes = Partner::whereNotNull('partner_type')
            ->distinct()
            ->pluck('partner_type')
            ->filter()
            ->values();

        return view('partners.index', compact('partners', 'partnerTypes'));
    }

    /**
     * Show the form for creating a new partner.
     */
    public function create()
    {
        return view('partners.create');
    }

    /**
     * Store a newly created partner in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'description_en' => 'nullable|string',
            'partner_type' => 'nullable|string|max:100',
            'partner_type_en' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'website' => 'nullable|url|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'address_en' => 'nullable|string',
            'partnership_start_date' => 'nullable|date',
            'partnership_details' => 'nullable|string',
            'partnership_details_en' => 'nullable|string',
            'contact_person' => 'nullable|string|max:255',
            'contact_person_en' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:partners,slug',
            'slug_en' => 'nullable|string|max:255|unique:partners,slug_en',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'display_order' => 'nullable|integer|min:0',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
            $count = Partner::where('slug', $validated['slug'])->count();
            if ($count > 0) {
                $validated['slug'] .= '-' . ($count + 1);
            }
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('partners', 'public');
        }

        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['display_order'] = $validated['display_order'] ?? 0;

        Partner::create($validated);

        return redirect()->route('partners.index')
            ->with('success', 'تم إنشاء الشريك بنجاح');
    }

    /**
     * Display the specified partner.
     */
    public function show(Partner $partner)
    {
        $partner->increment('views_count');
        return view('partners.show', compact('partner'));
    }

    /**
     * Show the form for editing the specified partner.
     */
    public function edit(Partner $partner)
    {
        return view('partners.edit', compact('partner'));
    }

    /**
     * Update the specified partner in storage.
     */
    public function update(Request $request, Partner $partner)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'description_en' => 'nullable|string',
            'partner_type' => 'nullable|string|max:100',
            'partner_type_en' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'website' => 'nullable|url|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'address_en' => 'nullable|string',
            'partnership_start_date' => 'nullable|date',
            'partnership_details' => 'nullable|string',
            'partnership_details_en' => 'nullable|string',
            'contact_person' => 'nullable|string|max:255',
            'contact_person_en' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:partners,slug,' . $partner->id,
            'slug_en' => 'nullable|string|max:255|unique:partners,slug_en,' . $partner->id,
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'display_order' => 'nullable|integer|min:0',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
            $count = Partner::where('slug', $validated['slug'])->where('id', '!=', $partner->id)->count();
            if ($count > 0) {
                $validated['slug'] .= '-' . ($count + 1);
            }
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($partner->logo) {
                \Storage::disk('public')->delete($partner->logo);
            }
            $validated['logo'] = $request->file('logo')->store('partners', 'public');
        }

        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['display_order'] = $validated['display_order'] ?? 0;

        $partner->update($validated);

        return redirect()->route('partners.index')
            ->with('success', 'تم تحديث الشريك بنجاح');
    }

    /**
     * Remove the specified partner from storage.
     */
    public function destroy(Partner $partner)
    {
        // Delete logo
        if ($partner->logo) {
            \Storage::disk('public')->delete($partner->logo);
        }

        $partner->delete();

        return redirect()->route('partners.index')
            ->with('success', 'تم حذف الشريك بنجاح');
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(Partner $partner)
    {
        $partner->update(['is_featured' => !$partner->is_featured]);

        $message = $partner->is_featured 
            ? 'تم تمييز الشريك بنجاح' 
            : 'تم إلغاء تمييز الشريك بنجاح';

        return redirect()->back()->with('success', $message);
    }

    /**
     * Toggle active status
     */
    public function toggleActive(Partner $partner)
    {
        $partner->update(['is_active' => !$partner->is_active]);

        $message = $partner->is_active 
            ? 'تم تفعيل الشريك بنجاح' 
            : 'تم إلغاء تفعيل الشريك بنجاح';

        return redirect()->back()->with('success', $message);
    }

    /**
     * AJAX search for partners
     */
    public function ajax_search(Request $request)
    {
        $search_by_text = $request->search_by_text ?? '';
        $partner_type = $request->partner_type ?? 'all';
        $featured = $request->featured ?? 'all';
        $active = $request->active ?? 'all';

        $query = Partner::query();

        // Search by text
        if ($search_by_text != '') {
            $query->where(function($q) use ($search_by_text) {
                $q->where('name', 'like', '%' . $search_by_text . '%')
                  ->orWhere('name_en', 'like', '%' . $search_by_text . '%')
                  ->orWhere('description', 'like', '%' . $search_by_text . '%')
                  ->orWhere('partner_type', 'like', '%' . $search_by_text . '%');
            });
        }

        // Filter by partner type
        if ($partner_type != 'all') {
            $query->where('partner_type', $partner_type);
        }

        // Filter by featured
        if ($featured != 'all') {
            $query->where('is_featured', $featured);
        }

        // Filter by active
        if ($active != 'all') {
            $query->where('is_active', $active);
        }

        $partners = $query->orderBy('display_order')->orderBy('created_at', 'desc')->paginate(15);

        return view('partners.ajax_search', ['data' => $partners]);
    }
}
