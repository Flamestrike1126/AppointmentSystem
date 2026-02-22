<?php

namespace App\Providers;


use App\Models\PosTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ReceiptGenerator
{
    public function generateAndStore(PosTransaction $tx): array
    {
        $tx->refresh();

        if ($tx->payment_status !== 'paid') {
            Log::info('Receipt not generated. Transaction not paid.', [
                'tx_id' => $tx->id,
                'status' => $tx->payment_status
            ]);
            return ['txt' => null];
        }

        $itemsQuery = DB::table('pos_transaction_items as pti')
            ->leftJoin('products as p', 'p.id', '=', 'pti.product_id')
            ->where('pti.pos_transaction_id', $tx->id)
            ->select(
                'pti.product_id',
                'pti.source',
                'p.name as product_name',
                'pti.quantity',
                'pti.price',
                'pti.subtotal'
            );

        if (Schema::hasColumn('pos_transaction_items', 'original_price')) {
            $itemsQuery->addSelect('pti.original_price');
        }
        if (Schema::hasColumn('pos_transaction_items', 'discount_amount')) {
            $itemsQuery->addSelect('pti.discount_amount');
        }
        if (Schema::hasColumn('pos_transaction_items', 'discount_type')) {
            $itemsQuery->addSelect('pti.discount_type');
        }
        if (Schema::hasColumn('pos_transaction_items', 'discount_value')) {
            $itemsQuery->addSelect('pti.discount_value');
        }
        if (Schema::hasColumn('pos_transaction_items', 'discount_label')) {
            $itemsQuery->addSelect('pti.discount_label');
        }

        $items = $itemsQuery->get();

        $paperWidth = 32;
        $line = str_repeat('-', $paperWidth) . "\n";

        $orNo = $tx->reference_code ?: ('OR-' . str_pad((string)$tx->id, 6, '0', STR_PAD_LEFT));

        $datePaid = $tx->paid_at
            ? (is_object($tx->paid_at)
                ? $tx->paid_at->format('Y-m-d h:i A')
                : date('Y-m-d h:i A', strtotime($tx->paid_at)))
            : now()->format('Y-m-d h:i A');

        // Cashier name (POS has auth; webhook doesn't)
        $cashierName = 'SYSTEM';
        try {
            if (function_exists('auth') && auth()->check()) {
                $cashierName = auth()->user()->name ?? 'CASHIER';
            }
        } catch (\Throwable $e) {
            $cashierName = 'SYSTEM';
        }

        // =========================
        // BUILD RECEIPT OUTPUT
        // =========================

        $out  = $this->center("CHARINA OPTICAL CLINIC", $paperWidth) . "\n";
        $out .= $this->center("MAGSAYSAY ST. POBLACION", $paperWidth) . "\n";
        $out .= $this->center("Infront of Jollibee", $paperWidth) . "\n";
        $out .= $this->center("Malasiqui, Pangasinan", $paperWidth) . "\n";
        $out .= $this->center("0946 198 8662 / 0946 198 8664", $paperWidth) . "\n";
        $out .= $line;

        $out .= "OR#: {$orNo}\n";
        $out .= "TX#: {$tx->id}\n";
        $out .= "Date: {$datePaid}\n";
        $out .= "Pay : " . strtoupper((string)$tx->payment_method) . "\n";
        $out .= $line;

        // ✅ NO CUSTOMER NAME/PHONE/EMAIL PRINTED

        // ITEMS
        $out .= "ITEMS\n";
        foreach ($items as $it) {
            $itemName = $this->resolveReceiptItemName($it);
            $out .= $this->wrapLine($itemName, $paperWidth);

            $left  = ((int)$it->quantity) . " x " . number_format((float)$it->price, 2);
            $right = number_format((float)$it->subtotal, 2);
            $out .= $this->lr($left, $right, $paperWidth) . "\n";

            $original = isset($it->original_price) ? (float) $it->original_price : (float) $it->price;
            $discountAmount = isset($it->discount_amount) ? (float) $it->discount_amount : max(0, $original - (float) $it->price);
            $hasDiscount = $discountAmount > 0.0001 || $original > ((float) $it->price + 0.0001);

            if ($hasDiscount) {
                $label = $this->resolveDiscountLabel($it);
                $detail = "  DISCOUNT: {$label} (orig " . number_format($original, 2) . ")";
                $out .= $this->wrapLine($detail, $paperWidth);
            }
        }

        $out .= $line;
        $out .= $this->lr("TOTAL", number_format((float)$tx->final_amount, 2), $paperWidth) . "\n";
        $out .= $line;

        $out .= "Cashier:\n";
        $out .= $this->wrapLine($cashierName, $paperWidth);
        $out .= $line;

        $out .= "\n" . $this->center("THANK YOU!", $paperWidth) . "\n";

        // SAVE
        $fileName = "receipt_tx_{$tx->id}.txt";
$path = "receipts/" . $fileName;

// ✅ Save to: storage/app/public/receipts
Storage::disk('public')->put($path, $out);

Log::info('Receipt generated successfully', [
    'tx_id' => $tx->id,
    'path' => storage_path('app/public/' . $path)
]);

return [
    'txt' => storage_path('app/public/' . $path),
];

    }

    private function lr(string $left, string $right, int $width): string
    {
        $left = rtrim($left);
        $right = ltrim($right);

        $space = $width - mb_strlen($left) - mb_strlen($right);
        if ($space < 1) {
            return $left . "\n" . str_repeat(' ', max(0, $width - mb_strlen($right))) . $right;
        }
        return $left . str_repeat(' ', $space) . $right;
    }

    private function center(string $text, int $width): string
    {
        $text = trim($text);
        $pad = max(0, intdiv($width - mb_strlen($text), 2));
        return str_repeat(' ', $pad) . $text;
    }

    private function wrapLine(string $text, int $width): string
    {
        $text = trim($text);
        if ($text === '') return "";
        return wordwrap($text, $width, "\n", true) . "\n";
    }

    private function resolveReceiptItemName(object $item): string
    {
        $source = strtolower((string) ($item->source ?? ''));
        $productId = (int) ($item->product_id ?? 0);

        if ($source === 'frames') {
            $row = DB::table('frames')->where('id', $productId)->select('brand', 'type')->first();
            if ($row) {
                $name = trim(((string) ($row->brand ?? '')) . ' - ' . ((string) ($row->type ?? '')), ' -');
                if ($name !== '') return $name;
            }
        } elseif ($source === 'lenses') {
            $row = DB::table('lenses')->where('id', $productId)->select('brand', 'type')->first();
            if ($row) {
                $name = trim(((string) ($row->brand ?? '')) . ' - ' . ((string) ($row->type ?? '')), ' -');
                if ($name !== '') return $name;
            }
        } elseif ($source === 'services') {
            $row = DB::table('services')->where('id', $productId)->select('service_name')->first();
            if ($row && !empty($row->service_name)) {
                return (string) $row->service_name;
            }
        }

        $fallback = trim((string) ($item->product_name ?? ''));
        return $fallback !== '' ? $fallback : ('Product #' . $productId);
    }

    private function resolveDiscountLabel(object $item): string
    {
        $label = trim((string) ($item->discount_label ?? ''));
        if ($label !== '') {
            return $label;
        }

        $type = strtolower((string) ($item->discount_type ?? ''));
        $value = isset($item->discount_value) ? (float) $item->discount_value : 0.0;

        if ($type === 'percent' && $value > 0) {
            return rtrim(rtrim(number_format($value, 2), '0'), '.') . '% OFF';
        }

        if ($type === 'fixed' && $value > 0) {
            return 'PHP ' . number_format($value, 2) . ' OFF';
        }

        return 'PRICE ADJUSTMENT';
    }
}
