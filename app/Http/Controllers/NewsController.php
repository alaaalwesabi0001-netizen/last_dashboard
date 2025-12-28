<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Display a listing of the news.
     */
    public function index(Request $request)
    {
        $query = News::with(['category', 'author']);

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        // Filter by author
        if ($request->has('author') && $request->author) {
            $query->where('author_id', $request->author);
        }

        // Filter by featured
        if ($request->has('featured') && $request->featured !== '') {
            $query->where('is_featured', $request->featured);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%')
                  ->orWhere('excerpt', 'like', '%' . $request->search . '%');
            });
        }

        $news = $query->latest()->paginate(15);
        $categories = NewsCategory::all();
        $authors = \App\Models\User::where('stats', 1)->get();

        return view('news.index', compact('news', 'categories', 'authors'));
    }

    /**
     * Show the form for creating a new news.
     */
    public function create()
    {
        $categories = NewsCategory::all();
        $authors = \App\Models\User::where('stats', 1)->get();
        return view('news.create', compact('categories', 'authors'));
    }

    /**
     * Store a newly created news in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'nullable|exists:news_categories,id',
            'author_id' => 'nullable|exists:users,id',
            'status' => 'required|in:draft,published,archived',
            'slug' => 'nullable|string|max:255|unique:news,slug',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'published_at' => 'nullable|date',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
            // Ensure uniqueness
            $count = News::where('slug', $validated['slug'])->count();
            if ($count > 0) {
                $validated['slug'] .= '-' . ($count + 1);
            }
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        // Set author to current user if not provided
        if (empty($validated['author_id'])) {
            $validated['author_id'] = auth()->id();
        }

        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['is_active'] = $request->has('is_active') ? true : false;

        News::create($validated);

        return redirect()->route('news.index')
            ->with('success', 'تم إنشاء الخبر بنجاح');
    }

    /**
     * Display the specified news.
     */
    public function show(News $news)
    {
        $news->load(['category', 'author']);
        $news->increment('views_count');
        return view('news.show', compact('news'));
    }

    /**
     * Show the form for editing the specified news.
     */
    public function edit(News $news)
    {
        $categories = NewsCategory::all();
        $authors = \App\Models\User::where('stats', 1)->get();
        return view('news.edit', compact('news', 'categories', 'authors'));
    }

    /**
     * Update the specified news in storage.
     */
    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'nullable|exists:news_categories,id',
            'author_id' => 'nullable|exists:users,id',
            'status' => 'required|in:draft,published,archived',
            'slug' => 'nullable|string|max:255|unique:news,slug,' . $news->id,
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'published_at' => 'nullable|date',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
            // Ensure uniqueness
            $count = News::where('slug', $validated['slug'])->where('id', '!=', $news->id)->count();
            if ($count > 0) {
                $validated['slug'] .= '-' . ($count + 1);
            }
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($news->image) {
                \Storage::disk('public')->delete($news->image);
            }
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $news->update($validated);

        return redirect()->route('news.index')
            ->with('success', 'تم تحديث الخبر بنجاح');
    }

    /**
     * Remove the specified news from storage.
     */
    public function destroy(News $news)
    {
        // Delete image
        if ($news->image) {
            \Storage::disk('public')->delete($news->image);
        }

        $news->delete();

        return redirect()->route('news.index')
            ->with('success', 'تم حذف الخبر بنجاح');
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(News $news)
    {
        $news->update(['is_featured' => !$news->is_featured]);

        $message = $news->is_featured 
            ? 'تم تمييز الخبر بنجاح' 
            : 'تم إلغاء تمييز الخبر بنجاح';

        return redirect()->back()->with('success', $message);
    }

    /**
     * AJAX search for news
     */
    public function ajax_search(Request $request)
    {
        $search_by_text = $request->search_by_text ?? '';
        $status = $request->status ?? 'all';
        $category = $request->category ?? 'all';
        $featured = $request->featured ?? 'all';

        $query = News::with(['category', 'author']);

        // Search by text
        if ($search_by_text != '') {
            $query->where(function($q) use ($search_by_text) {
                $q->where('title', 'like', '%' . $search_by_text . '%')
                  ->orWhere('content', 'like', '%' . $search_by_text . '%')
                  ->orWhere('excerpt', 'like', '%' . $search_by_text . '%');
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

        // Filter by featured
        if ($featured != 'all') {
            $query->where('is_featured', $featured);
        }

        $news = $query->latest()->paginate(15);

        return view('news.ajax_search', ['data' => $news]);
    }
}
