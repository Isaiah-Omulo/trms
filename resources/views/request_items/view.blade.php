@extends('layouts.default')
@section('title', 'View Request Item')

@php
    use Carbon\Carbon;
@endphp

@section('content')
<div class="container-fluid mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0"><i class="fa fa-eye me-2 text-primary"></i> Request Item Details</h3>
        <a href="{{ route('request-items.index') }}" class="btn btn-secondary shadow-sm">
            <i class="fa fa-arrow-left me-1"></i> Back to Items
        </a>
    </div>

    <!-- Panel -->
    <div class="panel panel-inverse shadow-sm rounded-3">
        <div class="panel-heading d-flex justify-content-between align-items-center">
            <h4 class="panel-title"><i class="fa fa-box me-2"></i> Item Information</h4>
            <span class="badge bg-{{ 
                $item->status === 'Pending' ? 'warning text-dark' :
                ($item->status === 'Provided' ? 'success' : 'danger')
            }}">
                {{ $item->status }}
            </span>
        </div>

        <div class="panel-body">
            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-md-6">
                    <div class="border-bottom pb-2 mb-3">
                        <h5 class="fw-bold text-secondary">Item Details</h5>
                    </div>

                    <div class="mb-3">
                        <label class="fw-semibold text-muted">Item Name</label>
                        <p class="fs-6">{{ $item->item_name }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="fw-semibold text-muted">Quantity</label>
                        <p class="fs-6">{{ $item->quantity ?? '—' }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="fw-semibold text-muted">Remarks</label>
                        <p class="fs-6">{{ $item->remarks ?? '—' }}</p>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <div class="border-bottom pb-2 mb-3">
                        <h5 class="fw-bold text-secondary">Linked Request</h5>
                    </div>

                    @if($item->request)
                        <div class="mb-3">
                            <label class="fw-semibold text-muted">Request Code</label>
                            <p class="fs-6 text-monospace">{{ $item->request->request_code }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="fw-semibold text-muted">Title</label>
                            <p class="fs-6">{{ $item->request->title }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="fw-semibold text-muted">Venue</label>
                            <p class="fs-6">{{ $item->request->venue }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="fw-semibold text-muted">Event Date</label>
                            <p class="fs-6">{{ Carbon::parse($item->request->event_date)->format('d M Y') }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="fw-semibold text-muted">Event Time</label>
                            <p class="fs-6">{{ Carbon::parse($item->request->event_time)->format('h:i A') }}</p>
                        </div>
                    @else
                        <p class="text-muted fst-italic">No linked request found.</p>
                    @endif
                </div>
            </div>

            <!-- Divider -->
            <hr class="my-4">

            <!-- Footer Buttons -->
            <div class="text-end">
                <a href="{{ route('request-items.edit', $item->id) }}" class="btn btn-warning me-2 shadow-sm">
                    <i class="fa fa-edit me-1"></i> Edit
                </a>
                <form action="{{ route('request-items.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this item?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger shadow-sm">
                        <i class="fa fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
