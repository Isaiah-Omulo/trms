@extends('layouts.default')
@section('title', 'Request Status Logs')

@section('content')
<div class="container-fluid mt-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">
            <i class="fa fa-history me-2 text-primary"></i> Request Status Logs
        </h3>
        <a href="{{ route('requests.index') }}" class="btn btn-secondary shadow-sm">
            <i class="fa fa-arrow-left me-1"></i> Back to Requests
        </a>
    </div>

    <!-- Panel -->
    <div class="panel panel-inverse shadow-sm rounded-3">
        <div class="panel-heading">
            <h4 class="panel-title"><i class="fa fa-table me-2"></i> All Status Changes</h4>
        </div>

        <div class="panel-body">

            <!-- Search Bar -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <form method="GET" action="{{ route('request-status-logs.index') }}">
                        <div class="input-group">
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by request code, user, or status...">
                            <button type="submit" class="btn btn-outline-primary"><i class="fa fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Logs Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle table-striped border">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Request</th>
                            <th>Changed By</th>
                            <th>Old Status</th>
                            <th>New Status</th>
                            <th>Remarks</th>
                            <th>Changed At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $index => $log)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $log->request->request_code ?? '—' }}</strong><br>
                                    <small class="text-muted">{{ $log->request->title ?? '—' }}</small>
                                </td>
                                <td>{{ $log->changedBy->name ?? 'System' }}</td>
                                <td>
                                    @if($log->old_status)
                                        <span class="badge bg-secondary">{{ $log->old_status }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ 
                                        $log->new_status === 'Pending' ? 'warning text-dark' :
                                        ($log->new_status === 'Approved' ? 'info' :
                                        ($log->new_status === 'Scheduled' ? 'primary' :
                                        ($log->new_status === 'Completed' ? 'success' : 'danger')))
                                    }}">
                                        {{ $log->new_status }}
                                    </span>
                                </td>
                                <td>{{ $log->remarks ?? '—' }}</td>
                                <td>{{ $log->created_at->format('d M Y, h:i A') }}</td>
                                <td>
                                    <a href="{{ route('request-status-logs.show', $log->id) }}" class="btn btn-sm btn-outline-primary" title="View">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fa fa-info-circle me-2"></i> No status logs found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $logs->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>
</div>
@endsection
