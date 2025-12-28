<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdvertisementController extends Controller
{
    /**
     * Display a listing of the advertisements.
     */
    public function index(Request $request)
    {
        $query = Advertisement::query();

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by position
        if ($request->has('position') && $request->position) {
            $query->where('position', $request->position);
        }

        // Filter by active
        if ($request->has('active')) {
            $query->where('is_active', $request->active);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $advertisements = $query->orderBy('display_order')->orderBy('created_at', 'desc')->paginate(15);

        return view('advertisements.index', compact('advertisements'));
    }

    /**
     * Show the form for creating a new advertisement.
     */
    public function create()
    {
        return view('advertisements.create');
    }

    /**
     * Store a newly created advertisement in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_url' => 'nullable|url|max:500',
            'position' => 'required|in:header,sidebar,footer,content,popup',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:draft,active,expired,inactive',
            'display_order' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('advertisements', 'public');
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['display_order'] = $validated['display_order'] ?? 0;

        Advertisement::create($validated);

        return redirect()->route('advertisements.index')
            ->with('success', 'تم إنشاء الإعلان بنجاح');
    }

    /**
     * Display the specified advertisement.
     */
    public function show(Advertisement $advertisement)
    {
        return view('advertisements.show', compact('advertisement'));
    }

    /**
     * Show the form for editing the specified advertisement.
     */
    public function edit(Advertisement $advertisement)
    {
        return view('advertisements.edit', compact('advertisement'));
    }

    /**
     * Update the specified advertisement in storage.
     */
    public function update(Request $request, Advertisement $advertisement)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_url' => 'nullable|url|max:500',
            'position' => 'required|in:header,sidebar,footer,content,popup',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:draft,active,expired,inactive',
            'display_order' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($advertisement->image) {
                Storage::disk('public')->delete($advertisement->image);
            }
            $validated['image'] = $request->file('image')->store('advertisements', 'public');
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['display_order'] = $validated['display_order'] ?? 0;

        $advertisement->update($validated);

        return redirect()->route('advertisements.index')
            ->with('success', 'تم تحديث الإعلان بنجاح');
    }

    /**
     * Remove the specified advertisement from storage.
     */
    public function destroy(Advertisement $advertisement)
    {
        // Delete image
        if ($advertisement->image) {
            Storage::disk('public')->delete($advertisement->image);
        }

        $advertisement->delete();

        return redirect()->route('advertisements.index')
            ->with('success', 'تم حذف الإعلان بنجاح');
    }

    /**
     * Toggle active status
     */
    public function toggleActive(Advertisement $advertisement)
    {
        $advertisement->update(['is_active' => !$advertisement->is_active]);

        $message = $advertisement->is_active 
            ? 'تم تفعيل الإعلان بنجاح' 
            : 'تم إلغاء تفعيل الإعلان بنجاح';

        return redirect()->back()->with('success', $message);
    }

    /**
     * AJAX search for advertisements
     */
    public function ajax_search(Request $request)
    {
        $search_by_text = $request->search_by_text ?? '';
        $status = $request->status ?? 'all';
        $position = $request->position ?? 'all';
        $active_search = $request->active_search ?? 'all';

        $query = Advertisement::query();

        // Search by text
        if ($search_by_text != '') {
            $query->where(function($q) use ($search_by_text) {
                $q->where('title', 'like', '%' . $search_by_text . '%')
                  ->orWhere('description', 'like', '%' . $search_by_text . '%');
            });
        }

        // Filter by status
        if ($status != 'all') {
            $query->where('status', $status);
        }

        // Filter by position
        if ($position != 'all') {
            $query->where('position', $position);
        }

        // Filter by active
        if ($active_search != 'all') {
            $query->where('is_active', $active_search);
        }

        $advertisements = $query->orderBy('display_order')->orderBy('created_at', 'desc')->paginate(15);

        return view('advertisements.ajax_search', ['data' => $advertisements]);
    }
}
