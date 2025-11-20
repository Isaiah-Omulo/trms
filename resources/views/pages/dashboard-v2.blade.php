@extends('layouts.default')
@section('title', 'Dashboard')

@push('styles')
<style>
    .widget-card-interactive {
        cursor: pointer;
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .widget-card-interactive:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.1) !important;
    }
    .card-expander-icon {
        transition: transform 0.3s ease;
    }
    .card-expander-icon.expanded {
        transform: rotate(180deg);
    }
</style>
@endpush

@section('content')
<!-- BEGIN page-header -->
<h1 class="page-header">
    Request Management Dashboard <small>System metrics and performance overview</small>
</h1>
<!-- END page-header -->

<!-- =============================================================================================== -->
<!-- SECTION 1: AT-A-GLANCE KPIs -->
<!-- =============================================================================================== -->
<div class="row">
    <!-- Pending Requests -->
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
    <!-- Overdue Items -->
    <div class="col-xl-3 col-md-6">
        <div class="widget widget-stats bg-danger widget-card-interactive shadow-sm rounded-3 mb-4" data-bs-toggle="collapse" href="#overdueItemsTable">
            <div class="stats-icon"><i class="fa fa-calendar-times"></i></div>
            <div class="stats-content">
                <div class="stats-title">OVERDUE ITEMS</div>
                <div class="stats-number">{{ $overdueItemsCount }}</div>
                <div class="stats-desc">Click to view details</div>
            </div>
        </div>
    </div>
    <!-- ✅ NEW: Upcoming Returns -->
    <div class="col-xl-3 col-md-6">
        <div class="widget widget-stats bg-warning shadow-sm rounded-3 mb-4">
            <div class="stats-icon"><i class="fa fa-undo-alt"></i></div>
            <div class="stats-content">
                <div class="stats-title">UPCOMING RETURNS (7 DAYS)</div>
                <div class="stats-number">{{ $upcomingReturnsCount }}</div>
                <div class="stats-desc">Items due for return soon</div>
            </div>
        </div>
    </div>
    <!-- ✅ NEW: Damaged / Lost Assets -->
    <div class="col-xl-3 col-md-6">
        <div class="widget widget-stats bg-dark widget-card-interactive shadow-sm rounded-3 mb-4" data-bs-toggle="collapse" href="#assetsActionTable">
            <div class="stats-icon"><i class="fa fa-heart-broken"></i></div>
            <div class="stats-content">
                <div class="stats-title">DAMAGED / LOST ASSETS</div>
                <div class="stats-number">{{ $damagedOrLostAssetsCount }}</div>
                <div class="stats-desc">Click to see assets needing action</div>
            </div>
        </div>
    </div>
</div>

<!-- =============================================================================================== -->
<!-- SECTION 2: OPERATIONAL VIEW (COLLAPSIBLE TABLES) -->
<!-- =============================================================================================== -->
<div class="row">
    <div class="col-12">
        <!-- Pending Requests Table -->
        <div class="collapse" id="pendingRequestsTable">
            @include('pages.includes._collapsible_pending_requests')
        </div>

        <!-- Overdue Items Table -->
        <div class="collapse" id="overdueItemsTable">
            @include('pages.includes._collapsible_overdue_items')
        </div>

        <!-- ✅ NEW: Assets Requiring Action Table -->
        <div class="collapse" id="assetsActionTable">
            @include('pages.includes._collapsible_assets_action')
        </div>
    </div>
</div>


<!-- =============================================================================================== -->
<!-- SECTION 3: STRATEGIC ANALYTICS -->
<!-- =============================================================================================== -->
<div class="row mt-4">
    <!-- Request Volume Chart -->
    <!-- In resources/views/pages/dashboard-v2.blade.php -->

<!-- Request Volume Chart -->
    <div class="col-xl-8">
        <div class="panel panel-inverse shadow-sm rounded-3">
            <div class="panel-heading">
                <h4 class="panel-title"><i class="fa fa-chart-line me-2"></i>Request Volume</h4>

                <!-- ✅ NEW: Button Group for Toggling Time Period -->
                <div class="btn-group btn-group-sm ms-auto">
                    <button type="button" class="btn btn-success request-volume-toggle active" data-period="daily">Daily</button>
                    <button type="button" class="btn btn-success request-volume-toggle" data-period="weekly">Weekly</button>
                    <button type="button" class="btn btn-success request-volume-toggle" data-period="monthly">Monthly</button>
                </div>
            </div>
            <div class="panel-body">
                <canvas id="requestVolumeChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Asset Condition Chart -->
    <div class="col-xl-4">
        <div class="panel panel-inverse shadow-sm rounded-3">
            <div class="panel-heading">
                <h4 class="panel-title"><i class="fa fa-pie-chart me-2"></i>Asset Condition Breakdown</h4>
            </div>
            <div class="panel-body">
                <canvas id="assetConditionChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- Most Requested Services -->
    <div class="col-xl-6">
        <div class="panel panel-inverse shadow-sm rounded-3">
            <div class="panel-heading">
                <h4 class="panel-title"><i class="fa fa-star me-2"></i>Top 5 Most Requested Items</h4>
            </div>
            <div class="panel-body">
                 <canvas id="mostRequestedChart"></canvas>
            </div>
        </div>
    </div>
    <!-- Most Frequently Damaged -->
    <div class="col-xl-6">
        <div class="panel panel-inverse shadow-sm rounded-3">
            <div class="panel-heading">
                <h4 class="panel-title"><i class="fa fa-exclamation-triangle me-2"></i>Most Frequently Damaged/Lost Items</h4>
            </div>
            <div class="panel-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Item Name</th><th class="text-center">Incidents</th></tr></thead>
                    <tbody>
                        @forelse($mostFrequentlyDamaged as $item)
                        <tr>
                            <td class="fw-bold">{{ $item->item_name }}</td>
                            <td class="text-center text-danger fw-bold">{{ $item->count }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="text-center text-muted p-4">No damaged or lost items have been recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- ✅ Include Chart.js library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // --- Helper function for card expand/collapse icons ---
    const initCollapsibleWidgets = () => {
        document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(card => {
            const icon = card.querySelector('.stats-title') ? document.createElement('i') : null;
            if (icon) {
                icon.className = 'fa fa-chevron-down card-expander-icon ms-auto';
                const statsTitle = card.querySelector('.stats-title');
                statsTitle.classList.add('d-flex', 'align-items-center');
                statsTitle.appendChild(icon);
            }
            
            const targetCollapse = document.querySelector(card.getAttribute('href') || card.dataset.bsTarget);
            if (targetCollapse) {
                targetCollapse.addEventListener('show.bs.collapse', () => icon?.classList.add('expanded'));
                targetCollapse.addEventListener('hide.bs.collapse', () => icon?.classList.remove('expanded'));
            }
        });
    };
    
    // --- Chart 1: Request Volume (via AJAX) ---
    // ✅ START: ENHANCED REQUEST VOLUME CHART LOGIC
    // =================================================================
    let requestVolumeChartInstance = null; // Store the chart instance globally

    // --- This function UPDATES the chart with new data ---
    const updateRequestVolumeChart = (period) => {
        const urlTemplate = "{{ route('dashboard.requestVolumeData', ['period' => '__PERIOD__']) }}";
        
        // 2. Replace the placeholder with the actual period ('daily', 'weekly', etc.)
        const finalUrl = urlTemplate.replace('__PERIOD__', period);
        
        fetch(finalUrl)
            .then(response => response.json())
            .then(data => {
                if (requestVolumeChartInstance) {
                    // If chart exists, just update its data and redraw
                    requestVolumeChartInstance.data.labels = data.labels;
                    requestVolumeChartInstance.data.datasets[0].data = data.data;
                    requestVolumeChartInstance.data.datasets[0].label = `Requests per ${period.slice(0, -2)}`; // e.g., 'Requests per Day'
                    requestVolumeChartInstance.update();
                } else {
                    // If chart doesn't exist, create it for the first time
                    const ctx = document.getElementById('requestVolumeChart')?.getContext('2d');
                    if (!ctx) return;

                    requestVolumeChartInstance = new Chart(ctx, {
                        type: 'line', // Changed to 'line' chart
                        data: {
                            labels: data.labels,
                            datasets: [{
                                label: `Requests per ${period.slice(0, -2)}`,
                                data: data.data,
                                backgroundColor: 'rgba(52, 143, 226, 0.1)',
                                borderColor: 'rgba(52, 143, 226, 1)',
                                borderWidth: 2,
                                tension: 0.3, // Makes the line smooth
                                fill: true
                            }]
                        },
                        options: { 
                            scales: { y: { beginAtZero: true } }, 
                            responsive: true,
                            maintainAspectRatio: false
                        }
                    });
                }
            });
    };

    // --- This function INITIALIZES the chart and sets up listeners ---
    const initRequestVolumeChart = () => {
        // Initial chart load
        updateRequestVolumeChart('daily');

        // Add click listeners to the toggle buttons
        document.querySelectorAll('.request-volume-toggle').forEach(button => {
            button.addEventListener('click', function() {
                // Get the period from the clicked button
                const period = this.dataset.period;
                
                // Update the chart
                updateRequestVolumeChart(period);

                // Update the 'active' class on buttons for visual feedback
                document.querySelectorAll('.request-volume-toggle').forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
            });
        });
    };

    // --- Chart 2: Asset Condition Breakdown ---
    const initAssetConditionChart = () => {
        const ctx = document.getElementById('assetConditionChart')?.getContext('2d');
        if (!ctx) return;

        const data = @json($assetConditionBreakdown);
        const colorMap = {
            'Available': '#28a745',
            'In Use': '#007bff',
            'Damaged': '#ffc107',
            'Lost': '#dc3545',
            'Under Maintenance': '#6c757d'
        };

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(data),
                datasets: [{
                    data: Object.values(data),
                    backgroundColor: Object.keys(data).map(status => colorMap[status] || '#cccccc'),
                }]
            },
            options: { responsive: true, cutout: '60%' }
        });
    };

    // --- Chart 3: Most Requested Items ---
    const initMostRequestedChart = () => {
        const ctx = document.getElementById('mostRequestedChart')?.getContext('2d');
        if (!ctx) return;

        const data = @json($mostRequestedServices);
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: Object.keys(data),
                datasets: [{
                    label: 'Number of Requests',
                    data: Object.values(data),
                    backgroundColor: 'rgba(40, 167, 69, 0.7)',
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 1
                }]
            },
            options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } } }
        });
    };

    // --- INITIALIZE ALL COMPONENTS ---
    initCollapsibleWidgets();
    initRequestVolumeChart();
    initAssetConditionChart();
    initMostRequestedChart();
});
</script>
@endpush