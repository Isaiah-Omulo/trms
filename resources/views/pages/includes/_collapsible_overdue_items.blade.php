<div class="panel panel-dark mb-4">
    <div class="panel-heading"><h4 class="panel-title">Assets Requiring Action (Damaged, Lost, Maintenance)</h4></div>
    <div class="panel-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Asset Tag</th><th>Item Name</th><th>Status</th><th>Last Update</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($assetsRequiringAction as $asset)
                <tr>
                    <td class="fw-bold">{{ $asset->asset_tag }}</td>
                    <td>{{ $asset->serviceCatalog->name ?? 'N/A' }}</td>
                    <td><span class="badge bg-danger">{{ $asset->status }}</span></td>
                    <td>{{ $asset->updated_at->diffForHumans() }}</td>
                    <td><a href="{{ route('inventory.edit', $asset->id) }}" class="btn btn-sm btn-primary">Manage</a></td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted p-4">No assets currently require action.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>