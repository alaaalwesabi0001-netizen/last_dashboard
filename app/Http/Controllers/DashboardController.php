<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Governorate;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        // جلب المشاريع النشطة مع المحافظات والإحداثيات
        $projects = Project::where('is_active', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with(['governorate', 'category', 'status'])
            ->get()
            ->map(function($project) {
                return [
                    'id' => $project->id,
                    'name' => $project->name,
                    'description' => $project->description,
                    'latitude' => (float)$project->latitude,
                    'longitude' => (float)$project->longitude,
                    'governorate' => $project->governorate ? $project->governorate->name : 'غير محدد',
                    'category' => $project->category ? $project->category->name : 'غير محدد',
                    'status' => $project->status ? $project->status->name : 'غير محدد',
                    'sector' => $project->sector,
                    'location' => $project->location,
                    'required_capital' => $project->required_capital,
                    'available_capital' => $project->available_capital,
                ];
            });

        // جلب إحصائيات المحافظات
        $governoratesStats = Governorate::withCount(['projects' => function($query) {
            $query->where('is_active', true);
        }])->get();

        return view('dashboard.index', compact('projects', 'governoratesStats'));
    }
}

