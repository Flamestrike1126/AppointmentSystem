<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Frame;
use App\Models\FrameColor;

class FramesController extends Controller
{
    public function index()
    {
        $frames = Frame::with('colors')->paginate(9);
        return view('admin.frames', compact('frames'));
    }

    public function store(Request $request)
{
    $request->validate([
        'type' => 'required|string',
        'brand' => 'required|string',
        'price' => 'required|numeric',
        'quantity' => 'required|integer',
        'color_name.*' => 'nullable|string',
        'color_image.*' => 'nullable|image|max:2048',
    ]);

    // ✅ Create frame record
    $frame = Frame::create([
        'type' => $request->type,
        'brand' => $request->brand,
        'price' => $request->price,
        'description' => $request->description,
        'quantity' => $request->quantity,
    ]);

    // ✅ Save color variants
    if ($request->has('color_name')) {
        foreach ($request->color_name as $i => $colorName) {
            $colorImage = null;

            if ($request->hasFile("color_image.$i")) {
                $colorImage = $request->file("color_image.$i")->store('frames', 'public');
            }

            $frame->colors()->create([
                'color_name' => $colorName,
                'image_path' => $colorImage,
            ]);
        }
    }

    return response()->json(['success' => true]);
}

    public function destroy($id)
    {
        $frame = Frame::findOrFail($id);
        $frame->delete();
        return back()->with('success', 'Frame deleted successfully!');
    }
}
