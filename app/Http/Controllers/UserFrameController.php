<?php

namespace App\Http\Controllers;

use App\Models\Frame;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class UserFrameController extends Controller
{
    public function index()
    {
        $frames = Frame::with('colors')
            ->where('quantity', '>', 0)
            ->paginate(9);

        // Updated view path to match new route/folder
        return view('eyewear.index', compact('frames'));
    }
    
    // SAVE VIRTUAL TRY-ON IMAGE
    public function saveTryOn(Request $request)
    {
        $request->validate([
            'image' => 'required|string'
        ]);

        $image = $request->image;

        // Remove base64 header
        $image = preg_replace('#^data:image/\w+;base64,#i', '', $image);

        $image = base64_decode($image);

        $filename = 'tryon_' . Str::random(10) . '.png';
        $path = public_path('storage/uploads/' . $filename);

        File::put($path, $image);

        return response()->json([
            'success' => true,
            'url' => asset('storage/uploads/' . $filename)
        ]);
    }
    public function deleteImage($id)
    {
        // Find image that belongs to the authenticated user
        $image = auth()->user()->tryonImages()->findOrFail($id);

        // Delete the image file from storage
        if (Storage::exists($image->image_path)) {
            Storage::delete($image->image_path);
        }

        // Delete the database record
        $image->delete();

        return redirect()->route('user.gallery')->with('success', 'Image deleted successfully.');
    }
    public function gallery()
{
    $images = auth()->user()->tryonImages()->latest()->get(); // Assuming a relation
    return view('user.gallery', compact('images'));
}


}
