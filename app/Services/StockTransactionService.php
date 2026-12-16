<?php

namespace App\Services;

use App\Enums\TransactionType;
use App\Exceptions\InsufficientStockException;
use App\Models\Item;
use App\Models\StockTransaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StockTransactionService
{
    public function createTransaction(array $data): StockTransaction
    {
        $idempotencyKey = $data['idempotency_key'] ?? Str::uuid()->toString();

        if (StockTransaction::where('idempotency_key', $idempotencyKey)->exists()) {
            return StockTransaction::where('idempotency_key', $idempotencyKey)->first();
        }

        return DB::transaction(function () use ($data, $idempotencyKey) {
            $item = Item::where('id', $data['item_id'])->lockForUpdate()->firstOrFail();

            $type = TransactionType::from($data['type']);
            $quantity = (int) $data['quantity'];

            if ($type->isIncoming() === false && $item->current_stock < $quantity) {
                throw new InsufficientStockException(
                    "Transaksi ditolak. Sisa stok {$item->name} saat ini hanya {$item->current_stock} {$item->unit}, tidak mencukupi untuk pengeluaran sebanyak {$quantity} {$item->unit}."
                );
            }

            $this->validateRunningBalance($item, $data, $quantity);

            $transaction = StockTransaction::create([
                'idempotency_key' => $idempotencyKey,
                'item_id' => $item->id,
                'user_id' => $data['user_id'],
                'type' => $type->value,
                'transaction_date' => $data['transaction_date'],
                'quantity' => $quantity,
                'party_name' => $data['party_name'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            if ($type->isIncoming()) {
                $item->increment('current_stock', $quantity);
            } else {
                $item->decrement('current_stock', $quantity);
            }

            return $transaction->fresh();
        });
    }

    private function validateRunningBalance(Item $item, array $data, int $quantity): void
    {
        $newDate = $data['transaction_date'];
        $newCreatedAt = now();
        $isIncoming = TransactionType::from($data['type'])->isIncoming();
        $delta = $isIncoming ? $quantity : -$quantity;

        $existing = $item->transactions()
            ->get()
            ->map(function ($tx) {
                return [
                    'date' => $tx->transaction_date,
                    'created_at' => $tx->created_at,
                    'id' => $tx->id,
                    'delta' => TransactionType::from($tx->type)->isIncoming() ? (int) $tx->quantity : -(int) $tx->quantity,
                ];
            });

        $entries = $existing->push([
            'date' => $newDate,
            'created_at' => $newCreatedAt,
            'id' => PHP_INT_MAX,
            'delta' => $delta,
        ])->sortBy(['date', 'created_at', 'id'])->values();

        $runningBalance = 0;

        foreach ($entries as $entry) {
            $runningBalance += $entry['delta'];
            if ($runningBalance < 0) {
                throw new InsufficientStockException(
                    "Transaksi ditolak. Pengaturan tanggal {$newDate} akan menyebabkan saldo stok {$item->name} menjadi negatif (kurang dari nol) pada tanggal tersebut atau setelahnya."
                );
            }
        }
    }
}
