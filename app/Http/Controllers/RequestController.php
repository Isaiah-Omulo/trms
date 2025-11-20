<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use App\Models\RequestItem;
use App\Models\RequestStatusLog;
use App\Models\User;
use App\Models\ServiceCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\RequestSubmitted;
use App\Mail\RequestStatusUpdated;
use App\Models\Asset;
class RequestController extends Controller
{
    /**
     * Display a listing of the requests.
     */
    public function index()
    {

        if (!Auth::user()->hasPermission('requests.view')) {
            abort(403, 'Unauthorized');
        }
        // Fetch logged-in user’s requests or all if admin
        $user = Auth::user();
        $requests = RequestModel::with('user')
            ->when($user->role !== 'admin', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->paginate(10);

        return view('requests.index', compact('requests'));
    }

    /**
     * Show the form for creating a new request.
     */
            public function create()
        {
            if (!Auth::user()->hasPermission('requests.create')) {
                abort(403, 'Unauthorized');
            }

            // --- The 'applyingAsOptions' logic is unchanged and correct ---
            $baseOptions = ['Student', 'Head of Department', 'Head of School', 'Dean'];
            $otherOptions = RequestModel::where('applying_as', 'Other')
                ->whereNotNull('applying_as_other')->distinct()->pluck('applying_as_other')->toArray();
            $applyingAsOptions = array_unique(array_merge($baseOptions, $otherOptions));
            $applyingAsOptions[] = 'Other';


            // =========================================================================
            //  ✅ START: NEW, SMARTER QUERY FOR REQUESTABLE ITEMS
            // =========================================================================
            $requestableItems = ServiceCatalog::query()
                // Condition 1: Include all items that are of type 'Service'.
                ->where('type', 'Service')
                
                // Condition 2: OR, include items that are of type 'Asset' IF they have
                // at least one available individual asset in the assets table.
                ->orWhere(function ($query) {
                    $query->where('type', 'Asset')
                          ->whereHas('assets', function ($subQuery) {
                              $subQuery->where('status', 'Available');
                          });
                })
                ->orderBy('name')
                ->get();
            // =========================================================================
            //  ✅ END: NEW QUERY
            // =========================================================================
            
            // Pass the new, filtered list to the view.
            return view('requests.create', compact('requestableItems', 'applyingAsOptions'));
        }

    /**
     * Store a newly created request in storage.
     */
          // In RequestController.php

    public function store(Request $request)
    {
        // ============================================
        //  ✅ 1. AUTHORIZATION
        // ============================================
        if (!Auth::user()->hasPermission('requests.create')) {
            abort(403, 'Unauthorized');
        }

        // ============================================
        //  ✅ 2. VALIDATION
        // ============================================
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'venue' => 'required|string|max:255',
            'event_date' => 'required|date',
            'event_time' => 'required',
            // ✅ ADDED: Validation for the new field
            'expected_return_date' => 'nullable|date|after_or_equal:event_date',
            'remarks' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'applying_as' => 'required|string',
            'applying_as_other' => 'required_if:applying_as,Other|nullable|string|max:255',
            'supporting_document' => 'required_if:applying_as,Student|nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ]);

        // ============================================
        //  ✅ 3. CREATE THE MAIN REQUEST RECORD
        // ============================================
        $newRequest = RequestModel::create([
            'user_id' => Auth::id(),
            'request_code' => 'REQ-' . strtoupper(Str::random(8)),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'venue' => $validated['venue'],
            'event_date' => $validated['event_date'],
            'event_time' => $validated['event_time'],
            'expected_return_date' => $validated['expected_return_date'] ?? null, // ✅ ADDED
            'status' => 'Pending',
            'remarks' => $validated['remarks'] ?? null,
            'applying_as' => $validated['applying_as'],
            'applying_as_other' => $validated['applying_as'] === 'Other' ? $validated['applying_as_other'] : null,
            'supporting_document_path' => null,
        ]);

        // ... (The rest of the function remains exactly the same)
        
        // ============================================
        //  ✅ 4. HANDLE DOCUMENT UPLOAD (Unchanged)
        // ============================================
        if ($request->hasFile('supporting_document')) {
            $file = $request->file('supporting_document');
            $fileName = $newRequest->request_code . '.' . $file->getClientOriginalExtension();
            $directoryPath = $newRequest->getDocumentUploadPath(); // Assuming this helper exists
            $file->move(public_path($directoryPath), $fileName);
            $newRequest->update(['supporting_document_path' => $directoryPath . '/' . $fileName]);
        }

        // ============================================
        //  ✅ 5. CREATE ASSOCIATED REQUEST ITEMS (Unchanged)
        // ============================================
        foreach ($validated['items'] as $catalogId) {
            $catalogItem = ServiceCatalog::find($catalogId);
            if ($catalogItem) {
                RequestItem::create([
                    'request_id' => $newRequest->id,
                    'item_name' => $catalogItem->name,
                    'status' => 'Pending',
                ]);
            }
        }

        // ============================================
        //  ✅ 6. SEND NOTIFICATION & REDIRECT (Unchanged)
        // ============================================
        Mail::to($newRequest->user->email)->send(new RequestSubmitted($newRequest));

        return redirect()
            ->route('requests.index')
            ->with('success', 'Request created successfully!');
    }
    /**
     * Display the specified request.
     */
       public function show($id)
    {
        // ============================================
        //  ✅ 1. FETCH DATA
        // ============================================
        $user = Auth::user();
        $request = RequestModel::with(['user', 'items', 'statusLogs'])->findOrFail($id);

        $canViewAny = $user->hasPermission('requests.view.details');
        $canViewOwn = $user->hasPermission('requests.view.own') && $request->user_id === $user->id;

        // If the user meets neither condition, deny access.
        if (!$canViewAny && !$canViewOwn) {
            abort(403, 'You do not have permission to view this request.');
        }

       
        $request->items->each(function ($item) {
            if ($item->status === 'Pending') {
                $catalogItem = ServiceCatalog::where('name', $item->item_name)->first();
                
                // Check if the catalog item is a physical Asset
                if ($catalogItem && $catalogItem->type === 'Asset') {
                    // If it's an Asset, check if any are available in the inventory.
                    $item->is_available = Asset::where('service_catalog_id', $catalogItem->id)
                                                 ->where('status', 'Available')
                                                 ->exists();
                } else {
                    // If it's an intangible Service (like 'Cleaning'), it's always "available" to be actioned.
                    $item->is_available = true;
                }
            }
        });

        // ======================================================================================
        //  ✅ MODIFICATION: Added 'items.asset' to the load() method.
        //  This efficiently fetches the specific assigned asset for each request item.
        // ======================================================================================
        $request->load('user', 'items.serviceCatalog', 'items.asset', 'statusLogs.changedBy');

        
        return view('requests.view', compact('request'));
    }

    /**
     * Show the form for editing the specified request.
     */
    public function edit($id)
    {
        $request = RequestModel::findOrFail($id);

        if (Auth::id() !== $request->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        return view('requests.edit', compact('request'));
    }

    /**
     * Update the specified request in storage.
     */
    public function update(Request $request, $id)
    {
         if (!Auth::user()->hasPermission('requests.edit')) {
                abort(403, 'Unauthorized');
            }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'venue' => 'required|string|max:255',
            'event_date' => 'required|date',
            'event_time' => 'required',
            'remarks' => 'nullable|string|max:255',
        ]);

        $updateRequest = RequestModel::findOrFail($id);

        if (Auth::id() !== $updateRequest->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $updateRequest->update($validated);

        return redirect()->route('requests.index')->with('success', 'Request updated successfully!');
    }

    /**
     * Remove the specified request from storage.
     */
    public function destroy($id)
    {
        
         if (!Auth::user()->hasPermission('requests.delete')) {
            abort(403, 'Unauthorized');
        }
            $request = RequestModel::findOrFail($id);

        if (Auth::id() !== $request->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $request->delete();

        return redirect()->route('requests.index')->with('success', 'Request deleted successfully!');
    }

               public function approve(Request $request, $id)
        {
           
            if (!Auth::user()->hasPermission('requests.approve')) {
                abort(403, 'Unauthorized');
            }

            $req = RequestModel::with('user', 'items')->findOrFail($id); // Eager load relationships
            $oldStatus = $req->status;

            $req->update([
                'status' => 'Approved',
                'approved_by' => Auth::id(),
                'remarks' => $request->remarks,
            ]);

            RequestStatusLog::create([
                'request_id' => $req->id,
                'changed_by' => Auth::id(),
                'old_status' => $oldStatus,
                'new_status' => 'Approved',
                'remarks' => $request->remarks,
            ]);

            // ✅ Send the dynamic status update email
            Mail::to($req->user->email)->send(new RequestStatusUpdated($req));

            return back()->with('success', 'Request approved successfully and user notified.');
        }

        public function reject(Request $request, $id)
        {
           
            if (!Auth::user()->hasPermission('requests.reject')) {
                abort(403, 'Unauthorized');
            }
            $req = RequestModel::with('user', 'items')->findOrFail($id); // Eager load relationships
            $oldStatus = $req->status;

            $req->update([
                'status' => 'Rejected',
                'approved_by' => Auth::id(),
                'remarks' => $request->remarks,
            ]);

            RequestStatusLog::create([
                'request_id' => $req->id,
                'changed_by' => Auth::id(),
                'old_status' => $oldStatus,
                'new_status' => 'Rejected',
                'remarks' => $request->remarks,
            ]);

            // ✅ Send the dynamic status update email
            Mail::to($req->user->email)->send(new RequestStatusUpdated($req));

            return back()->with('success', 'Request rejected successfully and user notified.');
        }
}
