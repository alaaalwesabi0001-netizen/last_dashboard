<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectStatus;
use App\Models\Governorate;
use App\Models\User;
use App\Models\Request as RequestModel;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the projects.
     */
    public function index(Request $request)
    {
        $query = Project::with(['owner', 'category', 'status', 'request', 'governorate']);

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status_id', $request->status);
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        // Filter by owner
        if ($request->has('owner') && $request->owner) {
            $query->where('owner_id', $request->owner);
        }

        // Filter by active
        if ($request->has('active')) {
            $query->where('is_active', $request->active);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('sector', 'like', '%' . $request->search . '%');
            });
        }

        $projects = $query->latest()->paginate(15);
        $statuses = ProjectStatus::all();
        $categories = ProjectCategory::all();
        $owners = User::where('stats', 1)->get();

        return view('projects.index', compact('projects', 'statuses', 'categories', 'owners'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create()
    {
        $categories = ProjectCategory::all();
        $statuses = ProjectStatus::all();
        $governorates = Governorate::where('is_active', true)->orderBy('display_order')->get();
        $owners = User::where('stats', 1)->get();
        $requests = RequestModel::with(['user', 'requestType'])->latest()->get();
        
        return view('projects.create', compact('categories', 'statuses', 'governorates', 'owners', 'requests'));
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'owner_id' => 'nullable|exists:users,id',
            'category_id' => 'nullable|exists:project_categories,id',
            'status_id' => 'nullable|exists:project_statuses,id',
            'request_id' => 'nullable|exists:requests,id',
            'required_capital' => 'nullable|numeric|min:0',
            'available_capital' => 'nullable|numeric|min:0',
            'sector' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'governorate_id' => 'nullable|exists:governorates,id',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'start_date' => 'nullable|date',
            'expected_end_date' => 'nullable|date|after_or_equal:start_date',
            'notes' => 'nullable|string',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['is_active'] = $request->has('is_active') ? true : false;

        Project::create($validated);

        return redirect()->route('projects.index')
            ->with('success', 'تم إنشاء المشروع بنجاح');
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project)
    {
        $project->load(['owner', 'category', 'status', 'request']);
        $project->increment('views_count');
        
        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project)
    {
        $categories = ProjectCategory::all();
        $statuses = ProjectStatus::all();
        $governorates = Governorate::where('is_active', true)->orderBy('display_order')->get();
        $owners = User::where('stats', 1)->get();
        $requests = RequestModel::with(['user', 'requestType'])->latest()->get();
        
        return view('projects.edit', compact('project', 'categories', 'statuses', 'governorates', 'owners', 'requests'));
    }

    /**
     * Update the specified project in storage.
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'owner_id' => 'nullable|exists:users,id',
            'category_id' => 'nullable|exists:project_categories,id',
            'status_id' => 'nullable|exists:project_statuses,id',
            'request_id' => 'nullable|exists:requests,id',
            'required_capital' => 'nullable|numeric|min:0',
            'available_capital' => 'nullable|numeric|min:0',
            'sector' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'governorate_id' => 'nullable|exists:governorates,id',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'start_date' => 'nullable|date',
            'expected_end_date' => 'nullable|date|after_or_equal:start_date',
            'actual_end_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $project->update($validated);

        return redirect()->route('projects.index')
            ->with('success', 'تم تحديث المشروع بنجاح');
    }

    /**
     * Remove the specified project from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'تم حذف المشروع بنجاح');
    }

    /**
     * Toggle project active status
     */
    public function toggleActive(Project $project)
    {
        $project->update(['is_active' => !$project->is_active]);

        $message = $project->is_active 
            ? 'تم تفعيل المشروع بنجاح' 
            : 'تم إلغاء تفعيل المشروع بنجاح';

        return redirect()->back()
            ->with('success', $message);
    }

    /**
     * Toggle project featured status
     */
    public function toggleFeatured(Project $project)
    {
        $project->update(['is_featured' => !$project->is_featured]);

        $message = $project->is_featured 
            ? 'تم تمييز المشروع بنجاح' 
            : 'تم إلغاء تمييز المشروع بنجاح';

        return redirect()->back()
            ->with('success', $message);
    }

    /**
     * AJAX search for projects
     */
    public function ajax_search(Request $request)
    {
        $search_by_text = $request->search_by_text ?? '';
        $status = $request->status ?? 'all';
        $category = $request->category ?? 'all';
        $owner = $request->owner ?? 'all';
        $active = $request->active ?? 'all';

        $query = Project::with(['owner', 'category', 'status', 'request', 'governorate']);

        // Search by text
        if ($search_by_text != '') {
            $query->where(function($q) use ($search_by_text) {
                $q->where('name', 'like', '%' . $search_by_text . '%')
                  ->orWhere('description', 'like', '%' . $search_by_text . '%')
                  ->orWhere('sector', 'like', '%' . $search_by_text . '%');
            });
        }

        // Filter by status
        if ($status != 'all') {
            $query->where('status_id', $status);
        }

        // Filter by category
        if ($category != 'all') {
            $query->where('category_id', $category);
        }

        // Filter by owner
        if ($owner != 'all') {
            $query->where('owner_id', $owner);
        }

        // Filter by active
        if ($active != 'all') {
            $query->where('is_active', $active);
        }

        $projects = $query->latest()->paginate(15);

        return view('projects.ajax_search', ['data' => $projects]);
    }
}
