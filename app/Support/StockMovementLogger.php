<?php

namespace App\Support;

use App\Models\StockMovement;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class StockMovementLogger
{
    public static function itemLabel(string $table, ?object $row, int $itemId): string
    {
        if ($row) {
            if ($table === 'services') {
                $name = trim((string) ($row->service_name ?? ''));
                if ($name !== '') {
                    return $name;
                }
            }

            $brand = trim((string) ($row->brand ?? ''));
            $type = trim((string) ($row->type ?? ''));
            $combined = trim($brand . ' - ' . $type, ' -');
            if ($combined !== '') {
                return $combined;
            }

            $name = trim((string) ($row->name ?? ''));
            if ($name !== '') {
                return $name;
            }
        }

        return strtoupper($table) . ' #' . $itemId;
    }

    public static function log(array $data): void
    {
        try {
            if (!Schema::hasTable('stock_movements')) {
                return;
            }

            StockMovement::create([
                'source_table' => $data['source_table'] ?? 'products',
                'item_id' => (int) ($data['item_id'] ?? 0),
                'item_name' => $data['item_name'] ?? 'Unknown Item',
                'movement_type' => $data['movement_type'] ?? 'out',
                'quantity' => max(0, (int) ($data['quantity'] ?? 0)),
                'quantity_before' => array_key_exists('quantity_before', $data) ? (int) $data['quantity_before'] : null,
                'quantity_after' => array_key_exists('quantity_after', $data) ? (int) $data['quantity_after'] : null,
                'reason' => $data['reason'] ?? null,
                'reference_type' => $data['reference_type'] ?? null,
                'reference_id' => isset($data['reference_id']) ? (string) $data['reference_id'] : null,
                'performed_by' => $data['performed_by'] ?? null,
                'meta' => $data['meta'] ?? null,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Stock movement log skipped', [
                'error' => $e->getMessage(),
                'payload' => $data,
            ]);
        }
    }
}

