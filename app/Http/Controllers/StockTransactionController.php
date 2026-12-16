<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockTransaction;
use App\Enums\TransactionType;
use App\Services\StockTransactionService;
use App\Http\Requests\StoreStockTransactionRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Redirect;

class StockTransactionController extends Controller
{
    public function __construct()
    {
        //
    }

    public function createIn()
    {
        $items = Item::orderBy('code')->get();
        $preselected = request('item_id');
        $recentTransactions = StockTransaction::with(['item', 'user'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('transactions.in', compact('items', 'preselected', 'recentTransactions'));
    }

    public function storeIn(StoreStockTransactionRequest $request, StockTransactionService $service)
    {
        return $this->store($request, $service, 'IN');
    }

    public function createOut()
    {
        $items = Item::orderBy('code')->get();
        $preselected = request('item_id');
        $recentTransactions = StockTransaction::with(['item', 'user'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('transactions.out', compact('items', 'preselected', 'recentTransactions'));
    }

    public function storeOut(StoreStockTransactionRequest $request, StockTransactionService $service)
    {
        return $this->store($request, $service, 'OUT');
    }

    public function createCorrection()
    {
        $items = Item::orderBy('code')->get();
        $preselected = request('item_id');
        $recentTransactions = StockTransaction::with(['item', 'user'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('transactions.correction', compact('items', 'preselected', 'recentTransactions'));
    }

    public function storeCorrection(StoreStockTransactionRequest $request, StockTransactionService $service)
    {
        return $this->store($request, $service, $request->input('correction_type', 'CORRECTION_IN'));
    }

    private function store(StoreStockTransactionRequest $request, StockTransactionService $service, string $defaultType)
    {
        $validated = $request->validated();

        $type = $validated['type'] ?? $defaultType;

        try {
            $service->createTransaction(array_merge($validated, [
                'type' => $type,
                'user_id' => auth()->id(),
            ]));
        } catch (\App\Exceptions\InsufficientStockException $e) {
            return Redirect::back()->withErrors(['stock' => $e->getMessage()])->withInput();
        }

        $item = Item::find($validated['item_id']);

        return Redirect::route('items.show', $item)->with('success', 'Transaksi berhasil dicatat.');
    }
}
