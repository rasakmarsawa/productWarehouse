<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::query();

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', '%'.$search.'%')
                    ->orWhere('name', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('status')) {
            match ($request->status) {
                'low_stock' => $query->lowStock(),
                'out_of_stock' => $query->outOfStock(),
            };
        }

        $items = $query->orderBy('code')->paginate(10)->withQueryString();

        return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(StoreItemRequest $request)
    {
        Item::create([
            'code' => strtoupper($request->string('code')),
            'name' => $request->string('name'),
            'unit' => $request->string('unit'),
            'min_stock' => (int) $request->integer('min_stock'),
            'current_stock' => 0,
        ]);

        return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan. Stok awal diisi melalui transaksi Barang Masuk.');
    }

    public function show(Item $item)
    {
        $transactions = $item->transactions()->with('user')->get();
        $runningBalance = 0;

        $cards = $transactions->map(function ($tx) use (&$runningBalance) {
            $runningBalance += $tx->isIncoming() ? (int) $tx->quantity : -(int) $tx->quantity;

            return [
                'transaction' => $tx,
                'running_balance' => $runningBalance,
            ];
        });

        return view('items.show', compact('item', 'cards', 'runningBalance'));
    }

    public function edit(Item $item)
    {
        $codeLocked = $item->transactions()->exists();

        return view('items.edit', compact('item', 'codeLocked'));
    }

    public function update(UpdateItemRequest $request, Item $item)
    {
        $data = $request->validated();

        if ($item->transactions()->exists() && $data['code'] !== $item->code) {
            return back()->withErrors(['code' => 'Kode barang tidak dapat diubah karena barang ini sudah memiliki riwayat transaksi.'])->withInput();
        }

        $item->update([
            'code' => strtoupper($data['code']),
            'name' => $data['name'],
            'unit' => $data['unit'],
            'min_stock' => (int) $data['min_stock'],
        ]);

        return redirect()->route('items.show', $item)->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        if ($item->transactions()->exists()) {
            return back()->withErrors(['item' => 'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi.']);
        }

        $item->delete();

        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus.');
    }
}
