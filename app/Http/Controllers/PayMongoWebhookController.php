<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\ReceiptController;
use App\Models\PosTransaction;
use App\Models\PosTransactionItem;
use App\Models\User;
use App\Support\StockMovementLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class PayMongoWebhookController extends Controller
{
    private function posItemsHasSourceColumn(): bool
    {
        static $hasSourceColumn = null;

        if ($hasSourceColumn === null) {
            $hasSourceColumn = Schema::hasColumn('pos_transaction_items', 'source');
        }

        return $hasSourceColumn;
    }

    private function detectLegacySource(int $productId, float $price): string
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

    private function resolveStockColumn(string $table): ?string
    {
        if ($table === 'services') {
            return null;
        }

        foreach (['stock', 'qty', 'quantity', 'remaining_stock', 'available_stock'] as $col) {
            if (Schema::hasColumn($table, $col)) {
                return $col;
            }
        }

        return null;
    }

    private function resolveItemSource(PosTransactionItem $item): string
    {
        if ($this->posItemsHasSourceColumn()) {
            $source = strtolower((string) ($item->source ?? ''));
            if (in_array($source, ['frames', 'lenses', 'services', 'products'], true)) {
                return $source;
            }
        }

        return $this->detectLegacySource((int) $item->product_id, (float) $item->price);
    }

    private function decrementInventoryForTransaction(PosTransaction $tx): void
    {
        $items = PosTransactionItem::where('pos_transaction_id', $tx->id)->get();

        foreach ($items as $item) {
            $source = $this->resolveItemSource($item);
            $stockCol = $this->resolveStockColumn($source);
            if (!$stockCol) {
                continue;
            }

            $row = DB::table($source)->where('id', $item->product_id)->lockForUpdate()->first();
            if (!$row) {
                Log::warning('Webhook stock deduction skipped: item not found', [
                    'tx_id' => $tx->id,
                    'source' => $source,
                    'product_id' => $item->product_id,
                ]);
                continue;
            }

            $current = (int) ($row->{$stockCol} ?? 0);
            $qty = (int) $item->quantity;

            if ($current < $qty) {
                Log::warning('Webhook stock deduction quantity exceeds current stock', [
                    'tx_id' => $tx->id,
                    'source' => $source,
                    'product_id' => $item->product_id,
                    'current_stock' => $current,
                    'qty' => $qty,
                ]);
                DB::table($source)->where('id', $item->product_id)->update([$stockCol => 0]);

                if ($current > 0) {
                    StockMovementLogger::log([
                        'source_table' => $source,
                        'item_id' => (int) $item->product_id,
                        'item_name' => StockMovementLogger::itemLabel($source, $row, (int) $item->product_id),
                        'movement_type' => 'out',
                        'quantity' => $current,
                        'quantity_before' => $current,
                        'quantity_after' => 0,
                        'reason' => 'QRPH payment confirmed (webhook)',
                        'reference_type' => 'pos_transaction',
                        'reference_id' => (string) $tx->id,
                        'performed_by' => null,
                        'meta' => [
                            'payment_method' => 'qrph',
                            'event' => 'payment.paid',
                            'qty_requested' => $qty,
                        ],
                    ]);
                }

                continue;
            }

            DB::table($source)->where('id', $item->product_id)->decrement($stockCol, $qty);

            StockMovementLogger::log([
                'source_table' => $source,
                'item_id' => (int) $item->product_id,
                'item_name' => StockMovementLogger::itemLabel($source, $row, (int) $item->product_id),
                'movement_type' => 'out',
                'quantity' => $qty,
                'quantity_before' => $current,
                'quantity_after' => max(0, $current - $qty),
                'reason' => 'QRPH payment confirmed (webhook)',
                'reference_type' => 'pos_transaction',
                'reference_id' => (string) $tx->id,
                'performed_by' => null,
                'meta' => [
                    'payment_method' => 'qrph',
                    'event' => 'payment.paid',
                ],
            ]);
        }
    }

    public function handleWebhook(Request $request)
    {
        Log::info('PayMongo webhook received', [
            'content_length' => strlen((string) $request->getContent()),
        ]);

        $webhookSecret = config('services.paymongo.webhook_secret') ?: env('PAYMONGO_WEBHOOK_SECRET');
        $signatureHeader = $request->header('Paymongo-Signature');

        if (!$webhookSecret || !$signatureHeader) {
            Log::error('PayMongo webhook: missing secret or signature header');
            return response('Missing signature/secret', 400);
        }

        $payload = $request->getContent();
        $parts = collect(explode(',', strtolower($signatureHeader)))
            ->map(fn ($p) => trim($p))
            ->mapWithKeys(function ($p) {
                [$k, $v] = array_pad(explode('=', $p, 2), 2, null);
                return [$k => $v];
            });

        $timestamp = $parts->get('t');
        $signature = $parts->get('te') ?: $parts->get('v1');

        if (!$timestamp || !$signature) {
            Log::error('PayMongo webhook: invalid signature header format', ['header' => $signatureHeader]);
            return response('Invalid signature header', 400);
        }

        $signedPayload = $timestamp . '.' . $payload;
        $computed = hash_hmac('sha256', $signedPayload, $webhookSecret);

        if (!hash_equals($computed, $signature)) {
            Log::error('PayMongo webhook: signature mismatch');
            return response('Invalid signature', 401);
        }

        $eventType = $request->input('data.attributes.type') ?? $request->input('type');
        $eventData = $request->input('data.attributes.data', []);
        $rootData = $request->input('data', []);

        $paymentIntentId = data_get($eventData, 'attributes.payment_intent_id')
            ?? data_get($eventData, 'attributes.source.id')
            ?? data_get($rootData, 'attributes.payment_intent_id')
            ?? data_get($rootData, 'id');

        $paymentId = data_get($eventData, 'id')
            ?? data_get($rootData, 'id');

        Log::info('PAYMONGO WEBHOOK DATA', [
            'event_type' => $eventType,
            'payment_intent_id' => $paymentIntentId,
            'payment_id' => $paymentId,
            'full_data_keys' => array_keys($request->all()),
        ]);

        if (!$paymentIntentId) {
            Log::info('No paymentIntentId found in webhook data', [
                'event_type' => $eventType,
                'event_data_keys' => is_array($eventData) ? array_keys($eventData) : [],
            ]);
            return response('ok', 200);
        }

        $tx = PosTransaction::where('paymongo_payment_intent_id', $paymentIntentId)->first();

        if (!$tx) {
            Log::warning('PayMongo webhook: no POS tx for payment_intent_id', [
                'payment_intent_id' => $paymentIntentId,
                'event' => $eventType,
            ]);
            return response('ok', 200);
        }

        $user = $tx->user_id ? User::find($tx->user_id) : null;
        if ($user) {
            $tx->update([
                'customer_name' => $tx->customer_name ?: $user->name,
                'customer_email' => $tx->customer_email ?: $user->email,
                'customer_phone' => $tx->customer_phone ?: ($user->contact_number ?? null),
            ]);
        }

        if ($eventType === 'payment.paid') {
            if ($tx->payment_status !== 'paid') {
                Log::info('Payment paid event received. Updating transaction.', ['transactionId' => $tx->id]);

                DB::transaction(function () use ($tx, $paymentId) {
                    $tx->update([
                        'payment_status' => 'paid',
                        'paymongo_payment_id' => $paymentId,
                        'paid_at' => now(),
                    ]);

                    $this->decrementInventoryForTransaction($tx);
                });

                app(ReceiptController::class)->generateAndStore($tx);
                Log::info('Payment status updated to paid for transaction', ['transactionId' => $tx->id]);
            }
        } elseif ($eventType === 'payment.failed') {
            if ($tx->payment_status !== 'failed') {
                Log::info('Payment failed event received. Updating transaction to failed.', ['transactionId' => $tx->id]);
                $tx->update(['payment_status' => 'failed']);
            }
        } elseif ($eventType === 'qrph.expired') {
            if ($tx->payment_status !== 'expired') {
                Log::info('QR expired event received. Updating transaction to expired.', ['transactionId' => $tx->id]);
                $tx->update(['payment_status' => 'expired']);
            }
        } elseif ($eventType === 'consume_qr') {
            Log::info('Handling consume_qr event', ['transaction_id' => $tx->id]);
            app(ReceiptController::class)->generateAndStore($tx);
        }

        return response('ok', 200);
    }
}
