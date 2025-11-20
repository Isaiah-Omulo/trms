@extends('layouts.default')
@section('title', 'Create Return Record')

@push('styles')
<style>
    /* Style for the loading spinner */
    #item-loader {
        display: none; /* Hidden by default */
    }
</style>
@endpush

@section('content')
<div class="container-fluid mt-4">
    <form action="{{ route('returns.store') }}" method="POST">
        @csrf
        <div class="row">
            <!-- Left Column: Details & Actions -->
            <div class="col-lg-4">
                <div class="panel panel-inverse shadow-sm rounded-3">
                    <div class="panel-heading">
                        <h4 class="panel-title"><i class="fa fa-info-circle me-2"></i>Return Details</h4>
                    </div>
                    <div class="panel-body">
                        <!-- Returned By -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Returned By</label>
                            <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
                            <input type="hidden" name="returned_by" value="{{ Auth::id() }}">
                        </div>
                        <!-- Return Date -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Return Date</label>
                            <input type="date" name="return_date" class="form-control" value="{{ now()->toDateString() }}" required>
                        </div>
                        <!-- General Remarks -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">General Remarks</label>
                            <textarea name="remarks" class="form-control" rows="4" placeholder="Any general notes about this return..."></textarea>
                        </div>
                    </div>
                    <div class="panel-footer text-end bg-light">
                        <button type="submit" id="save-return-btn" class="btn btn-primary btn-lg shadow-sm" disabled>
                            <i class="fa fa-save me-1"></i> Save Return
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Column: Request & Items -->
            <div class="col-lg-8">
                <!-- Step 1: Select Request -->
                <div class="panel panel-inverse shadow-sm rounded-3 mb-4">
                     <div class="panel-heading">
                        <h4 class="panel-title"><i class="fa fa-search me-2"></i>Step 1: Select Request</h4>
                    </div>
                    <div class="panel-body">
                        <label for="request_id" class="form-label fw-semibold">Choose the request to process a return for:</label>
                        <select name="request_id" id="request_id" class="form-select form-select-lg" required>
                            <option value="">-- Click here to choose a request --</option>
                            @foreach($candidateRequests as $req)
                                <option value="{{ $req->id }}" {{ $selectedRequest && $selectedRequest->id == $req->id ? 'selected' : '' }}>
                                    {{ $req->request_code }} — {{ $req->title }} ({{ $req->event_date->format('d M Y') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Step 2: Log Item Conditions -->
                <div class="panel panel-inverse shadow-sm rounded-3">
                     <div class="panel-heading">
                        <h4 class="panel-title"><i class="fa fa-clipboard-check me-2"></i>Step 2: Log Item Conditions</h4>
                    </div>
                    <div class="panel-body">
                        <!-- Loading Spinner -->
                        <div id="item-loader" class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Fetching items...</p>
                        </div>
                        
                        <!-- Items Table Container -->
                        <div id="items-container" class="table-responsive" style="display: none;">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50%;">Item/Service</th>
                                        <th style="width: 25%;">Condition <span class="text-danger">*</span></th>
                                        <th style="width: 25%;">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody id="items-table-body">
                                    <!-- Rows will be dynamically inserted here -->
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Placeholder Text -->
                        <div id="items-placeholder" class="text-center text-muted py-5">
                            <i class="fa fa-inbox fa-2x mb-2"></i>
                            <p>Items available for return will appear here once a request is selected.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

<!-- In resources/views/returns/create.blade.php -->
<!-- In resources/views/returns/create.blade.php -->
@push('scripts')
<script>
$(document).ready(function() {
    const requestSelect = $('#request_id');
    const itemsContainer = $('#items-container');
    const itemsTableBody = $('#items-table-body');
    const loader = $('#item-loader');
    const placeholder = $('#items-placeholder');
    const saveButton = $('#save-return-btn');

    const urlTemplate = "{{ route('returns.getItems', ['request' => '__ID__']) }}";

    function fetchItemsForRequest(requestId) {
        if (!requestId) {
            placeholder.show();
            itemsContainer.hide();
            itemsTableBody.empty();
            saveButton.prop('disabled', true);
            return;
        }

        loader.show();
        placeholder.hide();
        itemsContainer.hide();
        itemsTableBody.empty();
        saveButton.prop('disabled', true);

        const finalUrl = urlTemplate.replace('__ID__', requestId);

        $.ajax({
            url: finalUrl,
            type: 'GET',
            success: function(items) {
                loader.hide();
                if (items.length > 0) {
                    $.each(items, function(index, item) {
                        let rowHtml = '';

                        if (item.service_catalog && item.service_catalog.type === 'Asset') {
                            // --- RENDER ROW FOR AN ASSET (with condition dropdown) ---

                            // ✅ --- MODIFICATION START --- ✅
                            // We now check if the `item.asset` object exists in our JSON
                            // and then display its asset_tag.
                            const assetTagDisplay = item.asset 
                                ? `<br><small class="text-muted">Asset Tag: ${item.asset.asset_tag}</small>` 
                                : ''; // If for some reason there's no asset, show nothing.
                            
                            rowHtml = `
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fa fa-box fa-fw me-2 text-muted"></i>
                                            <div>
                                                <strong>${item.item_name}</strong>
                                                ${assetTagDisplay}
                                            </div>
                                        </div>
                                        <input type="hidden" name="items[${index}][request_item_id]" value="${item.id}">
                                    </td>
                                    <td>
                                        <select name="items[${index}][condition]" class="form-select form-select-sm" required>
                                            <option value="Good">Good</option>
                                            <option value="Damaged">Damaged</option>
                                            <option value="Lost">Lost</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="items[${index}][remarks]" class="form-control form-control-sm" placeholder="e.g., screen cracked">
                                    </td>
                                </tr>
                            `;
                            // ✅ --- MODIFICATION END --- ✅

                        } else {
                            // --- RENDER ROW FOR A SERVICE (read-only - NO CHANGE HERE) ---
                            rowHtml = `
                                <tr class="table-light">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fa fa-cogs fa-fw me-2 text-muted"></i>
                                            <strong>${item.item_name}</strong>
                                        </div>
                                        <input type="hidden" name="items[${index}][request_item_id]" value="${item.id}">
                                        <input type="hidden" name="items[${index}][condition]" value="Good">
                                        <input type="hidden" name="items[${index}][remarks]" value="N/A">
                                    </td>
                                    <td colspan="2" class="text-muted fst-italic">
                                        N/A (This is a service and does not have a physical condition)
                                    </td>
                                </tr>
                            `;
                        }
                        itemsTableBody.append(rowHtml);
                    });
                    itemsContainer.show();
                    saveButton.prop('disabled', false);
                } else {
                    placeholder.html('<div class="text-center text-danger py-5"><i class="fa fa-exclamation-triangle fa-2x mb-2"></i><p>No items marked as "Provided" were found for this request.</p></div>').show();
                }
            },
            error: function() {
                loader.hide();
                placeholder.html('<div class="text-center text-danger py-5"><i class="fa fa-times-circle fa-2x mb-2"></i><p>Failed to load items. Please try again.</p></div>').show();
            }
        });
    }

    requestSelect.on('change', function() {
        fetchItemsForRequest($(this).val());
    });
    
    if (requestSelect.val()) {
        fetchItemsForRequest(requestSelect.val());
    }
});
</script>
@endpush