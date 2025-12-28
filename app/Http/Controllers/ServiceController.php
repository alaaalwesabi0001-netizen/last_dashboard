<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    /**
     * Display a listing of the services.
     */
    public function index(Request $request)
    {
        $query = Service::with('category');

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        // Filter by service type
        if ($request->has('service_type') && $request->service_type) {
            $query->where('service_type', $request->service_type);
        }

        // Filter by featured
        if ($request->has('featured') && $request->featured !== '') {
            $query->where('is_featured', $request->featured);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('full_description', 'like', '%' . $request->search . '%');
            });
        }

        $services = $query->orderBy('display_order')->orderBy('created_at', 'desc')->paginate(15);
        $categories = ServiceCategory::orderBy('display_order')->get();

        return view('services.index', compact('services', 'categories'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        $categories = ServiceCategory::orderBy('display_order')->get();
        return view('services.create', compact('categories'));
    }

    /**
     * Store a newly created service in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'full_description' => 'nullable|string',
            'category_id' => 'nullable|exists:service_categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'icon' => 'nullable|string|max:100',
            'service_type' => 'required|in:free,paid,subscription',
            'price' => 'nullable|numeric|min:0',
            'duration' => 'nullable|string|max:255',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'external_link' => 'nullable|url|max:500',
            'status' => 'required|in:active,inactive,coming_soon',
            'slug' => 'nullable|string|max:255|unique:services,slug',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'display_order' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
            $count = Service::where('slug', $validated['slug'])->count();
            if ($count > 0) {
                $validated['slug'] .= '-' . ($count + 1);
            }
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('services', 'public');
        }

        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['display_order'] = $validated['display_order'] ?? 0;

        Service::create($validated);

        return redirect()->route('services.index')
            ->with('success', 'تم إنشاء الخدمة بنجاح');
    }

    /**
     * Display the specified service.
     */
    public function show(Service $service)
    {
        $service->load('category');
        $service->increment('views_count');
        return view('services.show', compact('service'));
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service)
    {
        $categories = ServiceCategory::orderBy('display_order')->get();
        return view('services.edit', compact('service', 'categories'));
    }

    /**
     * Update the specified service in storage.
     */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'full_description' => 'nullable|string',
            'category_id' => 'nullable|exists:service_categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'icon' => 'nullable|string|max:100',
            'service_type' => 'required|in:free,paid,subscription',
            'price' => 'nullable|numeric|min:0',
            'duration' => 'nullable|string|max:255',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'external_link' => 'nullable|url|max:500',
            'status' => 'required|in:active,inactive,coming_soon',
            'slug' => 'nullable|string|max:255|unique:services,slug,' . $service->id,
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'display_order' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
            $count = Service::where('slug', $validated['slug'])->where('id', '!=', $service->id)->count();
            if ($count > 0) {
                $validated['slug'] .= '-' . ($count + 1);
            }
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            if ($service->image) {
                \Storage::disk('public')->delete($service->image);
            }
            $validated['image'] = $request->file('image')->store('services', 'public');
        }

        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['display_order'] = $validated['display_order'] ?? 0;

        $service->update($validated);

        return redirect()->route('services.index')
            ->with('success', 'تم تحديث الخدمة بنجاح');
    }

    /**
     * Remove the specified service from storage.
     */
    public function destroy(Service $service)
    {
        if ($service->image) {
            \Storage::disk('public')->delete($service->image);
        }

        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'تم حذف الخدمة بنجاح');
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(Service $service)
    {
        $service->update(['is_featured' => !$service->is_featured]);

        $message = $service->is_featured 
            ? 'تم تمييز الخدمة بنجاح' 
            : 'تم إلغاء تمييز الخدمة بنجاح';

        return redirect()->back()->with('success', $message);
    }

    /**
     * AJAX search for services
     */
    public function ajax_search(Request $request)
    {
        $search_by_text = $request->search_by_text ?? '';
        $status = $request->status ?? 'all';
        $category = $request->category ?? 'all';
        $service_type = $request->service_type ?? 'all';
        $featured = $request->featured ?? 'all';

        $query = Service::with('category');

        // Search by text
        if ($search_by_text != '') {
            $query->where(function($q) use ($search_by_text) {
                $q->where('name', 'like', '%' . $search_by_text . '%')
                  ->orWhere('description', 'like', '%' . $search_by_text . '%')
                  ->orWhere('full_description', 'like', '%' . $search_by_text . '%');
            });
        }

        // Filter by status
        if ($status != 'all') {
            $query->where('status', $status);
        }

        // Filter by category
        if ($category != 'all') {
            $query->where('category_id', $category);
        }

        // Filter by service type
        if ($service_type != 'all') {
            $query->where('service_type', $service_type);
        }

        // Filter by featured
        if ($featured != 'all') {
            $query->where('is_featured', $featured);
        }

        $services = $query->orderBy('display_order')->orderBy('created_at', 'desc')->paginate(15);

        return view('services.ajax_search', ['data' => $services]);
    }
}
