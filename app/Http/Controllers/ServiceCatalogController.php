<?php

namespace App\Http\Controllers;

use App\Models\ServiceCatalog; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceCatalogController extends Controller 
{
    /**
     * Display a listing of the catalog items.
     */
    public function index(Request $request)
    {
        if (!Auth::user()->hasPermission('services.view')) {
            abort(403, 'Unauthorized');
        }

        $search = $request->input('search');

        // Logic now searches on 'name' and 'type' instead of 'status'
        $catalogItems = ServiceCatalog::when($search, function ($query, $search) {
                $query->where('name', 'like', "%$search%")
                      ->orWhere('type', 'like', "%$search%");
            })
            ->latest()
            ->paginate(10);

        return view('services.index', compact('catalogItems', 'search'));
    }

    /**
     * Show the form for creating a new catalog item.
     */
    public function create()
    {
        if (!Auth::user()->hasPermission('services.create')) {
            abort(403, 'Unauthorized');
        }

        return view('services.create');
    }

    /**
     * Store a newly created catalog item in storage.
     */
        public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('services.create')) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:service_catalogs,name',
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:Asset,Service',
        ]);

        // Create the new catalog item
        $catalogItem = ServiceCatalog::create($validated);

        // =========================================================================
        //  ✅ START: NEW SMART REDIRECT LOGIC
        // =========================================================================

        // Check the type of the item we just created
        if ($catalogItem->type === 'Asset') {
            // If it's an Asset, redirect to the 'Add New Asset' page
            return redirect()->route('inventory.create', ['catalog_id' => $catalogItem->id])
                             ->with('success', "Catalog item '{$catalogItem->name}' created! Now, add your first physical asset for it.");
        }

        // =========================================================================
        //  ✅ END: NEW LOGIC
        // =========================================================================

        // If it's just a 'Service', redirect back to the catalog index as normal
        return redirect()->route('services.index')->with('success', 'Catalog item added successfully!');
    }

    /**
     * Display the specified service.
     */
        public function show($id)
    {
        if (!Auth::user()->hasPermission('services.show')) {
            abort(403, 'Unauthorized');
        }

        // Eager load the 'assets' relationship to make the query efficient
        $catalogItem = ServiceCatalog::with('assets')->findOrFail($id);

        return view('services.view', compact('catalogItem'));
    }
    /**
     * Show the form for editing the specified service.
     */
        public function edit($id)
    {
        if (!Auth::user()->hasPermission('services.edit')) { // Keep permission key for now
            abort(403, 'Unauthorized');
        }

        $catalogItem = ServiceCatalog::findOrFail($id); // 👈 Use the new model

        return view('services.edit', compact('catalogItem')); // 👈 Pass the correct variable
    }

    /**
     * Update the specified service in storage.
     */
        public function update(Request $request, $id)
    {
        if (!Auth::user()->hasPermission('services.edit')) {
            abort(403, 'Unauthorized');
        }

        $catalogItem = ServiceCatalog::findOrFail($id);

        // Updated validation
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:service_catalogs,name,' . $catalogItem->id, // 👈 Update table/field name
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:Asset,Service', // 👈 Validate the 'type' field
        ]);

        $catalogItem->update($validated);

        return redirect()->route('services.index')->with('success', 'Catalog item updated successfully!');
    }

    /**
     * Remove the specified service from storage.
     */
    public function destroy($id)
    {
        if (!Auth::user()->hasPermission('services.delete')) {
            abort(403, 'Unauthorized');
        }

        $service = ServiceCatalog::findOrFail($id);
        $service->delete();

        return redirect()->route('services.index')->with('success', 'Service deleted successfully!');
    }
}
