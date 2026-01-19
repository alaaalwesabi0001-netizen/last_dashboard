<?php

namespace App\Http\Controllers;

use App\Models\ProcessHistory;
use App\Models\User;
use Illuminate\Http\Request;

class ProcessHistoryController extends Controller
{
    /**
     * Display a listing of the process history.
     */
    public function index(Request $request)
    {
        $this->checkPermission('view', 'process-history.index');

        $query = ProcessHistory::with('user');

        // Search by process description
        if ($request->has('search') && $request->search) {
            $query->where('process', 'like', '%' . $request->search . '%');
        }

        // Filter by user
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by process type
        if ($request->has('process_type') && $request->process_type) {
            $query->where('process_type', $request->process_type);
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('stats', $request->status);
        }

        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $processes = $query->latest('created_at')->paginate(20);

        // Get all users for filter dropdown
        $users = User::orderBy('name')->get();

        // Process types for filter
        $processTypes = [
            'create' => 'إضافة',
            'update' => 'تعديل',
            'delete' => 'حذف',
            'view' => 'عرض',
            'login' => 'تسجيل دخول',
            'logout' => 'تسجيل خروج'
        ];

        return view('process-history.index', compact('processes', 'users', 'processTypes'));
    }

    /**
     * Display the specified process history.
     */
    public function show(ProcessHistory $processHistory)
    {
        $this->checkPermission('view', 'process-history.show');

        $processHistory->load('user');

        return view('process-history.show', compact('processHistory'));
    }

    /**
     * AJAX search for process history
     */
    public function ajax_search(Request $request)
    {
        $this->checkPermission('view', 'process-history.ajax-search');

        $search_by_text = $request->search_by_text ?? '';
        $user_id = $request->user_id ?? 'all';
        $process_type = $request->process_type ?? 'all';
        $status = $request->status ?? 'all';
        $date_from = $request->date_from ?? '';
        $date_to = $request->date_to ?? '';

        $query = ProcessHistory::with('user');

        // Search by text
        if ($search_by_text != '') {
            $query->where('process', 'like', '%' . $search_by_text . '%');
        }

        // Filter by user
        if ($user_id != 'all') {
            $query->where('user_id', $user_id);
        }

        // Filter by process type
        if ($process_type != 'all') {
            $query->where('process_type', $process_type);
        }

        // Filter by status
        if ($status != 'all') {
            $query->where('stats', $status);
        }

        // Filter by date range
        if ($date_from != '') {
            $query->whereDate('created_at', '>=', $date_from);
        }

        if ($date_to != '') {
            $query->whereDate('created_at', '<=', $date_to);
        }

        $processes = $query->latest('created_at')->paginate(20);

        return view('process-history.ajax_search', ['data' => $processes]);
    }
}

