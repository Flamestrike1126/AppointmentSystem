<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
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

        // ✅ Create frame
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

                    // Store original image
                    $uploadedPath = $request->file("color_image.$i")
                        ->store('frames', 'public');

                    $absolutePath = storage_path('app/public/' . $uploadedPath);

                    // Attempt background removal
                    $transparentPath = $this->removeBackground($absolutePath);

                    $colorImage = $transparentPath
                        ? str_replace(storage_path('app/public/'), '', $transparentPath)
                        : $uploadedPath;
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

    /**
     * Remove background using remove.bg API
     */
   private function removeBackground(string $absoluteImagePath): ?string
{
    $apiKey = config('services.removebg.key');

    if (!$apiKey || !file_exists($absoluteImagePath)) {
        return null;
    }

    $response = Http::withHeaders([
        'X-Api-Key' => $apiKey,
    ])->attach(
        'image_file',
        fopen($absoluteImagePath, 'r'),
        basename($absoluteImagePath)
    )->post('https://api.remove.bg/v1.0/removebg', [
        'size' => 'auto',
        'format' => 'png',
    ]);

    // ✅ FIX: Handle both Response and Promise safely
    if ($response instanceof \GuzzleHttp\Promise\PromiseInterface) {
        $response = $response->wait();
    }

    // ✅ Status check (compatible with both)
    if ($response->getStatusCode() !== 200) {
        return null;
    }

    $outputPath = preg_replace('/\.(jpg|jpeg|webp)$/i', '.png', $absoluteImagePath);

    file_put_contents($outputPath, $response->getBody()->getContents());

    return $outputPath;
}

}
