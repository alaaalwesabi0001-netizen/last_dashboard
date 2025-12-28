<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display a listing of the pages.
     */
    public function index(Request $request)
    {
        $query = Page::query();

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('page_name', 'like', '%' . $request->search . '%')
                  ->orWhere('page_name_en', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by status
        if ($request->has('stats') && $request->stats !== '') {
            $query->where('stats', $request->stats);
        }

        $pages = $query->withCount('contents')->latest()->paginate(15);

        return view('pages.index', compact('pages'));
    }

    /**
     * Show the form for creating a new page.
     */
    public function create()
    {
        return view('pages.create');
    }

    /**
     * Store a newly created page in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'page_name' => 'required|string|max:100',
            'page_name_en' => 'nullable|string|max:100',
            'stats' => 'boolean',
        ]);

        $validated['stats'] = $request->has('stats') ? 1 : 0;

        Page::create($validated);

        return redirect()->route('pages.index')
            ->with('success', 'تم إنشاء الصفحة بنجاح');
    }

    /**
     * Display the specified page.
     */
    public function show(Page $page)
    {
        $page->load(['contents.contentInfos.contentType', 'contents.contentInfos.contentDetails']);
        return view('pages.show', compact('page'));
    }

    /**
     * Show the form for editing the specified page.
     */
    public function edit(Page $page)
    {
        return view('pages.edit', compact('page'));
    }

    /**
     * Update the specified page in storage.
     */
    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'page_name' => 'required|string|max:100',
            'page_name_en' => 'nullable|string|max:100',
            'stats' => 'boolean',
        ]);

        $validated['stats'] = $request->has('stats') ? 1 : 0;

        $page->update($validated);

        return redirect()->route('pages.index')
            ->with('success', 'تم تحديث الصفحة بنجاح');
    }

    /**
     * Remove the specified page from storage.
     */
    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('pages.index')
            ->with('success', 'تم حذف الصفحة بنجاح');
    }

    /**
     * Toggle active status
     */
    public function toggleActive(Page $page)
    {
        $newStats = $page->stats ? 0 : 1;
        $page->update(['stats' => $newStats]);

        $message = $newStats 
            ? 'تم تفعيل الصفحة بنجاح' 
            : 'تم إلغاء تفعيل الصفحة بنجاح';

        return redirect()->back()->with('success', $message);
    }

    /**
     * AJAX search for pages
     */
    public function ajax_search(Request $request)
    {
        $search_by_text = $request->search_by_text ?? '';
        $stats = $request->stats ?? 'all';

        $query = Page::query();

        // Search by text
        if ($search_by_text != '') {
            $query->where(function($q) use ($search_by_text) {
                $q->where('page_name', 'like', '%' . $search_by_text . '%')
                  ->orWhere('page_name_en', 'like', '%' . $search_by_text . '%');
            });
        }

        // Filter by status
        if ($stats != 'all') {
            $query->where('stats', $stats);
        }

        $pages = $query->withCount('contents')->latest()->paginate(15);

        return view('pages.ajax_search', ['data' => $pages]);
    }
}
