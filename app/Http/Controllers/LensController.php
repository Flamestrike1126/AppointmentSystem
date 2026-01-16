<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lenses;

class LensController extends Controller
{
    /**
     * Display a listing of lenses.
     */
    public function index()
    {
        // Paginate 12 per page, adjust as needed
        $lenses = Lenses::paginate(12);
        return view('admin.lenses.index', compact('lenses'));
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
        Lenses::create([
            'type'     => $request->type,
            'brand'    => $request->brand,
            'material' => $request->material,
            'power'    => $request->power,
            'price'    => $request->price,
            'quantity' => $request->quantity,
        ]);

        return redirect()->back()->with('success', 'Lens added successfully!');
    }

    /**
     * Remove the specified lens from storage.
     */
    public function delete($id)
    {
        $lens = Lenses::findOrFail($id);
        $lens->delete();

        return redirect()->back()->with('success', 'Lens deleted successfully!');
    }
}
