<?php

namespace App\Http\Controllers;

use App\Models\RequestStatusLog;
use App\Models\Request as RequestModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequestStatusLogController extends Controller
{
    /**
     * Display all request status logs.
     * Optionally filter by specific request.
     */
    public function index(Request $request)
    {
        if (!Auth::user()->hasPermission('statuslogs.view')) {
            abort(403, 'Unauthorized');
        }

        $requestId = $request->query('request_id');

        $logs = RequestStatusLog::with(['request', 'changedBy'])
            ->when($requestId, fn($query) => $query->where('request_id', $requestId))
            ->latest()
            ->paginate(10);

        $requests = RequestModel::select('id', 'request_code', 'title')->latest()->get();

        return view('request_status_logs.index', compact('logs', 'requests', 'requestId'));
    }

    /**
     * Show form for creating a new status log.
     */
    public function create()
    {
        if (!Auth::user()->hasPermission('statuslogs.create.view')) {
            abort(403, 'Unauthorized');
        }

        $requests = RequestModel::latest()->get(['id', 'request_code', 'title']);
        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        return view('request_status_logs.create', compact('requests', 'users'));
    }

    /**
     * Store a newly created status log.
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('statuslogs.create')) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'request_id' => 'required|exists:requests,id',
            'changed_by' => 'required|exists:users,id',
            'old_status' => 'nullable|string|max:255',
            'new_status' => 'required|string|max:255',
            'remarks' => 'nullable|string|max:500',
        ]);

        RequestStatusLog::create($validated);

        return redirect()->route('request-status-logs.index')
                         ->with('success', 'Status update recorded successfully!');
    }

    /**
     * Display a single status log.
     */
    public function show($id)
    {
        if (!Auth::user()->hasPermission('statuslogs.details')) {
            abort(403, 'Unauthorized');
        }

        $log = RequestStatusLog::with(['request', 'changedBy'])->findOrFail($id);

        return view('request_status_logs.view', compact('log'));
    }

    /**
     * Show the form for editing a specific status log.
     */
    public function edit($id)
    {
        if (!Auth::user()->hasPermission('statuslogs.edit.view')) {
            abort(403, 'Unauthorized');
        }

        $log = RequestStatusLog::findOrFail($id);
        $requests = RequestModel::select('id', 'request_code', 'title')->get();
        $users = User::select('id', 'name', 'email')->get();

        return view('request_status_logs.edit', compact('log', 'requests', 'users'));
    }

    /**
     * Update a specific status log in storage.
     */
    public function update(Request $request, $id)
    {
        if (!Auth::user()->hasPermission('statuslogs.edit')) {
            abort(403, 'Unauthorized');
        }

        $log = RequestStatusLog::findOrFail($id);

        $validated = $request->validate([
            'request_id' => 'required|exists:requests,id',
            'changed_by' => 'required|exists:users,id',
            'old_status' => 'nullable|string|max:255',
            'new_status' => 'required|string|max:255',
            'remarks' => 'nullable|string|max:500',
        ]);

        $log->update($validated);

        return redirect()->route('request-status-logs.index')
                         ->with('success', 'Status log updated successfully!');
    }

    /**
     * Remove a specific status log from storage.
     */
    public function destroy($id)
    {
        if (!Auth::user()->hasPermission('statuslogs.delete')) {
            abort(403, 'Unauthorized');
        }

        $log = RequestStatusLog::findOrFail($id);
        $log->delete();

        return redirect()->route('request-status-logs.index')
                         ->with('success', 'Status log deleted successfully!');
    }
}
