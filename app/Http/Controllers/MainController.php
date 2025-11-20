<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection; 
use App\Models\Request as RequestModel;
use App\Models\Service;
use App\Models\ReturnModel;
use App\Models\ReturnItem;
use App\Models\RequestItem;
use App\Models\Asset;
use App\Models\ServiceCatalog;

class MainController extends Controller
{
    //





   


   
        public function dashboardV2()
    {
        // =================================================================
        // SECTION 1: KPI TILES & OPERATIONAL LISTS
        // =================================================================

        // --- Core Operational Metrics ---
        $pendingRequestsCount = RequestModel::where('status', 'Pending')->count();
        $borrowedItemsCount = RequestItem::where('status', 'Provided')->count();
        $availableAssetsCount = Asset::where('status', 'Available')->count();

        // --- Overdue Items Calculation ---
        $overdueItems = RequestItem::where('status', 'Provided')
            ->whereHas('request', function ($query) {
                $query->where('return_status', '!=', 'yes')
                      ->where(function ($subQuery) {
                          $subQuery->whereNotNull('expected_return_date')
                                   ->where('expected_return_date', '<', now()->toDateString());
                      })->orWhere(function($fallbackQuery) {
                           $fallbackQuery->whereNull('expected_return_date')
                                         ->where('event_date', '<', now()->toDateString());
                       });
            })
            ->with('request.user')->get();
        $overdueItemsCount = $overdueItems->count();

        // ✅ --- NEW: Upcoming Returns (Next 7 Days) ---
        $upcomingReturnsCount = RequestItem::where('status', 'Provided')
            ->whereHas('request', function ($query) {
                $query->whereBetween('expected_return_date', [now(), now()->addDays(7)]);
            })
            ->count();

        // ✅ --- NEW: Damaged / Lost Assets ---
        $damagedOrLostAssetsCount = Asset::whereIn('status', ['Damaged', 'Lost'])->count();

        // --- Actionable Lists Data ---
        $latestPendingRequests = RequestModel::where('status', 'Pending')->with('user')->latest()->take(5)->get();
        
        // ✅ --- NEW: Assets Requiring Action ---
        $assetsRequiringAction = Asset::whereIn('status', ['Damaged', 'Lost', 'Under Maintenance'])
            ->with('serviceCatalog')
            ->latest('updated_at')
            ->take(5)
            ->get();


        // =================================================================
        // SECTION 2: STRATEGIC CHARTS & ANALYTICS
        // =================================================================

        // ✅ --- NEW: Asset Condition Breakdown (for Donut Chart) ---
        $assetConditionBreakdown = Asset::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        // ✅ --- NEW: Top 5 Most Requested Items (for Bar Chart) ---
        $mostRequestedServices = RequestItem::select('item_name', DB::raw('count(*) as count'))
            ->groupBy('item_name')
            ->orderBy('count', 'desc')
            ->take(5)
            ->pluck('count', 'item_name');

        // ✅ --- NEW: Most Frequently Damaged Items (for Table) ---
        $mostFrequentlyDamaged = ReturnItem::whereIn('condition', ['Damaged', 'Lost'])
            ->join('request_items', 'return_items.request_item_id', '=', 'request_items.id')
            ->select('request_items.item_name', DB::raw('count(*) as count'))
            ->groupBy('request_items.item_name')
            ->orderBy('count', 'desc')
            ->take(5)
            ->get();
            

        // Pass all data to the view
        return view('pages/dashboard-v2', compact(
            // Section 1 Data
            'pendingRequestsCount',
            'overdueItemsCount',
            'upcomingReturnsCount',
            'damagedOrLostAssetsCount',
            'borrowedItemsCount',
            'availableAssetsCount',
            'latestPendingRequests',
            'overdueItems',
            'assetsRequiringAction',
            
            // Section 2 Data
            'assetConditionBreakdown',
            'mostRequestedServices',
            'mostFrequentlyDamaged'
        ));
    }

    /**
     * Provides data for the dynamic request volume chart.
     */
    public function getRequestVolumeData($period)
    {
        $labels = [];
        $data = [];

        switch ($period) {
            case 'weekly':
                $startDate = now()->startOfWeek()->subWeeks(11); // Start from the beginning of a week, 12 weeks ago
                $endDate = now()->endOfWeek();
                
                // Group by the year and week number
                $counts = RequestModel::whereBetween('created_at', [$startDate, $endDate])
                    ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%u') as week_key"), DB::raw('count(*) as count'))
                    ->groupBy('week_key')
                    ->pluck('count', 'week_key');

                // Generate labels and data for the last 12 weeks to ensure no gaps
                for ($i = 0; $i < 12; $i++) {
                    $date = $startDate->copy()->addWeeks($i);
                    $weekKey = $date->format('Y-W'); // Format as Year-WeekNumber
                    
                    // Adjust for ISO week format from DB ('%Y-%u')
                    $dbWeekKey = $date->format('Y-') . ltrim($date->format('W'), '0');

                    $labels[] = 'Week of ' . $date->format('M d');
                    $data[] = $counts->get($dbWeekKey, 0);
                }
                break;

            case 'monthly':
                $startDate = now()->startOfMonth()->subMonths(11); // 12 months ago
                $endDate = now()->endOfMonth();

                // Group by the year and month
                $counts = RequestModel::whereBetween('created_at', [$startDate, $endDate])
                    ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month_key"), DB::raw('count(*) as count'))
                    ->groupBy('month_key')
                    ->pluck('count', 'month_key');
                
                // Generate labels and data for the last 12 months
                for ($i = 0; $i < 12; $i++) {
                    $date = $startDate->copy()->addMonths($i);
                    $monthKey = $date->format('Y-m');
                    $labels[] = $date->format('M Y');
                    $data[] = $counts->get($monthKey, 0);
                }
                break;
                
            case 'daily':
            default:
                $startDate = now()->subDays(29); // 30 days ago
                $endDate = now();

                $counts = RequestModel::whereBetween('created_at', [$startDate, $endDate])
                    ->select(DB::raw('DATE(created_at) as date_key'), DB::raw('count(*) as count'))
                    ->groupBy('date_key')
                    ->pluck('count', 'date_key');

                // Generate labels and data for the last 30 days
                for ($i = 0; $i < 30; $i++) {
                    $date = $startDate->copy()->addDays($i);
                    $dateKey = $date->format('Y-m-d');
                    $labels[] = $date->format('M d');
                    $data[] = $counts->get($dateKey, 0);
                }
                break;
        }

        return response()->json(['labels' => $labels, 'data' => $data]);
    }

    public function loginV2() {
        return view('pages/login-v2');
    }

}
