@extends('layouts.default')
@section('title', 'Returns List')

@section('content')
<div class="container-fluid mt-5">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0"><i class="fa fa-undo me-2 text-primary"></i> Returns Management</h3>
        <a href="{{ route('returns.create') }}" class="btn btn-primary shadow-sm">
            <i class="fa fa-plus-circle me-1"></i> Record New Return
        </a>
    </div>

    <!-- Returns Table Panel -->
    <div class="panel panel-inverse shadow-sm rounded-3">
        <div class="panel-heading">
            <h4 class="panel-title"><i class="fa fa-list me-2"></i> All Return Records</h4>
        </div>
        <div class="panel-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Request Code</th>
                            <th>Return Date</th>
                            <th>Returned By</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($returns as $return)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold">{{ $return->request->request_code ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ Str::limit($return->request->title ?? 'Request Deleted', 30) }}</small>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($return->return_date)->format('d M Y') }}</td>
                                <td>{{ $return->returnedBy->name ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge fs-6 bg-opacity-20 text-{{ $return->status === 'Verified' ? 'success' : 'warning' }} border border-{{ $return->status === 'Verified' ? 'success' : 'warning' }}">
                                        {{ $return->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('returns.show', $return->id) }}" class="btn btn-sm btn-info me-1" title="View Details">
                                        <i class="fa fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="fa fa-inbox fa-3x mb-2"></i>
                                    <p class="mb-0 fs-5">No return records found.</p>
                                    <small>When a return is recorded, it will appear here.</small>
                                </td>
                            </tr>
                        @endforelse {{-- ✅ THIS IS THE FIX --}}
                    </tbody>
                </table>
            </div>
        </div>
        @if($returns->hasPages())
        <div class="panel-footer bg-light">
            {{ $returns->links() }}
        </div>
        @endif
    </div>
</div>
@endsection