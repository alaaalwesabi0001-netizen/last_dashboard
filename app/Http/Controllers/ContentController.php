<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Page;
use App\Models\ContentType;
use App\Models\ContentInfo;
use App\Models\ContentDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ContentController extends Controller
{
    /**
     * Display a listing of the contents.
     */
    public function index(Request $request)
    {
        $query = Content::with(['page']);

        // Filter by page
        if ($request->has('page_id') && $request->page_id) {
            $query->where('page_id', $request->page_id);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('slug', 'like', '%' . $request->search . '%')
                  ->orWhere('slug_en', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by status
        if ($request->has('stats') && $request->stats !== '') {
            $query->where('stats', $request->stats);
        }

        $contents = $query->latest()->paginate(15);
        $pages = Page::active()->get();

        return view('contents.index', compact('contents', 'pages'));
    }

    /**
     * Show the form for creating a new content.
     */
    public function create()
    {
        $pages = Page::active()->get();
        $contentTypes = ContentType::active()->get();
        return view('contents.create', compact('pages', 'contentTypes'));
    }

    /**
     * Store a newly created content in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'page_id' => 'required|exists:pages,id',
            'slug' => 'nullable|string|max:100',
            'slug_en' => 'nullable|string|max:100',
            'stats' => 'boolean',
            // Content Info
            'content_type_id' => 'nullable|exists:content_types,id',
            'content' => 'nullable|string',
            'content_en' => 'nullable|string',
            'file' => 'nullable|file|mimes:jpeg,jpg,png,gif,svg,mp4,avi,mov,wmv,mp3,wav,ogg,pdf,doc,docx|max:10240', // 10MB max
            'file_type' => 'nullable|in:image,video,audio,pdf',
            'content_info_stats' => 'boolean',
            // Content Details
            'URL' => 'nullable|string|max:500',
            'additional_info' => 'nullable|string',
            'additional_info_en' => 'nullable|string',
            'content_detail_stats' => 'boolean',
        ]);

        // Create Content
        $contentData = [
            'page_id' => $validated['page_id'],
            'slug' => $validated['slug'] ?? null,
            'slug_en' => $validated['slug_en'] ?? null,
            'stats' => $request->has('stats') ? 1 : 0,
        ];

        $content = Content::create($contentData);

        // Handle file upload
        $filePath = null;
        $fileType = null;
        $fileName = null;
        
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            
            // Determine file type
            $mimeType = $file->getMimeType();
            if (str_starts_with($mimeType, 'image/')) {
                $fileType = 'image';
                $filePath = $file->store('content/images', 'public');
            } elseif (str_starts_with($mimeType, 'video/')) {
                $fileType = 'video';
                $filePath = $file->store('content/videos', 'public');
            } elseif (str_starts_with($mimeType, 'audio/')) {
                $fileType = 'audio';
                $filePath = $file->store('content/audio', 'public');
            } elseif ($mimeType == 'application/pdf' || in_array($file->getClientOriginalExtension(), ['pdf', 'doc', 'docx'])) {
                $fileType = 'pdf';
                $filePath = $file->store('content/documents', 'public');
            } else {
                // Use provided file_type or default to pdf
                $fileType = $validated['file_type'] ?? 'pdf';
                $filePath = $file->store('content/documents', 'public');
            }
        } elseif (!empty($validated['file_type'])) {
            $fileType = $validated['file_type'];
        }

        // Create Content Info if provided
        if (!empty($validated['content']) || !empty($validated['content_en']) || !empty($validated['content_type_id']) || $filePath) {
            $contentInfo = ContentInfo::create([
                'content_id' => $content->id,
                'content_type_id' => $validated['content_type_id'] ?? null,
                'content' => $validated['content'] ?? null,
                'content_en' => $validated['content_en'] ?? null,
                'file_path' => $filePath,
                'file_type' => $fileType,
                'file_name' => $fileName,
                'stats' => $request->has('content_info_stats') ? 1 : 0,
            ]);

            // Create Content Detail if provided
            if (!empty($validated['URL']) || !empty($validated['additional_info']) || !empty($validated['additional_info_en'])) {
                ContentDetail::create([
                    'content_info_id' => $contentInfo->id,
                    'URL' => $validated['URL'] ?? null,
                    'additional_info' => $validated['additional_info'] ?? null,
                    'additional_info_en' => $validated['additional_info_en'] ?? null,
                    'stats' => $request->has('content_detail_stats') ? 1 : 0,
                ]);
            }
        }

        return redirect()->route('contents.index')
            ->with('success', 'تم إنشاء المحتوى بنجاح');
    }

    /**
     * Display the specified content.
     */
    public function show(Content $content)
    {
        $content->load([
            'page',
            'contentInfos.contentType',
            'contentInfos.contentDetails'
        ]);
        return view('contents.show', compact('content'));
    }

    /**
     * Show the form for editing the specified content.
     */
    public function edit(Content $content)
    {
        $content->load([
            'contentInfos.contentType',
            'contentInfos.contentDetails'
        ]);
        $pages = Page::active()->get();
        $contentTypes = ContentType::active()->get();
        return view('contents.edit', compact('content', 'pages', 'contentTypes'));
    }

    /**
     * Update the specified content in storage.
     */
    public function update(Request $request, Content $content)
    {
        $validated = $request->validate([
            'page_id' => 'required|exists:pages,id',
            'slug' => 'nullable|string|max:100',
            'slug_en' => 'nullable|string|max:100',
            'stats' => 'boolean',
            // Content Info
            'content_type_id' => 'nullable|exists:content_types,id',
            'content' => 'nullable|string',
            'content_en' => 'nullable|string',
            'file' => 'nullable|file|mimes:jpeg,jpg,png,gif,svg,mp4,avi,mov,wmv,mp3,wav,ogg,pdf,doc,docx|max:10240', // 10MB max
            'file_type' => 'nullable|in:image,video,audio,pdf',
            'content_info_id' => 'nullable|exists:content_info,id',
            'content_info_stats' => 'boolean',
            // Content Details
            'URL' => 'nullable|string|max:500',
            'additional_info' => 'nullable|string',
            'additional_info_en' => 'nullable|string',
            'content_detail_id' => 'nullable|exists:content_details,id',
            'content_detail_stats' => 'boolean',
        ]);

        // Update Content
        $content->update([
            'page_id' => $validated['page_id'],
            'slug' => $validated['slug'] ?? null,
            'slug_en' => $validated['slug_en'] ?? null,
            'stats' => $request->has('stats') ? 1 : 0,
        ]);

        // Handle file upload for update
        $filePath = null;
        $fileType = null;
        $fileName = null;
        
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            
            // Determine file type
            $mimeType = $file->getMimeType();
            if (str_starts_with($mimeType, 'image/')) {
                $fileType = 'image';
                $filePath = $file->store('content/images', 'public');
            } elseif (str_starts_with($mimeType, 'video/')) {
                $fileType = 'video';
                $filePath = $file->store('content/videos', 'public');
            } elseif (str_starts_with($mimeType, 'audio/')) {
                $fileType = 'audio';
                $filePath = $file->store('content/audio', 'public');
            } elseif ($mimeType == 'application/pdf' || in_array($file->getClientOriginalExtension(), ['pdf', 'doc', 'docx'])) {
                $fileType = 'pdf';
                $filePath = $file->store('content/documents', 'public');
            } else {
                $fileType = $validated['file_type'] ?? 'pdf';
                $filePath = $file->store('content/documents', 'public');
            }
        } elseif (!empty($validated['file_type'])) {
            $fileType = $validated['file_type'];
        }

        // Update or Create Content Info
        if (!empty($validated['content_info_id'])) {
            $contentInfo = ContentInfo::find($validated['content_info_id']);
            if ($contentInfo) {
                $updateData = [
                    'content_type_id' => $validated['content_type_id'] ?? null,
                    'content' => $validated['content'] ?? null,
                    'content_en' => $validated['content_en'] ?? null,
                    'stats' => $request->has('content_info_stats') ? 1 : 0,
                ];
                
                // Update file if new file uploaded
                if ($filePath) {
                    // Delete old file if exists
                    if ($contentInfo->file_path) {
                        \Storage::disk('public')->delete($contentInfo->file_path);
                    }
                    $updateData['file_path'] = $filePath;
                    $updateData['file_type'] = $fileType;
                    $updateData['file_name'] = $fileName;
                } elseif ($fileType) {
                    $updateData['file_type'] = $fileType;
                }
                
                $contentInfo->update($updateData);

                // Update or Create Content Detail
                if (!empty($validated['content_detail_id'])) {
                    $contentDetail = ContentDetail::find($validated['content_detail_id']);
                    if ($contentDetail) {
                        $contentDetail->update([
                            'URL' => $validated['URL'] ?? null,
                            'additional_info' => $validated['additional_info'] ?? null,
                            'additional_info_en' => $validated['additional_info_en'] ?? null,
                            'stats' => $request->has('content_detail_stats') ? 1 : 0,
                        ]);
                    }
                } elseif (!empty($validated['URL']) || !empty($validated['additional_info']) || !empty($validated['additional_info_en'])) {
                    ContentDetail::create([
                        'content_info_id' => $contentInfo->id,
                        'URL' => $validated['URL'] ?? null,
                        'additional_info' => $validated['additional_info'] ?? null,
                        'additional_info_en' => $validated['additional_info_en'] ?? null,
                        'stats' => $request->has('content_detail_stats') ? 1 : 0,
                    ]);
                }
            }
        } elseif (!empty($validated['content']) || !empty($validated['content_en']) || !empty($validated['content_type_id']) || $filePath) {
            $contentInfo = ContentInfo::create([
                'content_id' => $content->id,
                'content_type_id' => $validated['content_type_id'] ?? null,
                'content' => $validated['content'] ?? null,
                'content_en' => $validated['content_en'] ?? null,
                'file_path' => $filePath,
                'file_type' => $fileType,
                'file_name' => $fileName,
                'stats' => $request->has('content_info_stats') ? 1 : 0,
            ]);

            if (!empty($validated['URL']) || !empty($validated['additional_info']) || !empty($validated['additional_info_en'])) {
                ContentDetail::create([
                    'content_info_id' => $contentInfo->id,
                    'URL' => $validated['URL'] ?? null,
                    'additional_info' => $validated['additional_info'] ?? null,
                    'additional_info_en' => $validated['additional_info_en'] ?? null,
                    'stats' => $request->has('content_detail_stats') ? 1 : 0,
                ]);
            }
        }

        return redirect()->route('contents.index')
            ->with('success', 'تم تحديث المحتوى بنجاح');
    }

    /**
     * Remove the specified content from storage.
     */
    public function destroy(Content $content)
    {
        // Delete associated files
        foreach ($content->contentInfos as $contentInfo) {
            if ($contentInfo->file_path) {
                \Storage::disk('public')->delete($contentInfo->file_path);
            }
        }

        $content->delete();

        return redirect()->route('contents.index')
            ->with('success', 'تم حذف المحتوى بنجاح');
    }

    /**
     * Toggle active status
     */
    public function toggleActive(Content $content)
    {
        $newStats = $content->stats ? 0 : 1;
        $content->update(['stats' => $newStats]);

        $message = $newStats 
            ? 'تم تفعيل المحتوى بنجاح' 
            : 'تم إلغاء تفعيل المحتوى بنجاح';

        return redirect()->back()->with('success', $message);
    }

    /**
     * AJAX search for contents
     */
    public function ajax_search(Request $request)
    {
        $search_by_text = $request->search_by_text ?? '';
        $page_id = $request->page_id ?? 'all';
        $stats = $request->stats ?? 'all';

        $query = Content::with(['page']);

        // Search by text
        if ($search_by_text != '') {
            $query->where(function($q) use ($search_by_text) {
                $q->where('slug', 'like', '%' . $search_by_text . '%')
                  ->orWhere('slug_en', 'like', '%' . $search_by_text . '%');
            });
        }

        // Filter by page
        if ($page_id != 'all') {
            $query->where('page_id', $page_id);
        }

        // Filter by status
        if ($stats != 'all') {
            $query->where('stats', $stats);
        }

        $contents = $query->latest()->paginate(15);

        return view('contents.ajax_search', ['data' => $contents]);
    }
}
