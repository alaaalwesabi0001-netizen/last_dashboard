<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use App\Models\RequestType;
use App\Models\RequestStatusType;
use App\Models\RequestCategory;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    /**
     * Display a listing of the requests.
     */
    public function index(Request $request)
    {
        $query = RequestModel::with(['user', 'status', 'requestType.category']);

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('Request_Status_type_id', $request->status);
        }

        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->where('Request_type_id', $request->type);
        }

        // Filter by user
        if ($request->has('user') && $request->user) {
            $query->where('user_id', $request->user);
        }

        $requests = $query->latest()->paginate(15);
        $statuses = RequestStatusType::all();
        $types = RequestType::with('category')->get();
        $categories = RequestCategory::all();

        return view('requests.index', compact('requests', 'statuses', 'types', 'categories'));
    }

    /**
     * Show the form for creating a new request.
     */
    public function create()
    {
        $types = RequestType::with('category')->get();
        $statuses = RequestStatusType::all();
        return view('requests.create', compact('types', 'statuses'));
    }

    /**
     * Store a newly created request in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'Request_type_id' => 'required|exists:request_types,id',
            'Request_Status_type_id' => 'nullable|exists:request_status_types,id',
            'stats' => 'boolean',
        ]);

        // Set default status to pending if not provided
        if (!isset($validated['Request_Status_type_id'])) {
            $validated['Request_Status_type_id'] = 1; // قيد المراجعة
        }

        $validated['stats'] = $request->has('stats') ? 1 : 0;

        RequestModel::create($validated);

        return redirect()->route('requests.index')
            ->with('success', 'تم إنشاء الطلب بنجاح');
    }

    /**
     * Display the specified request.
     */
    public function show(RequestModel $request)
    {
        $request->load(['user', 'status', 'requestType.category', 'requestType.details.values']);
        return view('requests.show', compact('request'));
    }

    /**
     * Show the form for editing the specified request.
     */
    public function edit(RequestModel $request)
    {
        $types = RequestType::with('category')->get();
        $statuses = RequestStatusType::all();
        return view('requests.edit', compact('request', 'types', 'statuses'));
    }

    /**
     * Update the specified request in storage.
     */
    public function update(Request $httpRequest, RequestModel $request)
    {
        $validated = $httpRequest->validate([
            'Request_type_id' => 'required|exists:request_types,id',
            'Request_Status_type_id' => 'required|exists:request_status_types,id',
            'stats' => 'boolean',
        ]);

        $validated['stats'] = $httpRequest->has('stats') ? 1 : 0;

        $request->update($validated);

        return redirect()->route('requests.index')
            ->with('success', 'تم تحديث الطلب بنجاح');
    }

    /**
     * Remove the specified request from storage.
     */
    public function destroy(RequestModel $request)
    {
        $request->delete();

        return redirect()->route('requests.index')
            ->with('success', 'تم حذف الطلب بنجاح');
    }

    /**
     * Update request status (approve/reject)
     */
    public function updateStatus(Request $httpRequest, RequestModel $request)
    {
        $validated = $httpRequest->validate([
            'Request_Status_type_id' => 'required|exists:request_status_types,id',
        ]);

        $request->update($validated);

        $status = RequestStatusType::find($validated['Request_Status_type_id']);
        $message = $status->status_name === 'موافق عليه' 
            ? 'تم قبول الطلب بنجاح' 
            : ($status->status_name === 'تعذر اعتماد الطلب' 
                ? 'تم رفض الطلب' 
                : 'تم تحديث حالة الطلب بنجاح');

        return redirect()->back()
            ->with('success', $message);
    }
}
