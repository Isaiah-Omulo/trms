

<!-- Section 1: Interactive At-a-Glance Metrics -->
<div class="row">
    <!-- Pending Requests Card -->
    <div class="col-xl-3 col-md-6">
        <div class="widget widget-stats bg-primary widget-card-interactive shadow-sm rounded-3 mb-4" data-bs-toggle="collapse" href="#pendingRequestsTable">
            <div class="stats-icon"><i class="fa fa-inbox"></i></div>
            <div class="stats-content">
                <div class="stats-title">PENDING REQUESTS</div>
                <div class="stats-number">{{ $pendingRequestsCount }}</div>
                <div class="stats-desc">Click to view details</div>
            </div>
        </div>
    </div>

    <!-- Overdue Items Card -->
    <div class="col-xl-3 col-md-6">
        <div class="widget widget-stats bg-danger widget-card-interactive shadow-sm rounded-3 mb-4" data-bs-toggle="collapse" href="#overdueItemsTable">
            <div class="stats-icon"><i class="fa fa-calendar-times"></i></div>
            <div class="stats-content">
                <div class="stats-title">OVERDUE ITEMS</div>
                <div class="stats-number">{{ $overdueItemsCount }}</div>
                <div class="stats-desc">Items not yet returned</div>
            </div>
        </div>
    </div>

    <!-- Average Approval Time Card -->
    <div class="col-xl-3 col-md-6">
        <div class="widget widget-stats bg-teal shadow-sm rounded-3 mb-4">
            <div class="stats-icon"><i class="fa fa-clock"></i></div>
            <div class="stats-content">
                <div class="stats-title">AVG. APPROVAL TIME</div>
                <div class="stats-number">{{ $avgApprovalTime }} <span class="fs-5">Days</span></div>
                <div class="stats-desc">From creation to approval</div>
            </div>
        </div>
    </div>

    <!-- Services Unavailable Card -->
    <div class="col-xl-3 col-md-6">
        <div class="widget widget-stats bg-info widget-card-interactive shadow-sm rounded-3 mb-4" data-bs-toggle="collapse" href="#borrowedItemsTable">
            <div class="stats-icon"><i class="fa fa-hand-holding-hand"></i></div>
            <div class="stats-content">
                <div class="stats-title">BORROWED ITEMS</div>
                <div class="stats-number">{{ $borrowedItemsCount }}</div>
                <div class="stats-desc">Currently in the field</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="widget widget-stats bg-success shadow-sm rounded-3 mb-4">
            <div class="stats-icon"><i class="fa fa-check-circle"></i></div>
            <div class="stats-content">
                <div class="stats-title">AVAILABLE ASSETS</div>
                <div class="stats-number">{{ $availableAssetsCount }}</div>
                <div class="stats-desc">Ready for assignment</div>
            </div>
        </div>
    </div>
</div>

<!-- Collapsible Tables for Section 1 -->
<div class="row">
    <div class="col-12">
        <!-- Pending Requests Table -->
        <div class="collapse" id="pendingRequestsTable">
            <div class="panel panel-inverse">
                <div class="panel-heading"><h4 class="panel-title">Latest Pending Requests</h4></div>
                <div class="panel-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Request Code</th><th>Requested By</th><th>Title</th><th>Submitted</th><th>Action</th></tr></thead>
                        <tbody>
                            @forelse($latestPendingRequests as $request)
                            <tr>
                                <td>{{ $request->request_code }}</td>
                                <td>{{ $request->user->name ?? 'N/A' }}</td>
                                <td>{{ Str::limit($request->title, 40) }}</td>
                                <td>{{ $request->created_at->diffForHumans() }}</td>
                                <td><a href="{{ route('requests.show', $request->id) }}" class="btn btn-sm btn-primary">View</a></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted p-4">No pending requests found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="collapse" id="damagedItemsTable">
            <div class="panel panel-warning">
                <div class="panel-heading"><h4 class="panel-title">Damaged or Lost Services</h4></div>
                <div class="panel-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Service Name</th><th>Status Note</th></tr></thead>
                        <tbody>
                             @forelse($damagedLostServices as $service)
                            <tr>
                                <td class="fw-bold">{{ $service->service_name }}</td>
                                <td>Marked as unavailable (In-house, not in use)</td>
                            </tr>
                             @empty
                            <tr><td colspan="2" class="text-center text-muted p-4">No damaged or lost items found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Overdue Items Table -->
        <div class="collapse" id="overdueItemsTable">
             <div class="panel panel-danger">
                <div class="panel-heading"><h4 class="panel-title">Overdue Items Not Returned</h4></div>
                <div class="panel-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Item Name</th><th>Request Code</th><th>User</th><th class="text-danger">Event Date</th></tr></thead>
                        <tbody>
                             @forelse($overdueItems as $item)
                            <tr>
                                <td>{{ $item->item_name }}</td>
                                <td>{{ $item->request->request_code }}</td>
                                <td>{{ $item->request->user->name }}</td>
                                <td class="text-danger fw-bold">{{ $item->request->event_date->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted p-4">No overdue items found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Unavailable Services Table -->
           <!-- Unavailable Services Table -->
        <!-- Collapsible Table for Borrowed Items -->
    <div class="col-12">
        <div class="collapse" id="borrowedItemsTable">
            <div class="panel panel-info">
                <div class="panel-heading"><h4 class="panel-title">All Borrowed Items (In Use)</h4></div>
                <div class="panel-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Item Name</th>
                                    <th>Borrowed By</th>
                                    <th>Request Code</th>
                                </tr>
                            </thead>
                            <tbody>
                                 @forelse($borrowedItems as $item)
                                <tr>
                                    <td>{{ $item->item_name }}</td>
                                    <td>{{ $item->request->user->name ?? 'N/A' }}</td>
                                    <td><a href="{{ route('requests.show', $item->request_id) }}">{{ $item->request->request_code ?? 'N/A' }}</a></td>
                                </tr>
                                 @empty
                                <tr><td colspan="3" class="text-center text-muted p-4">No items are currently borrowed.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>