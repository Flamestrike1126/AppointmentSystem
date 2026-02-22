<?php

namespace App\Http\Controllers;

use App\Models\ClinicUpdate;
use App\Models\Frame;
use App\Support\StockMovementLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class FramesController extends Controller
{
    public function index(Request $request)
    {
        $lowStockThreshold = max(0, (int) config('inventory.low_stock_threshold', 10));
        $stockFilter = (string) $request->get('stock_filter', 'all');

        $query = Frame::with('colors')->orderByDesc('id');
        if ($stockFilter === 'low') {
            $query->where('quantity', '<=', $lowStockThreshold);
        }

        $frames = $query->paginate(9)->withQueryString();
        $lowStockCount = Frame::where('quantity', '<=', $lowStockThreshold)->count();
        $outOfStockCount = Frame::where('quantity', '<=', 0)->count();

        return view('admin.frames', compact(
            'frames',
            'lowStockThreshold',
            'lowStockCount',
            'outOfStockCount',
            'stockFilter'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',

            'discount_type' => 'nullable|in:none,percent,fixed',
            'discount_value' => 'nullable|numeric|min:0',
            'discount_start_at' => 'nullable|date|required_if:discount_type,percent,fixed',
            'discount_end_at' => 'nullable|date|required_if:discount_type,percent,fixed|after_or_equal:discount_start_at',

            'color_name.*' => 'nullable|string|max:255',
            'color_code.*' => 'nullable|string|max:50',
            'color_image.*' => 'nullable|image|max:2048',
        ]);

        $this->assertValidDiscountWindow($validated);
        $discount = $this->normalizeDiscountPayload($validated);

        $frame = Frame::create([
            'type' => $validated['type'],
            'brand' => $validated['brand'],
            'price' => $validated['price'],
            'quantity' => $validated['quantity'],
            'description' => $validated['description'] ?? null,
            'discount_type' => $discount['discount_type'],
            'discount_value' => $discount['discount_value'],
            'discount_start_at' => $discount['discount_start_at'],
            'discount_end_at' => $discount['discount_end_at'],
        ]);

        $initialQty = (int) ($frame->quantity ?? 0);
        if ($initialQty > 0) {
            StockMovementLogger::log([
                'source_table' => 'frames',
                'item_id' => (int) $frame->id,
                'item_name' => trim($frame->brand . ' - ' . $frame->type, ' -'),
                'movement_type' => 'in',
                'quantity' => $initialQty,
                'quantity_before' => 0,
                'quantity_after' => $initialQty,
                'reason' => 'Initial stock (new frame)',
                'reference_type' => 'frame',
                'reference_id' => (string) $frame->id,
                'performed_by' => auth()->id(),
                'meta' => ['channel' => 'admin_frames_create'],
            ]);
        }

        if ($request->has('color_name')) {
            foreach ($request->color_name as $i => $colorName) {
                $colorImage = null;

                if ($request->hasFile("color_image.$i")) {
                    $uploadedPath = $request->file("color_image.$i")->store('frames', 'public');
                    $absolutePath = storage_path('app/public/' . $uploadedPath);

                    $transparentPath = $this->removeBackground($absolutePath);

                    $colorImage = $transparentPath
                        ? str_replace(storage_path('app/public/'), '', $transparentPath)
                        : $uploadedPath;
                }

                $colorCode = $request->color_code[$i] ?? null;
                if (empty($colorName) && empty($colorCode) && empty($colorImage)) {
                    continue;
                }

                $frame->colors()->create([
                    'color_name' => $colorName,
                    'color_code' => $colorCode,
                    'image_path' => $colorImage,
                ]);
            }
        }

        $this->announceFrameDiscount($frame, 'New frame promo');

        return response()->json(['success' => true]);
    }

    public function edit($id)
    {
        $frame = Frame::with('colors')->findOrFail($id);

        return response()->json([
            'id' => $frame->id,
            'type' => $frame->type,
            'brand' => $frame->brand,
            'price' => $frame->price,
            'quantity' => $frame->quantity,
            'description' => $frame->description,
            'discount_type' => $frame->discount_type ?? 'none',
            'discount_value' => $frame->discount_value ?? 0,
            'discount_start_at' => $frame->discount_start_at ? Carbon::parse($frame->discount_start_at)->format('Y-m-d') : null,
            'discount_end_at' => $frame->discount_end_at ? Carbon::parse($frame->discount_end_at)->format('Y-m-d') : null,
        ]);
    }

    public function update(Request $request, $id)
    {
        $frame = Frame::findOrFail($id);
        $beforeQty = (int) ($frame->quantity ?? 0);

        $data = $request->validate([
            'type' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
            'discount_type' => 'nullable|in:none,percent,fixed',
            'discount_value' => 'nullable|numeric|min:0',
            'discount_start_at' => 'nullable|date|required_if:discount_type,percent,fixed',
            'discount_end_at' => 'nullable|date|required_if:discount_type,percent,fixed|after_or_equal:discount_start_at',
        ]);

        $this->assertValidDiscountWindow($data);
        $discount = $this->normalizeDiscountPayload($data);

        $before = [
            'discount_type' => (string) ($frame->discount_type ?? 'none'),
            'discount_value' => (float) ($frame->discount_value ?? 0),
            'discount_start_at' => $frame->discount_start_at ? Carbon::parse($frame->discount_start_at)->toDateString() : null,
            'discount_end_at' => $frame->discount_end_at ? Carbon::parse($frame->discount_end_at)->toDateString() : null,
        ];

        $frame->update([
            'type' => $data['type'],
            'brand' => $data['brand'],
            'price' => $data['price'],
            'quantity' => $data['quantity'],
            'description' => $data['description'] ?? null,
            'discount_type' => $discount['discount_type'],
            'discount_value' => $discount['discount_value'],
            'discount_start_at' => $discount['discount_start_at'],
            'discount_end_at' => $discount['discount_end_at'],
        ]);

        $afterQty = (int) ($frame->quantity ?? 0);
        $qtyDelta = $afterQty - $beforeQty;
        if ($qtyDelta !== 0) {
            StockMovementLogger::log([
                'source_table' => 'frames',
                'item_id' => (int) $frame->id,
                'item_name' => trim($frame->brand . ' - ' . $frame->type, ' -'),
                'movement_type' => $qtyDelta > 0 ? 'in' : 'out',
                'quantity' => abs($qtyDelta),
                'quantity_before' => $beforeQty,
                'quantity_after' => $afterQty,
                'reason' => 'Manual stock adjustment (frame edit)',
                'reference_type' => 'frame',
                'reference_id' => (string) $frame->id,
                'performed_by' => auth()->id(),
                'meta' => ['channel' => 'admin_frames_edit'],
            ]);
        }

        $after = [
            'discount_type' => (string) ($frame->discount_type ?? 'none'),
            'discount_value' => (float) ($frame->discount_value ?? 0),
            'discount_start_at' => $frame->discount_start_at ? Carbon::parse($frame->discount_start_at)->toDateString() : null,
            'discount_end_at' => $frame->discount_end_at ? Carbon::parse($frame->discount_end_at)->toDateString() : null,
        ];

        if ($before !== $after) {
            $this->announceFrameDiscount($frame, 'Frame promo updated');
        }

        return response()->json(['success' => true]);
    }

    public function discountAll(Request $request)
    {
        $data = $request->validate([
            'discount_type' => 'required|in:none,percent,fixed',
            'discount_value' => 'nullable|numeric|min:0',
            'discount_start_at' => 'nullable|date|required_if:discount_type,percent,fixed',
            'discount_end_at' => 'nullable|date|required_if:discount_type,percent,fixed|after_or_equal:discount_start_at',
            'announcement_note' => 'nullable|string|max:400',
        ]);

        $this->assertValidDiscountWindow($data);
        $discount = $this->normalizeDiscountPayload($data);

        Frame::query()->update([
            'discount_type' => $discount['discount_type'],
            'discount_value' => $discount['discount_value'],
            'discount_start_at' => $discount['discount_start_at'],
            'discount_end_at' => $discount['discount_end_at'],
            'updated_at' => now(),
        ]);

        if ($discount['discount_type'] !== 'none') {
            $range = Carbon::parse($discount['discount_start_at'])->format('M d, Y')
                . ' to ' . Carbon::parse($discount['discount_end_at'])->format('M d, Y');

            $content = 'All frames are now on promo: '
                . $this->formatDiscountLabel($discount['discount_type'], (float) $discount['discount_value'])
                . '. Valid ' . $range . '.';

            if (!empty($data['announcement_note'])) {
                $content .= ' Note: ' . trim($data['announcement_note']);
            }

            ClinicUpdate::create([
                'title' => 'Frames Promo Announcement',
                'content' => $content,
            ]);
        }

        return back()->with('success', $discount['discount_type'] === 'none'
            ? 'Frame discounts cleared for all items.'
            : 'Discount applied to all frames and posted to clinic updates.');
    }

    public function destroy($id)
    {
        $frame = Frame::findOrFail($id);

        $existingQty = (int) ($frame->quantity ?? 0);
        if ($existingQty > 0) {
            StockMovementLogger::log([
                'source_table' => 'frames',
                'item_id' => (int) $frame->id,
                'item_name' => trim($frame->brand . ' - ' . $frame->type, ' -'),
                'movement_type' => 'out',
                'quantity' => $existingQty,
                'quantity_before' => $existingQty,
                'quantity_after' => 0,
                'reason' => 'Frame deleted from inventory',
                'reference_type' => 'frame',
                'reference_id' => (string) $frame->id,
                'performed_by' => auth()->id(),
                'meta' => ['channel' => 'admin_frames_delete'],
            ]);
        }

        $frame->delete();

        return back()->with('success', 'Frame deleted successfully!');
    }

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

        if ($response->getStatusCode() !== 200) {
            return null;
        }

        $outputPath = preg_replace('/\.(jpg|jpeg|webp)$/i', '.png', $absoluteImagePath);
        file_put_contents($outputPath, $response->body());

        return $outputPath;
    }

    private function assertValidDiscountWindow(array $data): void
    {
        $type = $data['discount_type'] ?? 'none';
        $value = (float) ($data['discount_value'] ?? 0);

        if ($type !== 'none' && $value <= 0) {
            throw ValidationException::withMessages([
                'discount_value' => 'Discount value must be greater than zero.',
            ]);
        }

        if ($type === 'percent' && $value > 100) {
            throw ValidationException::withMessages([
                'discount_value' => 'Percent discount cannot be greater than 100.',
            ]);
        }
    }

    private function normalizeDiscountPayload(array $data): array
    {
        $type = $data['discount_type'] ?? 'none';
        $value = (float) ($data['discount_value'] ?? 0);

        if ($type === 'none' || $value <= 0) {
            return [
                'discount_type' => 'none',
                'discount_value' => 0,
                'discount_start_at' => null,
                'discount_end_at' => null,
            ];
        }

        return [
            'discount_type' => $type,
            'discount_value' => $value,
            'discount_start_at' => !empty($data['discount_start_at']) ? Carbon::parse($data['discount_start_at'])->toDateString() : null,
            'discount_end_at' => !empty($data['discount_end_at']) ? Carbon::parse($data['discount_end_at'])->toDateString() : null,
        ];
    }

    private function formatDiscountLabel(string $type, float $value): string
    {
        if ($type === 'percent') {
            return rtrim(rtrim(number_format($value, 2), '0'), '.') . '% off';
        }

        return 'PHP ' . number_format($value, 2) . ' off';
    }

    private function announceFrameDiscount(Frame $frame, string $prefix): void
    {
        $type = (string) ($frame->discount_type ?? 'none');
        $value = (float) ($frame->discount_value ?? 0);
        $start = $frame->discount_start_at ? Carbon::parse($frame->discount_start_at) : null;
        $end = $frame->discount_end_at ? Carbon::parse($frame->discount_end_at) : null;

        if ($type === 'none' || $value <= 0 || !$start || !$end) {
            return;
        }

        $name = trim(($frame->brand ?? '') . ' ' . ($frame->type ?? ''));
        $title = $prefix . ': ' . $name;
        $content = $name . ' is now on promo at ' . $this->formatDiscountLabel($type, $value)
            . '. Valid ' . $start->format('M d, Y') . ' to ' . $end->format('M d, Y') . '.';

        ClinicUpdate::create([
            'title' => $title,
            'content' => $content,
        ]);
    }
}
