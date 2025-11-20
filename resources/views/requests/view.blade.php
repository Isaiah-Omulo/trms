@extends('layouts.default')
@section('title', 'View Request Details')

@php
    use Carbon\Carbon;
@endphp

@push('styles')
{{-- Custom CSS for a professional and beautiful view page --}}
<style>
    body {
        background-color: #f4f7f6; /* A slightly softer background for the entire page */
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
   .timeline {
    position: relative;
    padding-left: 1rem;
}

.timeline-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 1.25rem;
}

.timeline-icon {
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 0.75rem;
    box-shadow: 0 0 4px rgba(0,0,0,0.1);
}

.timeline-content {
    background: #f8f9fa;
    border-radius: 0.75rem;
    padding: 0.75rem 1rem;
    flex-grow: 1;
    box-shadow: inset 0 0 2px rgba(0,0,0,0.05);
}

.timeline-item:last-child {
    margin-bottom: 0;
}


</style>
@endpush

@section('content')
<div class="container-fluid mt-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Request Details</h3>
            <small class="text-muted">Request Code: {{ $request->request_code }}</small>
        </div>
        <a href="{{ route('requests.index') }}" class="btn btn-secondary shadow-sm">
            <i class="fa fa-arrow-left me-1"></i> Back to List
        </a>
    </div>

    <div class="row">
        <!-- ========================== Main Content (Left Column) ========================== -->
        <div class="col-lg-8">
            <!-- Request Details Card -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-header bg-white py-3">
                    <h4 class="card-title mb-0 fw-bold"><i class="fa fa-file-alt me-2 text-primary"></i> {{ $request->title }}</h4>
                </div>
                <div class="card-body">
                    @if($request->description)
                        <h6 class="text-muted">Description</h6>
                        <p>{{ $request->description }}</p>
                    @endif
                    @if($request->remarks)
                        <h6 class="text-muted mt-3">Additional Remarks from Requester</h6>
                        <p class="fst-italic">"{{ $request->remarks }}"</p>
                    @endif
                </div>
            </div>

            <!-- Requested Items Card -->
        
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-header bg-white py-3">
                     <h5 class="card-title mb-0 fw-bold"><i class="fa fa-boxes me-2 text-primary"></i> Requested Services & Items</h5>
                </div>
                <div class="card-body p-0">
                    @if($request->items->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="py-3 ps-4">Item/Service (Asset Tag)</th>
                                        <th>Status</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($request->items as $item)
                                        <tr>
                                            {{-- ========================================================= --}}
                                            {{-- ✅ START: MODIFICATION 1 - ITEM/SERVICE COLUMN          --}}
                                            {{-- ========================================================= --}}
                                            <td class="ps-4 fw-500">
                                                {{ $item->item_name }}
                                                {{-- If this item has been provided and has a linked asset, display its tag --}}
                                                @if($item->status === 'Provided' && $item->asset)
                                                    <span class="text-muted fw-normal">({{ $item->asset->asset_tag }})</span>
                                                @endif
                                            </td>
                                            {{-- ========================================================= --}}
                                            {{-- ✅ END: MODIFICATION 1                                   --}}
                                            {{-- ========================================================= --}}


                                            {{-- ========================================================= --}}
                                            {{-- ✅ START: MODIFICATION 2 - STATUS COLUMN (SIMPLIFIED)    --}}
                                            {{-- ========================================================= --}}
                                            <td>
                                                @if($item->status === 'Provided' || $item->status === 'Completed')
                                                    <span class="badge bg-success">{{ $item->status }}</span>
                                                @elseif($item->status === 'Rejected')
                                                    <span class="badge bg-danger">Rejected</span>
                                                @elseif($item->status === 'Pending')
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ $item->status }}</span>
                                                @endif
                                            </td>
                                            {{-- ========================================================= --}}
                                            {{-- ✅ END: MODIFICATION 2                                   --}}
                                            {{-- ========================================================= --}}

                                            <td class="text-center">
                                            @if($item->status === "Pending")
                                                {{-- This section for buttons remains unchanged --}}
                                                @if($item->serviceCatalog && $item->serviceCatalog->type === 'Asset')
                                                    <button type="button" class="btn btn-success btn-sm js-assign-asset-btn" 
                                                            title="Assign a specific asset"
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#assignAssetModal"
                                                            data-item-name="{{ $item->item_name }}"
                                                            data-catalog-id="{{ $item->serviceCatalog->id }}"
                                                            data-action-url="{{ route('request-items.approve', ['request' => $item->request_id, 'item' => $item->id]) }}">
                                                        <i class="fa fa-check"></i> Provide
                                                    </button>
                                                @else
                                                    <form action="{{ route('request-items.approve', ['request' => $item->request_id, 'item' => $item->id]) }}" method="POST" class="d-inline">
                                                        @csrf 
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-success btn-sm" title="Approve Service"><i class="fa fa-check"></i> Approve</button>
                                                    </form>
                                                @endif
                                                
                                                <button type="button" class="btn btn-danger btn-sm js-reject-item-btn"
                                                        title="Reject Item"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#rejectItemModal"
                                                        data-item-name="{{ $item->item_name }}"
                                                        data-action-url="{{ route('request-items.reject', ['request' => $item->request_id, 'item' => $item->id]) }}">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            @else
                                                {{-- This text now correctly corresponds to your "Processed" request --}}
                                                <span class="text-muted fst-italic">Processed</span>
                                            @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted p-4 fst-italic">No items were attached to this request.</p>
                    @endif
                </div>
            </div>

            <!-- Request History Card -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white d-flex align-items-center justify-content-between py-3">
                <h5 class="card-title mb-0 fw-semibold text-dark">
                    <i class="fa fa-history me-2 text-primary"></i> Request History
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    {{-- Request creation --}}
                    <div class="timeline-item">
                        <div class="timeline-icon bg-primary text-white">
                            <i class="fa fa-paper-plane"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="small text-muted">{{ $request->created_at->format('d M Y, h:i A') }}</div>
                            <div class="fw-semibold">Request submitted by {{ $request->user->name }}.</div>
                        </div>
                    </div>

                    {{-- Status updates --}}
                    @foreach($request->statusLogs->sortBy('created_at') as $log)
                    <div class="timeline-item">
                        <div class="timeline-icon bg-light text-primary border">
                            <i class="fa fa-check-circle"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="small text-muted">{{ $log->created_at->format('d M Y, h:i A') }}</div>
                            <div>
                                @if($log->old_status === 'Pending' && ($log->new_status === 'Provided' || $log->new_status === 'Rejected'))
                                    Item-level update by <span class="fw-semibold">{{ $log->changer->name ?? 'System' }}</span>.
                                @else
                                    Status changed to 
                                    <span class="fw-bold text-capitalize text-{{ $log->new_status === 'Rejected' ? 'danger' : ($log->new_status === 'Provided' ? 'success' : 'primary') }}">
                                        {{ $log->new_status }}
                                    </span>
                                    by <span class="fw-semibold">{{ $log->changer->name ?? 'System' }}</span>.
                                @endif
                            </div>

                            @if($log->remarks)
                                <div class="mt-1 text-secondary fst-italic">
                                    <i class="fa fa-comment-dots me-1"></i> "{{ $log->remarks }}"
                                </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        </div>

        <!-- ========================== Sidebar (Right Column) ========================== -->
        <div class="col-lg-4">
            <!-- Information Card -->
            <div class="card shadow-sm border-0 rounded-3 mb-4 info-card">
                 <div class="card-header bg-light py-3">
                    <h5 class="card-title mb-0 fw-bold"><i class="fa fa-info-circle me-2"></i>Summary</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <span class="label"><i class="fa fa-flag"></i> Overall Status: </span>
                            <span class="value">
                                <span class="badge fs-6 bg-{{ 
                                    $request->status === 'Pending' ? 'warning text-dark' :
                                    ($request->status === 'Approved' || $request->status === 'Partial Approval' ? 'info' :
                                    ($request->status === 'Completed' ? 'success' : 'danger'))
                                }}">
                                    {{ $request->status }}
                                </span>
                            </span>
                        </li>
                        <li class="list-group-item">
                            <span class="label"><i class="fa fa-user"></i> Requested By: </span>
                            <span class="value">{{ $request->user->name ?? 'N/A' }}</span>
                        </li>
                         <li class="list-group-item">
                            <span class="label"><i class="fa fa-user-tag"></i> Applicant Role: </span>
                            <span class="value">{{ $request->applying_as === 'Other' ? $request->applying_as_other : $request->applying_as }}</span>
                        </li>
                        <li class="list-group-item">
                            <span class="label"><i class="fa fa-calendar-alt"></i> Event Date: </span>
                            <span class="value">{{ Carbon::parse($request->event_date)->format('D, M j, Y') }}</span>
                        </li>
                         <li class="list-group-item">
                            <span class="label"><i class="fa fa-clock"></i> Event Time: </span>
                            <span class="value">{{ Carbon::parse($request->event_time)->format('h:i A') }}</span>
                        </li>
                        <li class="list-group-item">
                            <span class="label"><i class="fa fa-map-marker-alt"></i> Venue: </span>
                            <span class="value">{{ $request->venue }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Supporting Document Card -->
            @if($request->applying_as === 'Student')
                <div class="card shadow-sm border-0 rounded-3 mb-4">
                     <div class="card-header bg-light py-3">
                         <h5 class="card-title mb-0 fw-bold"><i class="fa fa-paperclip me-2"></i> Supporting Document</h5>
                    </div>
                    <div class="card-body text-center">
                        @if($request->supporting_document_path && file_exists(public_path($request->supporting_document_path)))
                            <a href="{{ asset($request->supporting_document_path) }}" target="_blank" class="btn btn-primary">
                                <i class="fa fa-download me-2"></i> View Uploaded Document
                            </a>
                        @else
                            <p class="text-danger mb-0">Document not provided or has been removed.</p>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>




<div class="modal fade" id="assignAssetModal" tabindex="-1" aria-labelledby="assignAssetModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="assignAssetForm" method="POST">
                @csrf
                @method('PATCH')

                <div class="modal-header">
                    <h5 class="modal-title" id="assignAssetModalLabel">Assign an Asset for <span id="modalItemName" class="fw-bold"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Please select a specific, available asset from the list below to provide to the user.</p>
                    <div id="modalAssetList" class="border rounded p-3" style="max-height: 300px; overflow-y: auto;">
                        <!-- Asset list will be loaded here by JavaScript -->
                        <div class="text-center" id="modalLoader">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Fetching available assets...</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="confirmAssignBtn" disabled>
                        <i class="fa fa-link me-1"></i> Confirm & Assign
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>



{{-- ========================================================= --}}
{{-- ✅ START: NEW REJECTION MODAL                          --}}
{{-- ========================================================= --}}
<div class="modal fade" id="rejectItemModal" tabindex="-1" aria-labelledby="rejectItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="rejectItemForm" method="POST">
                @csrf
                @method('PATCH')

                <div class="modal-header">
                    <h5 class="modal-title" id="rejectItemModalLabel">Reason for Rejection: <span id="modalRejectItemName" class="fw-bold"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Please provide a clear reason why this item is being rejected. This will be sent to the user.</p>
                    <div class="mb-3">
                        <label for="rejection_remarks" class="form-label">Rejection Reason</label>
                        <textarea class="form-control" id="rejection_remarks" name="remarks" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fa fa-times-circle me-1"></i> Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- ========================================================= --}}
{{-- ✅ END: NEW REJECTION MODAL                            --}}
{{-- ========================================================= --}}
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const assignModal = new bootstrap.Modal(document.getElementById('assignAssetModal'));
    const modalForm = $('#assignAssetForm');
    const modalItemName = $('#modalItemName');
    const modalAssetList = $('#modalAssetList');
    const modalLoader = $('#modalLoader');
    const confirmBtn = $('#confirmAssignBtn');
    
    // URL template for fetching assets. We'll replace '__ID__' with the actual catalog ID.
    const urlTemplate = "{{ route('request-items.getAvailableAssets', ['serviceCatalog' => '__ID__']) }}";

    // When any "Provide" button for an asset is clicked...
    $('.js-assign-asset-btn').on('click', function() {
        // 1. Get data from the button
        const itemName = $(this).data('itemName');
        const catalogId = $(this).data('catalogId');
        const actionUrl = $(this).data('actionUrl');

        // 2. Prepare the modal
        modalItemName.text(itemName);
        modalForm.attr('action', actionUrl);
        modalAssetList.html('').append(modalLoader.clone().show()); // Show loader
        confirmBtn.prop('disabled', true);

        // 3. Fetch the list of available assets
        const finalUrl = urlTemplate.replace('__ID__', catalogId);
        
        $.ajax({
            url: finalUrl,
            type: 'GET',
            success: function(assets) {
                modalLoader.hide();
                modalAssetList.empty();

                if (assets && assets.length > 0) {
                    // Build radio buttons for each asset
                    $.each(assets, function(index, asset) {
                        const radioHtml = `
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="asset_id" id="asset_${asset.id}" value="${asset.id}" required>
                                <label class="form-check-label" for="asset_${asset.id}">
                                    <strong>Asset Tag:</strong> ${asset.asset_tag}
                                </label>
                            </div>
                        `;
                        modalAssetList.append(radioHtml);
                    });
                } else {
                    modalAssetList.html('<p class="text-danger text-center">No available assets of this type were found in the inventory.</p>');
                }
            },
            error: function() {
                modalLoader.hide();
                modalAssetList.html('<p class="text-danger text-center">Failed to load asset list. Please try again.</p>');
            }
        });
    });

    // Enable the confirm button only when an asset is selected
    modalAssetList.on('change', 'input[name="asset_id"]', function() {
        if ($(this).is(':checked')) {
            confirmBtn.prop('disabled', false);
        }
    });

    // Reset the modal when it's closed to avoid showing old data
    $('#assignAssetModal').on('hidden.bs.modal', function () {
        modalAssetList.html('').append(modalLoader.clone().show());
        confirmBtn.prop('disabled', true);
        modalForm.attr('action', '#');
    });


     // ✅ START: NEW SCRIPT FOR REJECTION MODAL
    // =========================================================
    const rejectModal = document.getElementById('rejectItemModal');
    const rejectModalForm = $('#rejectItemForm');
    const modalRejectItemName = $('#modalRejectItemName');

    // When any "Reject" button is clicked...
    $('.js-reject-item-btn').on('click', function() {
        // 1. Get data from the button
        const itemName = $(this).data('itemName');
        const actionUrl = $(this).data('actionUrl');

        // 2. Prepare the modal
        modalRejectItemName.text(itemName);
        rejectModalForm.attr('action', actionUrl);
    });

    // Reset the modal when it's closed to avoid showing old data
    $(rejectModal).on('hidden.bs.modal', function () {
        rejectModalForm.attr('action', '#');
        rejectModalForm[0].reset(); // Clears the textarea
    });
    // =========================================================
    // ✅ END: NEW SCRIPT FOR REJECTION MODAL
});
</script>
@endpush