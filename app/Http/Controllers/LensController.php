<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lenses;
use App\Support\StockMovementLogger;

class LensController extends Controller
{
    /**
     * Display a listing of lenses.
     */
    public function index(Request $request)
    {
        $lowStockThreshold = max(0, (int) config('inventory.low_stock_threshold', 10));
        $stockFilter = (string) $request->get('stock_filter', 'all');

        $query = Lenses::query()->latest('id');
        if ($stockFilter === 'low') {
            $query->where('quantity', '<=', $lowStockThreshold);
        }

        $lenses = $query->paginate(12)->withQueryString();
        $lowStockCount = Lenses::where('quantity', '<=', $lowStockThreshold)->count();
        $outOfStockCount = Lenses::where('quantity', '<=', 0)->count();

        return view('admin.lenses.index', compact(
            'lenses',
            'lowStockThreshold',
            'lowStockCount',
            'outOfStockCount',
            'stockFilter'
        ));
    }

    /**
     * Store a newly created lens in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'type'     => 'required|string|max:255',
            'brand'    => 'required|string|max:255',
            'material' => 'required|string|max:255',
            'power'    => 'required|numeric',
            'price'    => 'required|numeric',
            'quantity' => 'required|integer|min:0',
        ]);

        // Create lens
        $lens = Lenses::create([
            'type'     => $request->type,
            'brand'    => $request->brand,
            'material' => $request->material,
            'power'    => $request->power,
            'price'    => $request->price,
            'quantity' => $request->quantity,
        ]);

        $initialQty = (int) ($lens->quantity ?? 0);
        if ($initialQty > 0) {
            StockMovementLogger::log([
                'source_table' => 'lenses',
                'item_id' => (int) $lens->id,
                'item_name' => trim($lens->brand . ' - ' . $lens->type, ' -'),
                'movement_type' => 'in',
                'quantity' => $initialQty,
                'quantity_before' => 0,
                'quantity_after' => $initialQty,
                'reason' => 'Initial stock (new lens)',
                'reference_type' => 'lens',
                'reference_id' => (string) $lens->id,
                'performed_by' => auth()->id(),
                'meta' => ['channel' => 'admin_lenses_create'],
            ]);
        }

        return redirect()->back()->with('success', 'Lens added successfully!');
    }

    /**
     * Remove the specified lens from storage.
     */
    public function delete($id)
    {
        $lens = Lenses::findOrFail($id);

        $existingQty = (int) ($lens->quantity ?? 0);
        if ($existingQty > 0) {
            StockMovementLogger::log([
                'source_table' => 'lenses',
                'item_id' => (int) $lens->id,
                'item_name' => trim($lens->brand . ' - ' . $lens->type, ' -'),
                'movement_type' => 'out',
                'quantity' => $existingQty,
                'quantity_before' => $existingQty,
                'quantity_after' => 0,
                'reason' => 'Lens deleted from inventory',
                'reference_type' => 'lens',
                'reference_id' => (string) $lens->id,
                'performed_by' => auth()->id(),
                'meta' => ['channel' => 'admin_lenses_delete'],
            ]);
        }

        $lens->delete();

        return redirect()->back()->with('success', 'Lens deleted successfully!');
    }
}
