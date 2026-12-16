<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockTransaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $totalItems = Item::count();
        $today = Carbon::today()->format('Y-m-d');
        $totalTransactionsToday = StockTransaction::where('transaction_date', $today)->count();
        $lowStockCount = Item::lowStock()->count();

        $lowStockItems = Item::lowStock()->orderBy('code')->get();

        $recentActivity = StockTransaction::with(['item', 'user'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalItems',
            'totalTransactionsToday',
            'lowStockCount',
            'lowStockItems',
            'recentActivity'
        ));
    }
}
