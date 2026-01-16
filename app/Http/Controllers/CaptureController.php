<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\TryonImage;
use Illuminate\Support\Facades\Auth;

class CaptureController extends Controller
{
    // Handle camera capture
    public function capture(Request $request)
{
    $request->validate([
        'image' => 'required|image'
    ]);

    $fileName = 'tryon_' . time() . '.png';

    // Store image as Blob (FAST)
    $path = $request->file('image')->storeAs('tryon', $fileName, 'public');

    return response()->json([
        'success' => true,
        'path' => $path,
        'url' => asset('storage/' . $path)
    ]);
}

    // Save captured image to gallery
    public function saveToGallery(Request $request)
    {
        $request->validate([
            'image_path' => 'required|string',
            'frame_id' => 'required|exists:frames,id'
        ]);

        TryonImage::create([
            'user_id' => auth()->id(),
            'frame_id' => $request->frame_id,
            'image_path' => $request->image_path,
        ]);

        return response()->json(['success' => true]);
    }

    // Delete a captured image
    public function delete(Request $request)
    {
        $request->validate([
            'image_path' => 'required|string'
        ]);

        if (Storage::exists('public/' . $request->image_path)) {
            Storage::delete('public/' . $request->image_path);
        }

        return response()->json(['success' => true]);
    }
}
