<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

use App\Models\PosTransaction;
use App\Models\PosTransactionItem;
use App\Models\User;
use App\Providers\ReceiptGenerator;
use App\Support\StockMovementLogger;

class PosController extends Controller
{
    public function index()
    {
        $users = DB::table('users')->get();

        $frames = DB::table('frames')->get();
        $lenses = DB::table('lenses')->get();
        $services = DB::table('services')->get();

        $products = $frames->map(function ($item) {
            $pricing = $this->resolveLinePricing($item, 'frames');
            $item->category = 'frame';
            $item->name = $item->brand . ' - ' . $item->type;
            $item->source_table = 'frames';
            $item->original_price = $pricing['original_price'];
            $item->price = $pricing['unit_price'];
            $item->is_discounted = $pricing['discount_amount'] > 0;
            $item->discount_label = $pricing['discount_label'];
            return $item;
        })->merge(
            $lenses->map(function ($item) {
                $item->category = 'lens';
                $item->name = $item->brand . ' - ' . $item->type;
                $item->source_table = 'lenses';
                $item->original_price = (float) ($item->price ?? 0);
                $item->is_discounted = false;
                $item->discount_label = null;
                $item->price = $item->price ?? 0;
                return $item;
            })
        )->merge(
            $services->map(function ($item) {
                $item->category = 'service';
                $item->name = $item->service_name ?? 'Service';
                $item->source_table = 'services';
                $item->original_price = (float) ($item->price ?? 0);
                $item->is_discounted = false;
                $item->discount_label = null;
                $item->price = $item->price ?? 0;
                return $item;
            })
        );

        return view('admin.pos', compact('users', 'products'));
    }

    private function markScheduleCompleted(int $appointmentId, $paidAt = null): void
    {
        DB::table('schedule')
            ->where('id', $appointmentId)
            ->whereNotIn('status', ['declined', 'cancelled'])
            ->update([
                'payment_status' => 'paid',
                'paid_at'        => $paidAt ?? now(),
                'status'         => 'completed',
                'updated_at'     => now(),
            ]);
    }

    public function getProducts()
    {
        $products = DB::table('products')
            ->select('id', 'name', 'price', 'category')
            ->where('stock', '>', 0)
            ->get();

        return response()->json(['success' => true, 'data' => $products]);
    }

    /**
     * =========================
     * ✅ Helpers
     * =========================
     */

    private function allowedItemTables(): array
    {
        return ['frames', 'lenses', 'services', 'products'];
    }

    private function getStockColumn(string $table): ?string
    {
        if ($table === 'services') return null;

        $candidates = ['stock', 'qty', 'quantity', 'remaining_stock', 'available_stock'];

        foreach ($candidates as $col) {
            if (Schema::hasColumn($table, $col)) {
                return $col;
            }
        }
        return null;
    }

    private function resolvePrice(object $row, ?string $table = null): float
    {
        return (float) ($this->resolveLinePricing($row, $table)['unit_price'] ?? 0);
    }

    private function resolveLinePricing(object $row, ?string $table = null): array
    {
        $basePrice = isset($row->price) ? (float) $row->price : 0.0;
        $finalPrice = $basePrice;
        $discountType = 'none';
        $discountValue = 0.0;
        $discountLabel = null;

        if ($table === 'frames' && $this->isFrameDiscountActive($row)) {
            $discountType = strtolower((string) ($row->discount_type ?? 'none'));
            $discountValue = (float) ($row->discount_value ?? 0);

            if ($discountType === 'percent') {
                $finalPrice = max(0, $basePrice - ($basePrice * ($discountValue / 100)));
            } elseif ($discountType === 'fixed') {
                $finalPrice = max(0, $basePrice - $discountValue);
            }

            if ($finalPrice < $basePrice) {
                $discountLabel = $this->formatFrameDiscountLabel($discountType, $discountValue);
            } else {
                $discountType = 'none';
                $discountValue = 0.0;
            }
        }

        $discountAmount = max(0, $basePrice - $finalPrice);

        return [
            'unit_price' => $finalPrice,
            'original_price' => $basePrice,
            'discount_amount' => $discountAmount,
            'discount_type' => $discountType,
            'discount_value' => $discountValue,
            'discount_label' => $discountAmount > 0 ? $discountLabel : null,
        ];
    }

    private function isFrameDiscountActive(object $row): bool
    {
        $type = strtolower((string) ($row->discount_type ?? 'none'));
        $value = (float) ($row->discount_value ?? 0);
        $startRaw = $row->discount_start_at ?? null;
        $endRaw = $row->discount_end_at ?? null;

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

    private function formatFrameDiscountLabel(string $type, float $value): ?string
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

    private function resolveName(string $table, object $row): string
    {
        if ($table === 'services') return (string)($row->service_name ?? 'Service');
        if (isset($row->name)) return (string)$row->name;

        $brand = (string)($row->brand ?? '');
        $type  = (string)($row->type ?? '');
        $combo = trim($brand . ' - ' . $type, ' -');
        return $combo !== '' ? $combo : 'Item';
    }

    private function posItemsHasSourceColumn(): bool
    {
        static $hasSourceColumn = null;
        if ($hasSourceColumn === null) {
            $hasSourceColumn = Schema::hasColumn('pos_transaction_items', 'source');
        }
        return $hasSourceColumn;
    }

    private function posItemDiscountColumns(): array
    {
        static $cols = null;
        if ($cols === null) {
            $cols = [
                'original_price' => Schema::hasColumn('pos_transaction_items', 'original_price'),
                'discount_amount' => Schema::hasColumn('pos_transaction_items', 'discount_amount'),
                'discount_type' => Schema::hasColumn('pos_transaction_items', 'discount_type'),
                'discount_value' => Schema::hasColumn('pos_transaction_items', 'discount_value'),
                'discount_label' => Schema::hasColumn('pos_transaction_items', 'discount_label'),
            ];
        }
        return $cols;
    }

    private function buildPosItemPayload(
        int $txId,
        int $productId,
        int $qty,
        float $price,
        float $subtotal,
        string $source,
        array $pricing = []
    ): array {
        $payload = [
            'pos_transaction_id' => $txId,
            'product_id' => $productId,
            'quantity' => $qty,
            'price' => $price,
            'subtotal' => $subtotal,
        ];

        if ($this->posItemsHasSourceColumn()) {
            $payload['source'] = $source;
        }

        $cols = $this->posItemDiscountColumns();
        if ($cols['original_price']) {
            $payload['original_price'] = $pricing['original_price'] ?? $price;
        }
        if ($cols['discount_amount']) {
            $payload['discount_amount'] = $pricing['discount_amount'] ?? 0;
        }
        if ($cols['discount_type']) {
            $payload['discount_type'] = $pricing['discount_type'] ?? 'none';
        }
        if ($cols['discount_value']) {
            $payload['discount_value'] = $pricing['discount_value'] ?? 0;
        }
        if ($cols['discount_label']) {
            $payload['discount_label'] = $pricing['discount_label'] ?? null;
        }

        return $payload;
    }

    private function resolveLegacyItemSource(int $productId, float $price): string
    {
        $fallback = null;
        foreach (['frames', 'lenses', 'products', 'services'] as $table) {
            $row = DB::table($table)->where('id', $productId)->first();
            if (!$row) {
                continue;
            }

            if ($fallback === null) {
                $fallback = $table;
            }

            if (isset($row->price) && abs((float) $row->price - $price) < 0.01) {
                return $table;
            }
        }

        return $fallback ?? 'products';
    }

    private function resolvePosItemSource(PosTransactionItem $item): string
    {
        if ($this->posItemsHasSourceColumn()) {
            $source = strtolower((string) ($item->source ?? ''));
            if (in_array($source, $this->allowedItemTables(), true)) {
                return $source;
            }
        }

        return $this->resolveLegacyItemSource((int) $item->product_id, (float) $item->price);
    }

    private function decrementStockForTableRow(string $table, int $productId, int $qty, array $context = []): void
    {
        $stockCol = $this->getStockColumn($table);
        if (!$stockCol) {
            return;
        }

        $row = DB::table($table)->where('id', $productId)->lockForUpdate()->first();
        if (!$row) {
            throw new \Exception("Item not found in {$table} (ID {$productId}).");
        }

        $before = (int) ($row->{$stockCol} ?? 0);
        if ($before < $qty) {
            throw new \Exception("Insufficient stock for item #{$productId} in {$table}.");
        }

        $after = $before - $qty;
        DB::table($table)->where('id', $productId)->update([$stockCol => $after]);

        StockMovementLogger::log([
            'source_table' => $table,
            'item_id' => $productId,
            'item_name' => StockMovementLogger::itemLabel($table, $row, $productId),
            'movement_type' => 'out',
            'quantity' => $qty,
            'quantity_before' => $before,
            'quantity_after' => $after,
            'reason' => $context['reason'] ?? 'POS stock deduction',
            'reference_type' => $context['reference_type'] ?? 'pos_transaction',
            'reference_id' => $context['reference_id'] ?? null,
            'performed_by' => $context['performed_by'] ?? auth()->id(),
            'meta' => $context['meta'] ?? null,
        ]);
    }

    private function decrementInventoryForTransaction(PosTransaction $tx, ?string $paymentMethod = null): void
    {
        $items = PosTransactionItem::where('pos_transaction_id', $tx->id)->get();
        $method = strtolower((string) ($paymentMethod ?: $tx->payment_method ?: 'cash'));

        foreach ($items as $item) {
            $sourceTable = $this->resolvePosItemSource($item);
            $this->decrementStockForTableRow(
                $sourceTable,
                (int) $item->product_id,
                (int) $item->quantity,
                [
                    'reason' => 'POS pending payment completed (' . $method . ')',
                    'reference_type' => 'pos_transaction',
                    'reference_id' => (string) $tx->id,
                    'performed_by' => auth()->id(),
                    'meta' => [
                        'flow' => 'pending_to_paid',
                        'payment_method' => $method,
                    ],
                ]
            );
        }
    }

    private function resolveCheckoutMethod(Request $request): string
    {
        $finalAmount = (float) $request->input('final_amount', 0);
        if ($finalAmount <= 0.00001) {
            return 'free';
        }

        return ($request->payment_method === 'qrph') ? 'qrph' : 'cash';
    }

    /**
     * ✅ Appointment checkout
     * - CASH: normal redirect + receipt
     * - QRPH: create pending tx + items, return JSON {pos_transaction_id}
     */
    public function appointmentCheckout(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $appointment = DB::table('schedule')->where('id', $id)->first();
            if (!$appointment) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Appointment not found.');
            }

            $method = $this->resolveCheckoutMethod($request);
            $isInstantSettlement = $method !== 'qrph';

            // ✅ Normalize user_id (handles "", "__walkin__", null)
            $rawUserId = $request->input('user_id');
            $userId = (is_numeric($rawUserId) && (int)$rawUserId > 0) ? (int)$rawUserId : null;

            // ✅ Basic validations
            $request->validate([
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|integer',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.source' => 'required|string|in:frames,lenses,services,products',

                'total_amount' => 'required|numeric|min:0',
                'final_amount' => 'required|numeric|min:0',
                'discount' => 'nullable|numeric|min:0',

                'customer_name' => 'nullable|string|max:255',
                'customer_phone' => 'nullable|string|max:50',
                'customer_email' => 'nullable|email|max:255',
            ]);

            /**
             * ✅ Appointment member overrides selection
             */
            if (!empty($appointment->member_id)) {
                $userId = (int) $appointment->member_id;
            }

            // ✅ If userId exists, force-fill customer info from users table
            if ($userId) {
                $user = User::find($userId);
                if (!$user) {
                    throw new \Exception("Selected user not found.");
                }
                $customerName  = $user->name;
                $customerPhone = $user->contact_number ?? null;
                $customerEmail = $user->email ?? null;
            } else {
                // ✅ Walk-in: require name
                $customerName = $appointment->client_name ?? $request->input('customer_name');
                $customerPhone = $appointment->phone_number ?? $request->input('customer_phone');
                $customerEmail = $appointment->email ?? $request->input('customer_email');

                if (!$customerName) {
                    throw new \Exception("Customer name is required for walk-in.");
                }
            }

            // ✅ Prevent duplicate tx for appointment
            $existing = PosTransaction::where('appointment_id', $id)->latest('id')->first();
            if ($existing) {
                if ($isInstantSettlement) {
                    if ($existing->payment_status !== 'paid') {
                        $this->decrementInventoryForTransaction($existing, $method);
                    }

                    $existing->update([
                        'user_id'         => $userId,
                        'customer_name'   => $existing->customer_name ?: $customerName,
                        'customer_phone'  => $existing->customer_phone ?: $customerPhone,
                        'customer_email'  => $existing->customer_email ?: $customerEmail,
                        'payment_method'  => $method,
                        'payment_status'  => 'paid',
                        'paid_at'         => now(),
                        'total_amount'    => $request->total_amount,
                        'discount'        => $request->discount ?? 0,
                        'final_amount'    => $request->final_amount,
                    ]);

                    $this->markScheduleCompleted($id, $existing->paid_at);
                    DB::commit();

                    (new ReceiptGenerator())->generateAndStore($existing);
                    if ($request->expectsJson()) {
                        return response()->json([
                            'success' => true,
                            'message' => $method === 'free'
                                ? 'Free checkout completed (existing transaction updated).'
                                : 'Cash payment completed (existing transaction updated).',
                            'pos_transaction_id' => $existing->id,
                        ]);
                    }
                    return redirect()->back()
                        ->with('success', $method === 'free'
                            ? 'Free checkout completed (existing transaction updated).'
                            : 'Cash payment completed (existing transaction updated).')
                        ->with('receipt_tx_id', $existing->id);
                }

                DB::rollBack();
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => 'This appointment already has a POS transaction.'], 422)
                    : redirect()->back()->with('error', 'This appointment already has a POS transaction.');
            }

            // ✅ Create new tx
            $tx = PosTransaction::create([
                'appointment_id'  => $id,
                'user_id'         => $userId,
                'customer_name'   => $customerName,
                'customer_phone'  => $customerPhone,
                'customer_email'  => $customerEmail,
                'total_amount'    => $request->total_amount,
                'discount'        => $request->discount ?? 0,
                'final_amount'    => $request->final_amount,
                'payment_method'  => $method,
                'payment_status'  => $isInstantSettlement ? 'paid' : 'pending_payment',
                'paid_at'         => $isInstantSettlement ? now() : null,
            ]);

            $allowedTables = $this->allowedItemTables();

            foreach ($request->items as $item) {
                $table = $item['source'] ?? 'products';
                if (!in_array($table, $allowedTables, true)) {
                    throw new \Exception("Invalid item source: {$table}");
                }

                $productId = (int) $item['product_id'];
                $qty = (int) $item['quantity'];

                $row = DB::table($table)->where('id', $productId)->first();
                if (!$row) throw new \Exception("Item not found in {$table} (ID {$productId}).");

                $pricing = $this->resolveLinePricing($row, $table);
                $price = (float) $pricing['unit_price'];
                $name  = $this->resolveName($table, $row);

                $stockCol = $this->getStockColumn($table);
                if ($stockCol) {
                    $stock = (int) ($row->{$stockCol} ?? 0);
                    if ($stock < $qty) throw new \Exception("Insufficient stock for {$name}.");
                }

                PosTransactionItem::create($this->buildPosItemPayload(
                    $tx->id,
                    $productId,
                    $qty,
                    $price,
                    $price * $qty,
                    $table,
                    $pricing
                ));

                if ($isInstantSettlement && $stockCol) {
                    $this->decrementStockForTableRow($table, $productId, $qty, [
                        'reason' => 'POS ' . $method . ' sale (appointment)',
                        'reference_type' => 'pos_transaction',
                        'reference_id' => (string) $tx->id,
                        'performed_by' => auth()->id(),
                        'meta' => [
                            'appointment_id' => (int) $id,
                            'payment_method' => $method,
                        ],
                    ]);
                }
            }

            if ($isInstantSettlement) {
                $this->markScheduleCompleted($id, $tx->paid_at);
            }

            DB::commit();

            if (!$isInstantSettlement) {
                return response()->json([
                    'success' => true,
                    'pos_transaction_id' => $tx->id,
                ]);
            }

            (new ReceiptGenerator())->generateAndStore($tx);
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Transaction completed successfully.',
                    'pos_transaction_id' => $tx->id,
                ]);
            }
            return redirect()->back()
                ->with('success', 'Transaction completed successfully.')
                ->with('receipt_tx_id', $tx->id);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('appointmentCheckout error', [
                'err' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $e->getMessage()], 422)
                : redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * ✅ Walk-in POS store
     * - CASH: redirect + receipt
     * - QRPH: create pending tx + items, return JSON {pos_transaction_id}
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $method = $this->resolveCheckoutMethod($request);
            $isInstantSettlement = $method !== 'qrph';

            // ✅ Normalize user_id (handles "", "__walkin__", null)
            $rawUserId = $request->input('user_id');
            $userId = (is_numeric($rawUserId) && (int)$rawUserId > 0) ? (int)$rawUserId : null;

            $request->validate([
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|integer',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.source' => 'required|string|in:frames,lenses,services,products',

                'total_amount' => 'required|numeric|min:0',
                'final_amount' => 'required|numeric|min:0',
                'discount' => 'nullable|numeric|min:0',

                'customer_name' => 'nullable|string|max:255',
                'customer_phone' => 'nullable|string|max:50',
                'customer_email' => 'nullable|email|max:255',
            ]);

            // ✅ If userId exists, force-fill customer info from users table
            if ($userId) {
                $user = User::find($userId);
                if (!$user) {
                    throw new \Exception("Selected user not found.");
                }
                $customerName  = $user->name;
                $customerPhone = $user->contact_number ?? null;
                $customerEmail = $user->email ?? null;
            } else {
                $customerName  = $request->input('customer_name');
                $customerPhone = $request->input('customer_phone');
                $customerEmail = $request->input('customer_email');

                if (!$customerName) {
                    throw new \Exception("Customer name is required for walk-in.");
                }
            }

            $tx = PosTransaction::create([
                'appointment_id'  => null,
                'user_id'         => $userId,
                'customer_name'   => $customerName,
                'customer_phone'  => $customerPhone,
                'customer_email'  => $customerEmail,
                'total_amount'    => $request->total_amount,
                'discount'        => $request->discount ?? 0,
                'final_amount'    => $request->final_amount,
                'payment_method'  => $method,
                'payment_status'  => $isInstantSettlement ? 'paid' : 'pending_payment',
                'paid_at'         => $isInstantSettlement ? now() : null,
            ]);

            $allowedTables = $this->allowedItemTables();

            foreach ($request->items as $item) {
                $table = $item['source'] ?? 'products';
                if (!in_array($table, $allowedTables, true)) {
                    throw new \Exception("Invalid item source: {$table}");
                }

                $productId = (int) $item['product_id'];
                $qty = (int) $item['quantity'];

                $row = DB::table($table)->where('id', $productId)->first();
                if (!$row) throw new \Exception("Item not found in {$table} (ID {$productId}).");

                $pricing = $this->resolveLinePricing($row, $table);
                $price = (float) $pricing['unit_price'];
                $name  = $this->resolveName($table, $row);

                $stockCol = $this->getStockColumn($table);
                if ($stockCol) {
                    $stock = (int) ($row->{$stockCol} ?? 0);
                    if ($stock < $qty) throw new \Exception("Insufficient stock for {$name}.");
                }

                PosTransactionItem::create($this->buildPosItemPayload(
                    $tx->id,
                    $productId,
                    $qty,
                    $price,
                    $price * $qty,
                    $table,
                    $pricing
                ));

                if ($isInstantSettlement && $stockCol) {
                    $this->decrementStockForTableRow($table, $productId, $qty, [
                        'reason' => 'POS ' . $method . ' sale (walk-in)',
                        'reference_type' => 'pos_transaction',
                        'reference_id' => (string) $tx->id,
                        'performed_by' => auth()->id(),
                        'meta' => [
                            'appointment_id' => null,
                            'payment_method' => $method,
                        ],
                    ]);
                }
            }

            DB::commit();

            if (!$isInstantSettlement) {
                return response()->json([
                    'success' => true,
                    'pos_transaction_id' => $tx->id,
                ]);
            }

            (new ReceiptGenerator())->generateAndStore($tx);
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Transaction recorded successfully!',
                    'pos_transaction_id' => $tx->id,
                ]);
            }
            return redirect()->back()
                ->with('success', 'Transaction recorded successfully!')
                ->with('receipt_tx_id', $tx->id);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('store error', [
                'err' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $e->getMessage()], 422)
                : redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * ✅ QRPH creator
     * Supports BOTH:
     * A) {pos_transaction_id} (2-step flow)
     * B) full payload w/ items/customer (1-step flow) -> creates tx then generates QR
     */
    public function createQrph(Request $request)
    {
        DB::beginTransaction();

        try {
            $request->validate([
                'pos_transaction_id' => 'nullable|integer|exists:pos_transactions,id',

                'appointment_id' => 'nullable|integer|exists:schedule,id',
                'user_id' => 'nullable',

                'customer_name'  => 'nullable|string|max:255',
                'customer_phone' => 'nullable|string|max:50',
                'customer_email' => 'nullable|email|max:255',

                'discount_percent' => 'nullable|numeric|min:0|max:100',

                'items' => 'nullable|array|min:1',
                'items.*.product_id' => 'required_with:items|integer',
                'items.*.quantity' => 'required_with:items|integer|min:1',
                'items.*.source' => 'required_with:items|string|in:frames,lenses,services,products',
            ]);

            $secretKey = config('services.paymongo.secret'); // ✅ matches your services.php
            if (!$secretKey) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'PayMongo secret not configured.'], 500);
            }

            // normalize user id
            $rawUserId = $request->input('user_id');
            $userId = (is_numeric($rawUserId) && (int)$rawUserId > 0) ? (int)$rawUserId : null;

            $tx = null;

            // A) existing tx
            if ($request->filled('pos_transaction_id')) {
                $tx = PosTransaction::findOrFail((int) $request->pos_transaction_id);
            } else {
                // B) create tx from payload
                if (!$request->filled('items')) {
                    throw new \Exception("items is required when pos_transaction_id is not present.");
                }

                $appointmentId = $request->filled('appointment_id') ? (int)$request->appointment_id : null;

                if ($userId) {
                    $user = User::find($userId);
                    if (!$user) throw new \Exception("Selected user not found.");
                    $customerName = $user->name;
                    $customerPhone = $user->contact_number ?? null;
                    $customerEmail = $user->email ?? null;
                } else {
                    $customerName = $request->input('customer_name');
                    $customerPhone = $request->input('customer_phone');
                    $customerEmail = $request->input('customer_email');
                    if (!$customerName) throw new \Exception("Customer name is required for walk-in.");
                }

                // compute totals from items
                $subtotal = 0.0;
                $lineItems = [];
                foreach ($request->items as $it) {
                    $table = $it['source'];
                    $productId = (int)$it['product_id'];
                    $qty = (int)$it['quantity'];

                    $row = DB::table($table)->where('id', $productId)->first();
                    if (!$row) throw new \Exception("Item not found in {$table} (ID {$productId}).");

                    $pricing = $this->resolveLinePricing($row, $table);
                    $price = (float) $pricing['unit_price'];
                    $lineSubtotal = $price * $qty;
                    $subtotal += $lineSubtotal;

                    $lineItems[] = [
                        'source' => $table,
                        'product_id' => $productId,
                        'quantity' => $qty,
                        'price' => $price,
                        'subtotal' => $lineSubtotal,
                        'pricing' => $pricing,
                    ];
                }

                $discountPercent = (float)($request->discount_percent ?? 0);
                $discountAmount = $subtotal * ($discountPercent / 100);
                $finalAmount = max(0, $subtotal - $discountAmount);

                $tx = PosTransaction::create([
                    'appointment_id'  => $appointmentId,
                    'user_id'         => $userId,
                    'customer_name'   => $customerName,
                    'customer_phone'  => $customerPhone,
                    'customer_email'  => $customerEmail,
                    'total_amount'    => number_format($subtotal, 2, '.', ''),
                    'discount'        => number_format($discountAmount, 2, '.', ''),
                    'final_amount'    => number_format($finalAmount, 2, '.', ''),
                    'payment_method'  => 'qrph',
                    'payment_status'  => 'pending_payment',
                    'paid_at'         => null,
                ]);

                foreach ($lineItems as $li) {
                    PosTransactionItem::create($this->buildPosItemPayload(
                        $tx->id,
                        (int) $li['product_id'],
                        (int) $li['quantity'],
                        (float) $li['price'],
                        (float) $li['subtotal'],
                        (string) ($li['source'] ?? 'products'),
                        (array) ($li['pricing'] ?? [])
                    ));
                }
            }

            if ((float) $tx->final_amount <= 0.00001) {
                throw new \Exception("This checkout total is zero. QRPH is not needed for free transactions.");
            }

            // Create PayMongo payment intent
          $finalAmount = (float)$tx->final_amount; // keep for display/record
$amount = 100; // ALWAYS ₱1.00 (test)


            $piRes = Http::withBasicAuth($secretKey, '')
                ->acceptJson()
                ->post('https://api.paymongo.com/v1/payment_intents', [
                    'data' => [
                        'attributes' => [
                            'amount' => $amount,
                            'currency' => 'PHP',
                            'payment_method_allowed' => ['qrph'],
                            'description' => 'POS Transaction #' . $tx->id,
                            'metadata' => [
                                'pos_transaction_id' => (string) $tx->id,
                                'appointment_id' => (string) ($tx->appointment_id ?? ''),
                            ],
                        ],
                    ],
                ]);

            if (!$piRes->successful()) {
                throw new \Exception("Payment intent create failed.");
            }
            $paymentIntentId = data_get($piRes->json(), 'data.id');

            // Create PM
            $pmRes = Http::withBasicAuth($secretKey, '')
                ->acceptJson()
                ->post('https://api.paymongo.com/v1/payment_methods', [
                    'data' => [
                        'attributes' => [
                            'type' => 'qrph',
                            'billing' => [
                                'name' => $tx->customer_name ?? 'Walk-in',
                                'email' => $tx->customer_email ?? 'walkin@example.com',
                                'phone' => $tx->customer_phone ?? null,
                            ],
                        ],
                    ],
                ]);

            if (!$pmRes->successful()) {
                throw new \Exception("Payment method create failed.");
            }
            $paymentMethodId = data_get($pmRes->json(), 'data.id');

            // Attach => QR data
            $attachRes = Http::withBasicAuth($secretKey, '')
                ->acceptJson()
                ->post("https://api.paymongo.com/v1/payment_intents/{$paymentIntentId}/attach", [
                    'data' => [
                        'attributes' => [
                            'payment_method' => $paymentMethodId,
                            'return_url' => url('/admin/pos'),
                        ],
                    ],
                ]);

            if (!$attachRes->successful()) {
                throw new \Exception("Attach failed.");
            }

            $attached = data_get($attachRes->json(), 'data');
            $nextAction = data_get($attached, 'attributes.next_action');

           $qrImage =
    data_get($nextAction, 'code.image_url')
    ?? data_get($nextAction, 'display_qr_code.image_url')
    ?? null;

Log::info('QRPH next_action structure', [
    'next_action' => $nextAction
]);
            $expiresAt = data_get($attached, 'attributes.payment_method_options.qrph.expires_at')
                ?? data_get($nextAction, 'expires_at');

            $reference = data_get($attached, 'attributes.payment_method_options.qrph.reference_number');

            $tx->update([
                'paymongo_payment_intent_id' => $paymentIntentId,
                'reference_code' => $reference ?? $tx->reference_code,
                'qr_expires_at' => $expiresAt ?? $tx->qr_expires_at,
                'payment_method' => 'qrph',
                'payment_status' => 'pending_payment',
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'pos_transaction_id' => $tx->id,
                'reference_code' => $reference,
                'amount' => $finalAmount,
                'expires_at' => $expiresAt,
                'qr_image' => $qrImage,
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('createQrph error', [
                'err' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function txStatus($id)
{
    $tx = PosTransaction::findOrFail($id);

    return response()->json([
        'payment_status' => $tx->payment_status,
        'paid_at' => $tx->paid_at,
        'reference_code' => $tx->reference_code,
    ])->header('Cache-Control', 'no-store');
}


}
