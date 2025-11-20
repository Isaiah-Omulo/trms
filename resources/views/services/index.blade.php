@extends('layouts.default')
@section('title', 'Service Catalog')

@section('content')
<div class="container-fluid mt-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0"><i class="fa fa-book-open me-2 text-primary"></i> Service Catalog Management</h3>
        <a href="{{ route('services.create') }}" class="btn btn-primary shadow-sm">
            <i class="fa fa-plus-circle me-1"></i> Add New Item
        </a>
    </div>

    <!-- Panel -->
    <div class="panel panel-inverse shadow-sm rounded-3">
        <div class="panel-heading d-flex justify-content-between align-items-center">
            <h4 class="panel-title"><i class="fa fa-list me-2"></i> All Catalog Items</h4>
            <!-- Search Bar -->
            <form method="GET" action="{{ route('services.index') }}" class="w-25">
                <div class="input-group">
                    <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Search by name or type...">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i></button>
                </div>
            </form>
        </div>
        <div class="panel-body p-0">
            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Item Name</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Use the new variable name from the controller --}}
                        @forelse($catalogItems as $item)
                            <tr>
                                <td class="ps-4 fw-bold">{{ $item->name }}</td>
                                <td>
                                    {{-- This is the new, crucial column --}}
                                    @if($item->type == 'Asset')
                                        <span class="badge bg-success fs-6"><i class="fa fa-box me-1"></i> {{ $item->type }}</span>
                                    @else
                                        <span class="badge bg-info fs-6"><i class="fa fa-concierge-bell me-1"></i> {{ $item->type }}</span>
                                    @endif
                                </td>
                                <td>{{ Str::limit($item->description, 70) ?: '—' }}</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        {{-- The route names remain 'services.*' as defined in web.php --}}
                                        <a href="{{ route('services.show', $item->id) }}" class="btn btn-sm btn-outline-primary" title="View"><i class="fa fa-eye"></i></a>
                                        <a href="{{ route('services.edit', $item->id) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="fa fa-edit"></i></a>
                                        <form action="{{ route('services.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this catalog item?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">
                                    <i class="fa fa-folder-open fa-3x mb-2"></i>
                                    <p class="mb-0 fs-5">No items found in the catalog.</p>
                                    <small>Click "Add New Item" to get started.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($catalogItems->hasPages())
        <div class="panel-footer bg-light">
            {{-- Render pagination links, passing along the search query --}}
            {{ $catalogItems->appends(['search' => $search ?? ''])->links() }}
        </div>
        @endif
    </div>
</div>
@endsection