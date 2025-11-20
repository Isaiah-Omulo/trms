@extends('layouts.default')
@section('title', 'Requests List')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')
<div class="container-fluid mt-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0"><i class="fa fa-list me-2 text-primary"></i> Requests Management</h3>
        <a href="{{ route('requests.create') }}" class="btn btn-primary shadow-sm">
            <i class="fa fa-plus-circle me-1"></i> New Request
        </a>
    </div>

    <!-- Panel -->
    <div class="panel panel-inverse shadow-sm rounded-3">
        <div class="panel-heading">
            <h4 class="panel-title"><i class="fa fa-table me-2"></i> All Requests</h4>
        </div>

        <div class="panel-body">

            <!-- Search bar -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <form method="GET" action="{{ route('requests.index') }}">
                        <div class="input-group">
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by title, venue or status...">
                            <button type="submit" class="btn btn-outline-primary"><i class="fa fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Requests Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle table-striped border">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Request Code</th>
                            <th>Title</th>
                            <th>Venue</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Requested By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $index => $request)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="text-monospace">{{ $request->request_code }}</td>
                                <td>{{ Str::limit($request->title, 30) }}</td>
                                <td>{{ $request->venue }}</td>
                                <td>{{ \Carbon\Carbon::parse($request->event_date)->format('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($request->event_time)->format('h:i A') }}</td>
                                <td>
                                    @switch($request->status)
                                        @case('Pending')
                                            <span class="badge bg-warning text-dark">{{ $request->status }}</span>
                                            @break
                                        @case('Approved')
                                            <span class="badge bg-info">{{ $request->status }}</span>
                                            @break
                                        @case('Scheduled')
                                            <span class="badge bg-primary">{{ $request->status }}</span>
                                            @break
                                        @case('Completed')
                                            <span class="badge bg-success">{{ $request->status }}</span>
                                            @break
                                        @case('Rejected')
                                            <span class="badge bg-danger">{{ $request->status }}</span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ $request->status }}</span>
                                    @endswitch
                                </td>
                                <td>{{ $request->user->name ?? 'N/A' }}</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('requests.show', $request->id) }}" class="btn btn-sm btn-outline-primary" title="View"><i class="fa fa-eye"></i></a>
                                      
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="fa fa-info-circle me-2"></i> No requests found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $requests->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>
</div>
@endsection
