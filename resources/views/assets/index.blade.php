@extends('layouts.default')
@section('title', 'Asset Inventory')

@section('content')
<div class="container-fluid mt-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0"><i class="fa fa-boxes me-2 text-primary"></i> Asset Inventory Management</h3>
        <a href="{{ route('inventory.create') }}" class="btn btn-primary shadow-sm">
            <i class="fa fa-plus-circle me-1"></i> Add New Asset
        </a>
    </div>

    <!-- Panel -->
    <div class="panel panel-inverse shadow-sm rounded-3">
        <div class="panel-heading d-flex justify-content-between align-items-center">
            <h4 class="panel-title"><i class="fa fa-list me-2"></i> All Physical Assets</h4>
        </div>
        <div class="panel-body p-0">
            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Asset Tag</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Notes</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assets as $asset)
                            <tr>
                                <td class="ps-4 fw-bold">{{ $asset->asset_tag }}</td>
                                <td>{{ $asset->serviceCatalog->name ?? 'N/A' }}</td>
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
                                <td>{{ Str::limit($asset->notes, 50) ?: '—' }}</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="{{ route('inventory.edit', $asset->id) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="fa fa-edit"></i></a>
                                        <form action="{{ route('inventory.destroy', $asset->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this asset?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="fa fa-folder-open fa-3x mb-2"></i>
                                    <p class="mb-0 fs-5">No assets found in your inventory.</p>
                                    <small>Click "Add New Asset" to start tracking your items.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($assets->hasPages())
        <div class="panel-footer bg-light">
            {{ $assets->links() }}
        </div>
        @endif
    </div>
</div>
@endsection