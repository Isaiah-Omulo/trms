<?php

namespace App\Http\Controllers;

use App\Models\RequestItem;
use App\Models\Request as RequestModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RequestStatusLog;
use App\Mail\RequestStatusUpdated;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB; 
use App\Models\ServiceCatalog;      
use App\Models\Asset;       

class RequestItemController extends Controller
{
    /**
     * Display a listing of the request items.
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('request_items.view')) {
            abort(403, 'Unauthorized');
        }

        $items = RequestItem::all();
        return view('request_items.index', compact('items'));
    }

    /**
     * Show the form for creating a new request item.
     */
    public function create()
    {
        if (!Auth::user()->hasPermission('request_items.create')) {
            abort(403, 'Unauthorized');
        }

        return view('request_items.create');
    }

    /**
     * Store a newly created request item.
     */
    public function store(Request $request, $requestId)
    {
        if (!Auth::user()->hasPermission('request_items.create')) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'item_name' => 'required|string|max:255',
            'quantity' => 'nullable|integer|min:1',
            'remarks' => 'nullable|string|max:255',
            'status' => 'required|in:Pending,Provided,Not Available,Rejected',
        ]);

        $requestModel = RequestModel::findOrFail($requestId);

        RequestItem::create([
            'request_id' => $requestModel->id,
            'item_name' => $request->item_name,
            'quantity' => $request->quantity,
            'remarks' => $request->remarks,
            'status' => $request->status,
        ]);

        return redirect()->route('request-items.index', $requestModel->id)
                         ->with('success', 'Request item added successfully.');
    }

    /**
     * Display a specific request item.
     */
    public function show($requestId, $id)
    {
        if (!Auth::user()->hasPermission('request_items.view')) {
            abort(403, 'Unauthorized');
        }

        $item = RequestItem::where('request_id', $requestId)->findOrFail($id);
        $request = RequestModel::findOrFail($requestId);

        return view('request_items.view', compact('item', 'request'));
    }

    /**
     * Show the form for editing a specific request item.
     */
    public function edit($requestId, $id)
    {
        if (!Auth::user()->hasPermission('request_items.edit')) {
            abort(403, 'Unauthorized');
        }

        $item = RequestItem::where('request_id', $requestId)->findOrFail($id);
        $request = RequestModel::findOrFail($requestId);

        return view('request_items.edit', compact('item', 'request'));
    }

    /**
     * Update a specific request item.
     */
    public function update(Request $request, $requestId, $id)
    {
        if (!Auth::user()->hasPermission('request_items.edit')) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'quantity' => 'nullable|integer|min:1',
            'remarks' => 'nullable|string|max:255',
            'status' => 'required|in:Pending,Provided,Not Available,Rejected',
        ]);

        $item = RequestItem::where('request_id', $requestId)->findOrFail($id);
        $item->update($validated);

        return redirect()->route('request-items.index', $requestId)
                         ->with('success', 'Request item updated successfully.');
    }

    /**
     * Delete a specific request item.
     */
    public function destroy($requestId, $id)
    {
        if (!Auth::user()->hasPermission('request_items.delete')) {
            abort(403, 'Unauthorized');
        }

        $item = RequestItem::where('request_id', $requestId)->findOrFail($id);
        $item->delete();

        return redirect()->route('request-items.index', $requestId)
                         ->with('success', 'Request item deleted successfully.');
    }

    /**
     * Approve a specific request item.
     */
      public function approve(Request $request, $requestId, $id)
    {
        if (!Auth::user()->hasPermission('request_items.approve')) {
            abort(403, 'Unauthorized');
        }

        $item = RequestItem::findOrFail($id);
        $catalogItem = ServiceCatalog::where('name', $item->item_name)->firstOrFail();

        DB::beginTransaction();
        try {
            if ($catalogItem->type === 'Asset') {
                
                $validated = $request->validate([
                    'asset_id' => 'required|exists:assets,id',
                ]);

                
                $asset = Asset::where('id', $validated['asset_id'])
                              ->lockForUpdate()
                              ->firstOrFail();

                
                if ($asset->status !== 'Available') {
                    throw new \Exception("Asset '{$asset->asset_tag}' is no longer available. Another admin may have assigned it.");
                }

                // 3. Mark this specific asset as 'In Use'.
                $asset->update(['status' => 'In Use']);
                
                // 4. Link this specific asset to the request item and mark as 'Provided'.
                $item->update([
                    'status' => 'Provided',
                    'asset_id' => $asset->id // The crucial link
                ]);

            } else {
                // --- LOGIC FOR AN INTANGIBLE SERVICE ---
                // Unchanged. Just update the status.
                $item->update(['status' => 'Completed']);
            }

            RequestStatusLog::create([
                'request_id' => $requestId,
                'changed_by' => Auth::id(),
                'old_status' => 'Pending',
                'new_status' => $catalogItem->type === 'Asset' ? 'Provided' : 'Completed',
                'remarks' => "Item '{$item->item_name}' was processed.",
            ]);

            DB::commit();
            
            $requestModel = RequestModel::with('user', 'items')->findOrFail($requestId);
            // AFTER
            $this->updateParentRequestStatusIfNeeded($requestModel->id); // This helper is still needed

            return redirect()->route('requests.show', $requestId)
                             ->with('success', "Item '{$item->item_name}' has been processed successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('requests.show', $requestId)
                             ->withErrors("Could not provide item '{$item->item_name}'. Reason: " . $e->getMessage());
        }
    }
    /**
     * Reject a specific request item.
     */
    // In app/Http/Controllers/RequestItemController.php

    public function reject(Request $request, $requestId, $id)
    {
        if (!Auth::user()->hasPermission('request_items.reject')) {
            abort(403, 'Unauthorized');
        }

        // ✅ 1. Validate that the remarks field was submitted and is a string.
        $validated = $request->validate([
            'remarks' => 'required|string|max:500',
        ]);

        $item = RequestItem::findOrFail($id);
        $requestModel = RequestModel::findOrFail($requestId); // We need the ID for the helper call

        // ✅ 2. Update the item's status AND save the rejection reason.
        $item->update([
            'status' => 'Rejected',
            'remarks' => $validated['remarks']
        ]);

        RequestStatusLog::create([
            'request_id' => $requestId,
            'changed_by' => Auth::id(),
            'old_status' => 'Pending',
            'new_status' => 'Rejected',
            // ✅ 3. Add the reason to the history log as well for clarity.
            'remarks' => "Item '{$item->item_name}' was rejected. Reason: " . $validated['remarks'],
        ]);

        // This helper call is still correct from our previous fix.
        $this->updateParentRequestStatusIfNeeded($requestModel->id);

        return redirect()->route('requests.show', $requestId)
                         ->with('success', 'Request item rejected successfully.');
    }

    /**
     * Helper to update parent request status based on item statuses.
     */
    

       private function updateParentRequestStatusIfNeeded($requestId)
    {
        // ✅ STEP 1: Fetch a fresh instance of the request and its items from the database.
        // This is the most important change.
        $requestModel = RequestModel::with('user', 'items')->findOrFail($requestId);

        // Check if there are any items still waiting for a decision.
        $pendingItemsCount = $requestModel->items()->where('status', 'Pending')->count();

        // If there are still pending items, it's too early to set a final status. Exit.
        if ($pendingItemsCount > 0) {
            return;
        }

        // ✅ STEP 2: The logic from here is now guaranteed to work with up-to-date data.
        $totalItems = $requestModel->items->count();
        
        // Count how many items were successfully provided (for Assets) or completed (for Services).
        $approvedItemsCount = $requestModel->items
                                         ->whereIn('status', ['Provided', 'Completed'])
                                         ->count();

        $newStatus = '';
        
        if ($approvedItemsCount === $totalItems) {
            // All items were approved.
            $newStatus = 'Approved';
        } elseif ($approvedItemsCount > 0) {
            // Some, but not all, items were approved.
            $newStatus = 'Partial Approval';
        } else {
            // No items were approved, meaning all were rejected.
            $newStatus = 'Rejected';
        }

        // Only proceed if a new final status has been determined.
        if ($newStatus) {
            // Update the parent request's status.
            $requestModel->update([
                'status' => $newStatus,
                'return_status' => ($approvedItemsCount > 0) ? 'no' : 'not_applicable',
            ]);
    
            // ✅ STEP 3: Now that the status is correctly updated, the email will be sent.
            Mail::to($requestModel->user->email)->send(new RequestStatusUpdated($requestModel));
        }
    }



public function getAvailableAssets(ServiceCatalog $serviceCatalog)
    {
        $assets = Asset::where('service_catalog_id', $serviceCatalog->id)
                       ->where('status', 'Available')
                       ->orderBy('asset_tag')
                       ->get();

        return response()->json($assets);
    }

    
}
