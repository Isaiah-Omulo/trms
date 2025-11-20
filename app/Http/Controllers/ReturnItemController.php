<?php

namespace App\Http\Controllers;

use App\Models\ReturnItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturnItemController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Update the specified return item.
     */
    public function update(Request $request, $id)
    {
        if (!Auth::user()->hasPermission('request_items.edit')) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'condition' => 'required|string|max:255',
            'remarks' => 'nullable|string|max:500',
        ]);

        $item = ReturnItem::findOrFail($id);
        $item->update($validated);

        return back()->with('success', 'Return item updated successfully!');
    }

    /**
     * Remove a return item (optional).
     */
    public function destroy($id)
    {
        if (!Auth::user()->hasPermission('request_items.delete')) {
            abort(403, 'Unauthorized');
        }

        $item = ReturnItem::findOrFail($id);
        $item->delete();

        return back()->with('success', 'Return item deleted successfully!');
    }
}
