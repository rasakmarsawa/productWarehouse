<?php

namespace Tests\Feature;

use App\Exceptions\InsufficientStockException;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\User;
use App\Services\StockTransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockIntegrityTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $staff;
    private Item $item;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->create([
            'name' => 'Pak Hendra',
            'email' => 'hendra@tokoatk.test',
            'role' => 'owner',
        ]);

        $this->staff = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@tokoatk.test',
            'role' => 'staff',
        ]);

        $this->item = Item::create([
            'code' => 'ATK-001',
            'name' => 'Kertas HVS A4 70gr',
            'unit' => 'rim',
            'min_stock' => 10,
            'current_stock' => 0,
        ]);
    }

    public function test_stock_cannot_go_below_zero(): void
    {
        $service = app(StockTransactionService::class);

        // Masuk dulu 10 pcs
        $service->createTransaction([
            'idempotency_key' => '11111111-1111-1111-1111-111111111111',
            'item_id' => $this->item->id,
            'user_id' => $this->staff->id,
            'type' => 'IN',
            'transaction_date' => today()->format('Y-m-d'),
            'quantity' => 10,
            'party_name' => 'Supplier',
            'notes' => 'Stok Awal',
        ]);

        $this->assertEquals(10, $this->item->fresh()->current_stock);

        // Coba keluar 15 pcs (melebihi stok)
        $this->expectException(InsufficientStockException::class);

        $service->createTransaction([
            'idempotency_key' => '22222222-2222-2222-2222-222222222222',
            'item_id' => $this->item->id,
            'user_id' => $this->staff->id,
            'type' => 'OUT',
            'transaction_date' => today()->format('Y-m-d'),
            'quantity' => 15,
            'party_name' => 'Pelanggan',
            'notes' => 'Penjualan',
        ]);

        $this->assertEquals(10, $this->item->fresh()->current_stock);
        $this->assertEquals(1, StockTransaction::count());
    }

    public function test_backdate_transaction_cannot_cause_negative_historical_balance(): void
    {
        $service = app(StockTransactionService::class);

        // Tanggal 10: masuk 10 pcs
        $service->createTransaction([
            'idempotency_key' => '33333333-3333-3333-3333-333333333333',
            'item_id' => $this->item->id,
            'user_id' => $this->staff->id,
            'type' => 'IN',
            'transaction_date' => '2026-12-10',
            'quantity' => 10,
            'party_name' => 'Supplier',
            'notes' => 'Stok Awal',
        ]);

        // Tanggal 15: keluar 8 pcs (sisa 2)
        $service->createTransaction([
            'idempotency_key' => '44444444-4444-4444-4444-444444444444',
            'item_id' => $this->item->id,
            'user_id' => $this->staff->id,
            'type' => 'OUT',
            'transaction_date' => '2026-12-15',
            'quantity' => 8,
            'party_name' => 'Pelanggan',
            'notes' => 'Penjualan',
        ]);

        $this->assertEquals(2, $this->item->fresh()->current_stock);

        // Coba input keluar 5 pcs pada tanggal 12 -> saldo tanggal 15 jadi -3
        $this->expectException(InsufficientStockException::class);

        $service->createTransaction([
            'idempotency_key' => '55555555-5555-5555-5555-555555555555',
            'item_id' => $this->item->id,
            'user_id' => $this->staff->id,
            'type' => 'OUT',
            'transaction_date' => '2026-12-12',
            'quantity' => 5,
            'party_name' => 'Pelanggan',
            'notes' => 'Penjualan',
        ]);

        // Tidak boleh sampai sini; saldo tetap 2 dan transaksi baru tidak dibuat
        $this->assertEquals(2, $this->item->fresh()->current_stock);
        $this->assertEquals(2, StockTransaction::count());
    }

    public function test_idempotency_prevents_duplicate_transactions(): void
    {
        $service = app(StockTransactionService::class);
        $key = 'aaaaaaaa-aaaa-aaaa-aaaa-aaaaaaaaaaaa';

        // Kirim 3 kali dengan key yang sama
        $data = [
            'idempotency_key' => $key,
            'item_id' => $this->item->id,
            'user_id' => $this->staff->id,
            'type' => 'IN',
            'transaction_date' => today()->format('Y-m-d'),
            'quantity' => 5,
            'party_name' => 'Supplier',
            'notes' => 'Stok Awal',
        ];

        $service->createTransaction($data);
        $service->createTransaction($data);
        $service->createTransaction($data);

        $this->assertEquals(1, StockTransaction::count());
        $this->assertEquals(5, $this->item->fresh()->current_stock);
    }

    public function test_transactions_are_strictly_immutable(): void
    {
        $service = app(StockTransactionService::class);

        $tx = $service->createTransaction([
            'idempotency_key' => 'bbbbbbbb-bbbb-bbbb-bbbb-bbbbbbbbbbbb',
            'item_id' => $this->item->id,
            'user_id' => $this->staff->id,
            'type' => 'IN',
            'transaction_date' => today()->format('Y-m-d'),
            'quantity' => 5,
            'party_name' => 'Supplier',
            'notes' => 'Stok Awal',
        ]);

        // update harus melempar LogicException
        $this->expectException(\LogicException::class);
        $tx->update(['notes' => 'Diubah']);

        // delete harus melempar LogicException
        $this->expectException(\LogicException::class);
        $tx->delete();
    }

    public function test_monthly_recap_closing_balance_equals_next_month_opening_balance(): void
    {
        $service = app(StockTransactionService::class);
        $recapService = app(\App\Services\MonthlyRecapService::class);

        // Januari 2026: masuk 100
        $service->createTransaction([
            'idempotency_key' => 'cccccccc-cccc-cccc-cccc-cccccccccccc',
            'item_id' => $this->item->id,
            'user_id' => $this->staff->id,
            'type' => 'IN',
            'transaction_date' => '2026-01-05',
            'quantity' => 100,
            'party_name' => 'Supplier',
            'notes' => 'Stok Awal Januari',
        ]);

        // Januari keluar 30
        $service->createTransaction([
            'idempotency_key' => 'dddddddd-dddd-dddd-dddd-dddddddddddd',
            'item_id' => $this->item->id,
            'user_id' => $this->staff->id,
            'type' => 'OUT',
            'transaction_date' => '2026-01-15',
            'quantity' => 30,
            'party_name' => 'Pelanggan',
            'notes' => 'Penjualan Januari',
        ]);

        // Februari masuk 20
        $service->createTransaction([
            'idempotency_key' => 'eeeeeeee-eeee-eeee-eeee-eeeeeeeeeeee',
            'item_id' => $this->item->id,
            'user_id' => $this->staff->id,
            'type' => 'IN',
            'transaction_date' => '2026-02-05',
            'quantity' => 20,
            'party_name' => 'Supplier',
            'notes' => 'Stok Awal Februari',
        ]);

        // Februari keluar 10
        $service->createTransaction([
            'idempotency_key' => 'ffffffff-ffff-ffff-ffff-ffffffffffff',
            'item_id' => $this->item->id,
            'user_id' => $this->staff->id,
            'type' => 'OUT',
            'transaction_date' => '2026-02-15',
            'quantity' => 10,
            'party_name' => 'Pelanggan',
            'notes' => 'Penjualan Februari',
        ]);

        $jan = $recapService->recap(1, 2026)->first();
        $feb = $recapService->recap(2, 2026)->first();

        $this->assertEquals(70, $jan->closing_balance);
        $this->assertEquals(70, $feb->opening_balance);
    }

    public function test_audit_trail_records_authenticated_user(): void
    {
        $this->actingAs($this->staff);

        $service = app(StockTransactionService::class);

        $tx = $service->createTransaction([
            'idempotency_key' => '11111111-1111-1111-1111-111111111112',
            'item_id' => $this->item->id,
            'user_id' => $this->staff->id,
            'type' => 'IN',
            'transaction_date' => today()->format('Y-m-d'),
            'quantity' => 5,
            'party_name' => 'Supplier',
            'notes' => 'Stok Awal',
        ]);

        $this->assertEquals($this->staff->id, $tx->user_id);
        $this->assertInstanceOf(User::class, $tx->user);
        $this->assertEquals('Budi Santoso', $tx->user->name);
    }
}
