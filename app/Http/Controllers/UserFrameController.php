<?php

namespace App\Http\Controllers;

use App\Models\Frame;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class UserFrameController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $brand = trim((string) $request->query('brand', ''));

        $brands = Frame::query()
            ->where('quantity', '>', 0)
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        $framesQuery = Frame::with('colors')
            ->where('quantity', '>', 0);

        if ($brand !== '') {
            $framesQuery->where('brand', $brand);
        }

        if ($search !== '') {
            $framesQuery->where(function ($query) use ($search) {
                $query->where('brand', 'like', '%' . $search . '%')
                    ->orWhere('type', 'like', '%' . $search . '%');
            });
        }

        $frames = $framesQuery
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        $frames->getCollection()->transform(function (Frame $frame) {
            $basePrice = (float) $frame->price;
            $discountedPrice = $this->resolveDiscountedPrice($frame);
            $isDiscounted = $discountedPrice < $basePrice;

            $frame->final_price = $discountedPrice;
            $frame->is_discounted = $isDiscounted;
            $frame->discount_label = $isDiscounted
                ? $this->formatDiscountLabel((string) $frame->discount_type, (float) $frame->discount_value)
                : null;

            return $frame;
        });

        // Updated view path to match new route/folder
        return view('eyewear.index', compact('frames', 'brands', 'search', 'brand'));
    }

    private function resolveDiscountedPrice(Frame $frame): float
    {
        $basePrice = (float) $frame->price;

        if (!$this->isDiscountActive($frame)) {
            return $basePrice;
        }

        $type = strtolower((string) ($frame->discount_type ?? 'none'));
        $value = (float) ($frame->discount_value ?? 0);

        if ($type === 'percent') {
            return max(0, $basePrice - ($basePrice * ($value / 100)));
        }

        if ($type === 'fixed') {
            return max(0, $basePrice - $value);
        }

        return $basePrice;
    }

    private function isDiscountActive(Frame $frame): bool
    {
        $type = strtolower((string) ($frame->discount_type ?? 'none'));
        $value = (float) ($frame->discount_value ?? 0);
        $startRaw = $frame->discount_start_at;
        $endRaw = $frame->discount_end_at;

        if ($type === 'none' || $value <= 0 || !$startRaw || !$endRaw) {
            return false;
        }

        try {
            $today = Carbon::today()->toDateString();
            $start = Carbon::parse($startRaw)->toDateString();
            $end = Carbon::parse($endRaw)->toDateString();
        } catch (\Throwable $e) {
            return false;
        }

        return $today >= $start && $today <= $end;
    }

    private function formatDiscountLabel(string $type, float $value): ?string
    {
        if ($value <= 0) {
            return null;
        }

        if ($type === 'percent') {
            return rtrim(rtrim(number_format($value, 2), '0'), '.') . '% OFF';
        }

        if ($type === 'fixed') {
            return 'PHP ' . number_format($value, 2) . ' OFF';
        }

        return null;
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
