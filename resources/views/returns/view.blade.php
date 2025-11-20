@extends('layouts.default')
@section('title', 'Return Details')

@php
    use Carbon\Carbon;
@endphp

@push('styles')
{{-- Custom CSS for a professional and beautiful view page --}}
<style>
    body {
        background-color: #f4f7f6; /* A slightly softer background */
    }
    .info-card .list-group-item {
        background-color: transparent;
        border: none;
        padding: 0.8rem 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .info-card .label {
        color: #6c757d;
        font-weight: 500;
        display: flex;
        align-items: center;
    }
    .info-card .label i {
        width: 20px;
        text-align: center;
        margin-right: 0.75rem;
        color: #adb5bd;
    }
    .info-card .value {
        font-weight: 600;
        color: #343a40;
        text-align: right;
    }
</style>
@endpush

@section('content')
<div class="container-fluid mt-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Return Details</h3>
            <small class="text-muted">For Request Code: {{ $return->request->request_code ?? 'N/A' }}</small>
        </div>
        <a href="{{ route('returns.index') }}" class="btn btn-secondary shadow-sm">
            <i class="fa fa-arrow-left me-1"></i> Back to Returns List
        </a>
    </div>

    <div class="row">
        <!-- ========================== Main Content (Left Column) ========================== -->
        <div class="col-lg-8">
            <!-- Returned Items Card -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold"><i class="fa fa-boxes me-2 text-primary"></i> Returned Items & Conditions</h5>
                </div>
                <div class="card-body p-0">
                    @if($return->items->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="py-3 ps-4">Item Name</th>
                                        <th>Condition</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($return->items as $item)
                                        <tr>
                                            <td class="ps-4 fw-500">{{ $item->requestItem->item_name ?? 'Item Deleted' }}</td>
                                            <td>
                                                <span class="badge fs-6 bg-opacity-20 text-{{ 
                                                    $item->condition === 'Good' ? 'success' :
                                                    ($item->condition === 'Damaged' ? 'warning' : 'danger')
                                                }} border border-{{
                                                    $item->condition === 'Good' ? 'success' :
                                                    ($item->condition === 'Damaged' ? 'warning' : 'danger')
                                                }}">
                                                    {{ $item->condition }}
                                                </span>
                                            </td>
                                            <td>{{ $item->remarks ?: '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted p-4 fst-italic">No items were recorded for this return.</p>
                    @endif
                </div>
            </div>

             <!-- General Remarks Card -->
            @if($return->remarks)
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold"><i class="fa fa-comment-dots me-2 text-primary"></i> General Remarks</h5>
                </div>
                <div class="card-body">
                    <p class="fst-italic mb-0">"{{ $return->remarks }}"</p>
                </div>
            </div>
            @endif
        </div>

        <!-- ========================== Sidebar (Right Column) ========================== -->
        <div class="col-lg-4">
            <!-- Actions Card -->
            @if($return->status === 'Pending' && Auth::user()->hasPermission('returns.verify'))
                <div class="card shadow-sm border-0 rounded-3 mb-4">
                    <div class="card-header bg-light py-3">
                         <h5 class="card-title mb-0 fw-bold"><i class="fa fa-tasks me-2"></i> Actions</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Verifying will confirm the return and restock eligible items.</p>
                         <div class="d-grid">
                             <form action="{{ route('returns.verify', $return->id) }}" method="POST">
                                 @csrf
                                 @method('PATCH')
                                 <button type="submit" class="btn btn-success btn-lg w-100">
                                     <i class="fa fa-check-circle me-1"></i> Verify this Return
                                 </button>
                             </form>
                         </div>
                    </div>
                </div>
            @endif

            <!-- Information Card -->
            <div class="card shadow-sm border-0 rounded-3 mb-4 info-card">
                <div class="card-header bg-light py-3">
                    <h5 class="card-title mb-0 fw-bold"><i class="fa fa-info-circle me-2"></i>Summary</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <span class="label"><i class="fa fa-flag"></i> Status</span>
                            <span class="value">
                                <span class="badge fs-6 bg-{{ 
                                    $return->status === 'Pending' ? 'warning text-dark' : 'success'
                                }}">
                                    {{ $return->status }}
                                </span>
                            </span>
                        </li>
                        <li class="list-group-item">
                            <span class="label"><i class="fa fa-calendar-check"></i> Return Date</span>
                            <span class="value">{{ Carbon::parse($return->return_date)->format('D, M j, Y') }}</span>
                        </li>
                        <li class="list-group-item">
                            <span class="label"><i class="fa fa-user-friends"></i> Returned By</span>
                            <span class="value">{{ $return->returnedBy->name ?? 'N/A' }}</span>
                        </li>
                         <li class="list-group-item">
                            <span class="label"><i class="fa fa-user-shield"></i> Verified By</span>
                            <span class="value">{{ $return->verifiedBy->name ?? 'Pending Verification' }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Related Request Card -->
            <div class="card shadow-sm border-0 rounded-3 mb-4 info-card">
                 <div class="card-header bg-light py-3">
                    <h5 class="card-title mb-0 fw-bold"><i class="fa fa-link me-2"></i>Related Request</h5>
                </div>
                <div class="card-body">
                     <ul class="list-group list-group-flush">
                         <li class="list-group-item">
                            <span class="label"><i class="fa fa-hashtag"></i> Code</span>
                            <span class="value">{{ $return->request->request_code ?? 'N/A' }}</span>
                        </li>
                        <li class="list-group-item">
                            <span class="label"><i class="fa fa-calendar-alt"></i> Event Date</span>
                             <span class="value">{{ $return->request ? Carbon::parse($return->request->event_date)->format('d M Y') : 'N/A' }}</span>
                        </li>
                     </ul>
                </div>
                <div class="card-footer bg-white text-center">
                    <a href="{{ $return->request ? route('requests.show', $return->request->id) : '#' }}" class="btn btn-outline-primary btn-sm">
                        View Original Request
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection