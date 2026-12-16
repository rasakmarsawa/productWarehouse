<?php

namespace App\Services;

use App\Models\Item;
use App\Models\StockTransaction;
use App\Enums\TransactionType;

class MonthlyRecapService
{
    public function recap(int $month, int $year): \Illuminate\Support\Collection
    {
        $start = \Carbon\Carbon::create($year, $month, 1)->startOfDay();
        $end = \Carbon\Carbon::create($year, $month, 1)->endOfMonth()->endOfDay();

        $items = Item::orderBy('code')->get();

        return $items->map(function (Item $item) use ($start, $end) {
            $incomingTypes = [TransactionType::IN->value, TransactionType::CORRECTION_IN->value];
            $outgoingTypes = [TransactionType::OUT->value, TransactionType::CORRECTION_OUT->value];

            $openingBalance = StockTransaction::where('item_id', $item->id)
                ->whereIn('type', $incomingTypes)
                ->where('transaction_date', '<', $start->format('Y-m-d'))
                ->sum('quantity')
                -
                StockTransaction::where('item_id', $item->id)
                ->whereIn('type', $outgoingTypes)
                ->where('transaction_date', '<', $start->format('Y-m-d'))
                ->sum('quantity');

            $totalIn = StockTransaction::where('item_id', $item->id)
                ->whereIn('type', $incomingTypes)
                ->whereBetween('transaction_date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
                ->sum('quantity');

            $totalOut = StockTransaction::where('item_id', $item->id)
                ->whereIn('type', $outgoingTypes)
                ->whereBetween('transaction_date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
                ->sum('quantity');

            $closingBalance = $openingBalance + $totalIn - $totalOut;

            return (object) [
                'item' => $item,
                'code' => $item->code,
                'name' => $item->name,
                'unit' => $item->unit,
                'opening_balance' => (int) $openingBalance,
                'total_in' => (int) $totalIn,
                'total_out' => (int) $totalOut,
                'closing_balance' => (int) $closingBalance,
            ];
        });
    }
}
