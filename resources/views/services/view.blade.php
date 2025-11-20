@extends('layouts.default')
@section('title', 'Catalog Item Details')

@section('content')
<div class="container-fluid mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0"><i class="fa fa-book-open me-2 text-primary"></i> Catalog Details</h3>
        <a href="{{ route('services.index') }}" class="btn btn-secondary shadow-sm">
            <i class="fa fa-arrow-left me-1"></i> Back to Catalog
        </a>
    </div>

    <!-- Panel 1: Catalog Item Information -->
    <div class="panel panel-inverse shadow-sm rounded-3">
        <div class="panel-heading d-flex justify-content-between align-items-center">
            <h4 class="panel-title"><i class="fa fa-info-circle me-2"></i> {{ $catalogItem->name }}</h4>
            {{-- Display the Type badge prominently --}}
            @if($catalogItem->type == 'Asset')
                <span class="badge bg-success fs-6"><i class="fa fa-box me-1"></i> {{ $catalogItem->type }}</span>
            @else
                <span class="badge bg-info fs-6"><i class="fa fa-concierge-bell me-1"></i> {{ $catalogItem->type }}</span>
            @endif
        </div>

        <div class="panel-body">
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="fw-semibold text-muted">Description</label>
                        <p class="fs-6 mb-0">{{ $catalogItem->description ?? '—' }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                     <div class="mb-3">
                        <label class="fw-semibold text-muted">Created At</label>
                        <p class="fs-6 mb-0">{{ $catalogItem->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                     <div class="mb-3">
                        <label class="fw-semibold text-muted">Last Updated</label>
                        <p class="fs-6 mb-0">{{ $catalogItem->updated_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
            </div>

            <hr class="my-3">
            <div class="text-end">
                <a href="{{ route('services.edit', $catalogItem->id) }}" class="btn btn-warning me-2 shadow-sm">
                    <i class="fa fa-edit me-1"></i> Edit Catalog Item
                </a>
            </div>
        </div>
    </div>

    {{-- ================================================================= --}}
    {{-- ✅ START: CONDITIONAL ASSET MANAGEMENT PANEL                      --}}
    {{-- ================================================================= --}}
    @if($catalogItem->type === 'Asset')
    <div class="panel panel-inverse shadow-sm rounded-3 mt-4">
        <div class="panel-heading d-flex justify-content-between align-items-center">
            <h4 class="panel-title"><i class="fa fa-boxes me-2"></i> Individual Asset Inventory</h4>
            {{-- We will create this route next --}}
            <a href="#" class="btn btn-primary btn-sm shadow-sm">
                <i class="fa fa-plus-circle me-1"></i> Add New Asset
            </a>
        </div>
        <div class="panel-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Asset Tag</th>
                            <th>Status</th>
                            <th>Notes</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($catalogItem->assets as $asset)
                            <tr>
                                <td class="ps-4 fw-bold">{{ $asset->asset_tag }}</td>
                                <td>
                                    <span class="badge fs-6 bg-opacity-20 text-{{ 
                                        $asset->status === 'Available' ? 'success' :
                                        ($asset->status === 'In Use' ? 'primary' :
                                        ($asset->status === 'Under Maintenance' ? 'info' : 'danger'))
                                    }} border border-{{
                                        $asset->status === 'Available' ? 'success' :
                                        ($asset->status === 'In Use' ? 'primary' :
                                        ($asset->status === 'Under Maintenance' ? 'info' : 'danger'))
                                    }}">
                                        {{ $asset->status }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($asset->notes, 60) ?: '—' }}</td>
                                <td class="text-center">
                                    {{-- We will create these routes next --}}
                                    <a href="#" class="btn btn-sm btn-outline-warning" title="Edit Asset"><i class="fa fa-edit"></i></a>
                                    <a href="#" class="btn btn-sm btn-outline-danger" title="Delete Asset"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">
                                    <i class="fa fa-folder-open fa-3x mb-2"></i>
                                    <p class="mb-0 fs-5">No individual assets have been added for this item type.</p>
                                    <small>Click "Add New Asset" to start tracking your inventory.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
    {{-- ================================================================= --}}
    {{-- ✅ END: CONDITIONAL ASSET MANAGEMENT PANEL                        --}}
    {{-- ================================================================= --}}

</div>
@endsection