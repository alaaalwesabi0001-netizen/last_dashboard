<?php

namespace App\Http\Controllers;

use App\Models\ContentType;
use Illuminate\Http\Request;

class ContentTypeController extends Controller
{
    /**
     * Display a listing of the content types.
     */
    public function index(Request $request)
    {
        $query = ContentType::query();

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('type', 'like', '%' . $request->search . '%')
                  ->orWhere('type_en', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by status
        if ($request->has('stats') && $request->stats !== '') {
            $query->where('stats', $request->stats);
        }

        $contentTypes = $query->withCount('contentInfos')->latest()->paginate(15);

        return view('content-types.index', compact('contentTypes'));
    }

    /**
     * Show the form for creating a new content type.
     */
    public function create()
    {
        return view('content-types.create');
    }

    /**
     * Store a newly created content type in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:100',
            'type_en' => 'nullable|string|max:100',
            'stats' => 'boolean',
        ]);

        $validated['stats'] = $request->has('stats') ? 1 : 0;

        ContentType::create($validated);

        return redirect()->route('content-types.index')
            ->with('success', 'تم إنشاء نوع المحتوى بنجاح');
    }

    /**
     * Display the specified content type.
     */
    public function show(ContentType $contentType)
    {
        $contentType->load('contentInfos.content');
        return view('content-types.show', compact('contentType'));
    }

    /**
     * Show the form for editing the specified content type.
     */
    public function edit(ContentType $contentType)
    {
        return view('content-types.edit', compact('contentType'));
    }

    /**
     * Update the specified content type in storage.
     */
    public function update(Request $request, ContentType $contentType)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:100',
            'type_en' => 'nullable|string|max:100',
            'stats' => 'boolean',
        ]);

        $validated['stats'] = $request->has('stats') ? 1 : 0;

        $contentType->update($validated);

        return redirect()->route('content-types.index')
            ->with('success', 'تم تحديث نوع المحتوى بنجاح');
    }

    /**
     * Remove the specified content type from storage.
     */
    public function destroy(ContentType $contentType)
    {
        $contentType->delete();

        return redirect()->route('content-types.index')
            ->with('success', 'تم حذف نوع المحتوى بنجاح');
    }

    /**
     * Toggle active status
     */
    public function toggleActive(ContentType $contentType)
    {
        $newStats = $contentType->stats ? 0 : 1;
        $contentType->update(['stats' => $newStats]);

        $message = $newStats 
            ? 'تم تفعيل نوع المحتوى بنجاح' 
            : 'تم إلغاء تفعيل نوع المحتوى بنجاح';

        return redirect()->back()->with('success', $message);
    }
}
