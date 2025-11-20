@extends('layouts.default')
@section('title', 'Request Items')

@section('content')
<div class="container-fluid mt-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0"><i class="fa fa-boxes me-2 text-primary"></i> Request Items</h3>
        
    </div>

    <!-- Panel -->
    <div class="panel panel-inverse shadow-sm rounded-3">
        <div class="panel-heading">
            <h4 class="panel-title"><i class="fa fa-table me-2"></i> All Request Items</h4>
        </div>

        <div class="panel-body">

           

            <!-- Items Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle table-striped border">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Request</th>
                            <th>Item Name</th>
                            <th>Quantity</th>
                            <th>Status</th>
                            <th>Remarks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if($item->request)
                                        <div>
                                            <strong>{{ $item->request->request_code }}</strong><br>
                                            <small class="text-muted">{{ $item->request->title }}</small>
                                        </div>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ $item->item_name }}</td>
                                <td>{{ $item->quantity ?? '—' }}</td>
                                <td>
                                    @switch($item->status)
                                        @case('Pending')
                                            <span class="badge bg-warning text-dark">{{ $item->status }}</span>
                                            @break
                                        @case('Provided')
                                            <span class="badge bg-success">{{ $item->status }}</span>
                                            @break
                                        @case('Not Available')
                                            <span class="badge bg-danger">{{ $item->status }}</span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ $item->status }}</span>
                                    @endswitch
                                </td>
                                <td>{{ $item->remarks ?? '—' }}</td>
                              
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fa fa-info-circle me-2"></i> No request items found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

           
        </div>
    </div>
</div>
@endsection
