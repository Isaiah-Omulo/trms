<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\ServiceCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssetController extends Controller
{
    /**
     * Display a listing of all assets.
     */
    public function index()
    {
        // For simplicity, we'll assume a basic permission. You can create a new one.
        if (!Auth::user()->hasPermission('services.view')) {
            abort(403, 'Unauthorized');
        }

        // Eager load the 'serviceCatalog' to prevent N+1 query issues in the view
        $assets = Asset::with('serviceCatalog')->latest()->paginate(15);

        return view('assets.index', compact('assets'));
    }

    /**
     * Show the form for creating a new asset.
     */
    public function create()
    {
        if (!Auth::user()->hasPermission('services.create')) {
            abort(403, 'Unauthorized');
        }

        // Fetch only the catalog items that are of type 'Asset' for the dropdown
        $catalogAssetTypes = ServiceCatalog::where('type', 'Asset')->orderBy('name')->get();

        return view('assets.create', compact('catalogAssetTypes'));
    }

    /**
     * Store a newly created asset in storage.
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('services.create')) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'service_catalog_id' => 'required|exists:service_catalogs,id',
            'asset_tag' => 'required|string|max:255|unique:assets,asset_tag',
            'status' => 'required|in:Available,In Use,Damaged,Lost,Under Maintenance',
            'notes' => 'nullable|string',
        ]);

        Asset::create($validated);

        return redirect()->route('inventory.index')->with('success', 'Asset created successfully!');
    }

    /**
     * Display the specified asset. (Optional, can be built later)
     */
    public function show(Asset $asset)
    {
        // You can build a detailed view for a single asset later if needed.
        return redirect()->route('inventory.edit', $asset->id);
    }

    /**
     * Show the form for editing the specified asset.
     */
    public function edit(Asset $asset)
    {
        if (!Auth::user()->hasPermission('services.edit')) {
            abort(403, 'Unauthorized');
        }
        
        // We still need the list of asset types for the dropdown, in case it needs to be changed.
        $catalogAssetTypes = ServiceCatalog::where('type', 'Asset')->orderBy('name')->get();

        return view('assets.edit', compact('asset', 'catalogAssetTypes'));
    }

    /**
     * Update the specified asset in storage.
     */
    public function update(Request $request, Asset $asset)
    {
        if (!Auth::user()->hasPermission('services.edit')) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'service_catalog_id' => 'required|exists:service_catalogs,id',
            'asset_tag' => 'required|string|max:255|unique:assets,asset_tag,' . $asset->id,
            'status' => 'required|in:Available,In Use,Damaged,Lost,Under Maintenance',
            'notes' => 'nullable|string',
        ]);

        $asset->update($validated);

        return redirect()->route('inventory.index')->with('success', 'Asset updated successfully!');
    }

    /**
     * Remove the specified asset from storage.
     */
    public function destroy(Asset $asset)
    {
        if (!Auth::user()->hasPermission('services.delete')) {
            abort(403, 'Unauthorized');
        }
        
        // Optional: Add a check to prevent deleting an asset that is 'In Use'.
        if ($asset->status === 'In Use') {
            return redirect()->back()->withErrors('Cannot delete an asset that is currently in use.');
        }

        $asset->delete();

        return redirect()->route('inventory.index')->with('success', 'Asset deleted successfully!');
    }
}