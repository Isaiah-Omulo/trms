@extends('layouts.default')
@section('title', 'Status Log Details')

@section('content')
<div class="container-fluid mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0"><i class="fa fa-eye me-2 text-primary"></i> Status Change Details</h3>
        <a href="{{ route('request-status-logs.index') }}" class="btn btn-secondary shadow-sm">
            <i class="fa fa-arrow-left me-1"></i> Back to Logs
        </a>
    </div>

    <!-- Panel -->
    <div class="panel panel-inverse shadow-sm rounded-3">
        <div class="panel-heading">
            <h4 class="panel-title"><i class="fa fa-info-circle me-2"></i> Log Information</h4>
        </div>

        <div class="panel-body">
            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-md-6">
                    <div class="border-bottom pb-2 mb-3">
                        <h5 class="fw-bold text-secondary">Change Details</h5>
                    </div>

                    <div class="mb-3">
                        <label class="fw-semibold text-muted">Old Status</label>
                        <p class="fs-6">
                            @if($log->old_status)
                                <span class="badge bg-secondary">{{ $log->old_status }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="fw-semibold text-muted">New Status</label>
                        <p class="fs-6">
                            <span class="badge bg-{{ 
                                $log->new_status === 'Pending' ? 'warning text-dark' :
                                ($log->new_status === 'Approved' ? 'info' :
                                ($log->new_status === 'Scheduled' ? 'primary' :
                                ($log->new_status === 'Completed' ? 'success' : 'danger')))
                            }}">
                                {{ $log->new_status }}
                            </span>
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="fw-semibold text-muted">Remarks</label>
                        <p class="fs-6">{{ $log->remarks ?? '—' }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="fw-semibold text-muted">Changed By</label>
                        <p class="fs-6">{{ $log->changedBy->name ?? 'System' }}</p>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <div class="border-bottom pb-2 mb-3">
                        <h5 class="fw-bold text-secondary">Linked Request</h5>
                    </div>

                    @if($log->request)
                        <div class="mb-3">
                            <label class="fw-semibold text-muted">Request Code</label>
                            <p class="fs-6 text-monospace">{{ $log->request->request_code }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="fw-semibold text-muted">Title</label>
                            <p class="fs-6">{{ $log->request->title }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="fw-semibold text-muted">Venue</label>
                            <p class="fs-6">{{ $log->request->venue }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="fw-semibold text-muted">Event Date</label>
                            <p class="fs-6">{{ \Carbon\Carbon::parse($log->request->event_date)->format('d M Y') }}</p>
                        </div>
                    @else
                        <p class="text-muted fst-italic">No linked request found.</p>
                    @endif
                </div>
            </div>

            <hr class="my-4">
            <div class="text-end">
                <p class="text-muted mb-1"><i class="fa fa-clock me-1"></i> Logged on {{ $log->created_at->format('d M Y, h:i A') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
