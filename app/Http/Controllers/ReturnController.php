<?php

namespace App\Http\Controllers;

use App\Models\ReturnModel;
use App\Models\ReturnItem;
use App\Models\RequestItem;
use App\Models\User;
use App\Models\Request as RequestModel;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Service;
use App\Models\ServiceCatalog; 
use App\Models\Asset;         
class ReturnController extends Controller
{
    /**
     * Display a listing of all returns.
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('returns.view')) {
            abort(403, 'Unauthorized');
        }

        $returns = ReturnModel::with(['request', 'returnedBy', 'verifiedBy'])
            ->latest()
            ->paginate(10);

        return view('returns.index', compact('returns'));
    }

    /**
     * Show the form for creating a new return.
     */
         public function create(HttpRequest $request)
        {
            if (!Auth::user()->hasPermission('returns.create')) {
                abort(403, 'Unauthorized');
            }

            $selectedRequestId = $request->query('request_id') ?? $request->route('request_id') ?? null;
            $users = User::orderBy('name')->get();

            // =========================================================================
            //  ✅ THE FIX: This query is now much smarter.
            // =========================================================================
            // We now only fetch requests that HAVE at least one related item
            // with the status of 'Provided'. This is the true definition of a
            // request that is eligible for a return.
            $candidateRequests = RequestModel::whereHas('items', function ($query) {
                    $query->where('status', 'Provided');
                })
                ->orderByDesc('event_date')
                ->get();
            // =========================================================================

            $selectedRequest = null;
            $requestItems = collect();

            if ($selectedRequestId) {
                // We find the request and load ONLY the items that are actually returnable.
                $selectedRequest = RequestModel::with(['items' => function ($q) {
                    $q->where('status', 'Provided');
                }])->findOrFail($selectedRequestId);

                $requestItems = $selectedRequest->items;
            }

            return view('returns.create', [
                'candidateRequests' => $candidateRequests,
                'selectedRequest'   => $selectedRequest,
                'requestItems'      => $requestItems,
                'users'             => $users,
            ]);
        }


    /**
     * Store a newly created return in storage.
     */
     public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('returns.create')) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'request_id' => 'required|exists:requests,id',
            'returned_by' => 'required|exists:users,id',
            'return_date' => 'required|date',
            'remarks' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.request_item_id' => 'required|exists:request_items,id',
            'items.*.condition' => 'required|string|in:Good,Damaged,Lost',
            'items.*.remarks' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $return = ReturnModel::create([
                'request_id'   => $validated['request_id'],
                'returned_by'  => $validated['returned_by'],
                'verified_by'  => Auth::id(),
                'return_date'  => $validated['return_date'],
                'status'       => 'Verified',
                'remarks'      => $validated['remarks'] ?? null,
            ]);

            foreach ($validated['items'] as $itemData) {
                ReturnItem::create([
                    'return_id'        => $return->id,
                    'request_item_id'  => $itemData['request_item_id'],
                    'condition'        => $itemData['condition'],
                    'remarks'          => $itemData['remarks'] ?? null,
                ]);

                $originalRequestItem = RequestItem::with('serviceCatalog')->find($itemData['request_item_id']);
                if (!$originalRequestItem) continue;

                $originalRequestItem->update(['status' => 'Returned']);

                // ✅ PART 1: UPDATE ASSET STATUS IN THE ASSETS TABLE
                // This logic only runs if the item is an 'Asset'.
                if ($originalRequestItem->serviceCatalog && $originalRequestItem->serviceCatalog->type === 'Asset') {
                    $asset = Asset::find($originalRequestItem->asset_id);

                    if ($asset) {
                        $newAssetStatus = 'Available'; // Default for 'Good' condition

                        // Determine the new status based on the reported condition
                        switch ($itemData['condition']) {
                            case 'Damaged':
                                $newAssetStatus = 'Damaged';
                                break;
                            case 'Lost':
                                $newAssetStatus = 'Lost';
                                break;
                            // No need for a 'Good' case, it uses the default.
                        }
                        
                        // Perform the update on the 'assets' table
                        $asset->update(['status' => $newAssetStatus]); // <-- THE ASSET IS UPDATED HERE
                    }
                }
            }

            // ✅ PART 2: UPDATE THE PARENT REQUEST'S 'return_status'
            $relatedRequest = RequestModel::find($validated['request_id']);
            $this->updateParentRequestReturnStatus($relatedRequest); // <-- CALL THE HELPER FUNCTION HERE

            DB::commit();

            return redirect()
                ->route('returns.index')
                ->with('success', 'Return recorded and inventory updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return back()
                ->withErrors('An error occurred while saving the return: ' . $e->getMessage())
                ->withInput();
        }
    }
        /**
     * Display a specific return.
     */
    public function show($id)
    {
        if (!Auth::user()->hasPermission('returns.details')) {
            abort(403, 'Unauthorized');
        }

        $return = ReturnModel::with(['request', 'items.requestItem', 'returnedBy', 'verifiedBy'])
            ->findOrFail($id);

        return view('returns.view', compact('return'));
    }

    /**
     * Mark a return as verified (by an admin or officer).
     */
    public function verify($id)
    {
        if (!Auth::user()->hasPermission('returns.verify')) {
            abort(403, 'Unauthorized');
        }

        $return = ReturnModel::findOrFail($id);

        $return->update([
            'verified_by' => Auth::id(),
            'status' => 'Verified',
        ]);

        return redirect()->back()->with('success', 'Return verified successfully!');
    }

    /**
     * Remove a return from storage.
     */
    public function destroy($id)
    {
        if (!Auth::user()->hasPermission('returns.delete')) {
            abort(403, 'Unauthorized');
        }

        $return = ReturnModel::findOrFail($id);
        $return->delete();

        return redirect()->route('returns.index')->with('success', 'Return deleted successfully!');
    }

   
        /**
         * Fetch the items for a given request via AJAX.
         * Only returns items that have been marked as 'Provided'.
         */
          public function getItemsForRequest(RequestModel $request)
    {
        // Eager load the serviceCatalog relationship AND the specific assigned asset
        $returnableItems = $request->items()
            // ✅ THE CHANGE IS HERE: We add 'asset' to the with() clause.
            // This links the RequestItem to the actual Asset model, giving us access to the asset_tag.
            ->with(['serviceCatalog', 'asset']) 
            ->where('status', 'Provided')
            ->get();

        return response()->json($returnableItems);
    }


        private function updateParentRequestReturnStatus(RequestModel $request)
    {
        // ...
        // Checks how many items are still 'Provided' (i.e., not yet returned)
        $itemsStillOut = $request->items()
            ->whereIn('status', ['Provided'])
            ->count();

        // Logic is simple and correct
        if ($itemsStillOut === 0) {
            $newReturnStatus = 'yes'; // If nothing is left out, the return is complete.
        } else {
            $newReturnStatus = 'no'; // If items are still out, the return is not complete.
        }

        $request->update(['return_status' => $newReturnStatus]);
    }
}
