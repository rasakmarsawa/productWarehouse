<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionFormAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_access_in_form(): void
    {
        $user = User::factory()->create(['role' => 'staff']);
        Item::create(['code' => 'ATK-T1', 'name' => 'Test Item 1', 'unit' => 'pcs', 'min_stock' => 5, 'current_stock' => 0]);

        $response = $this->actingAs($user)->get('/transactions/in');

        $response->assertStatus(200);
        $response->assertSee('Catat Barang Masuk');
    }

    public function test_authenticated_user_can_access_out_form(): void
    {
        $user = User::factory()->create(['role' => 'staff']);
        Item::create(['code' => 'ATK-T2', 'name' => 'Test Item 2', 'unit' => 'pak', 'min_stock' => 5, 'current_stock' => 10]);

        $response = $this->actingAs($user)->get('/transactions/out');

        $response->assertStatus(200);
        $response->assertSee('Catat Barang Keluar');
    }

    public function test_authenticated_user_can_access_correction_form(): void
    {
        $user = User::factory()->create(['role' => 'staff']);
        Item::create(['code' => 'ATK-T3', 'name' => 'Test Item 3', 'unit' => 'rim', 'min_stock' => 5, 'current_stock' => 0]);

        $response = $this->actingAs($user)->get('/transactions/correction');

        $response->assertStatus(200);
        $response->assertSee('Buat Transaksi Koreksi');
    }

    public function test_unauthenticated_user_redirected_from_forms(): void
    {
        $this->get('/transactions/in')->assertRedirect('/login');
        $this->get('/transactions/out')->assertRedirect('/login');
        $this->get('/transactions/correction')->assertRedirect('/login');
    }

    public function test_store_in_creates_transaction(): void
    {
        $user = User::factory()->create(['role' => 'staff']);
        $item = Item::create(['code' => 'ATK-T4', 'name' => 'Test Item 4', 'unit' => 'pcs', 'min_stock' => 5, 'current_stock' => 0]);

        $response = $this->actingAs($user)->post('/transactions/in', [
            'idempotency_key' => 'aaaaaaaa-aaaa-aaaa-aaaa-aaaaaaaaaaaa',
            'item_id' => $item->id,
            'transaction_date' => today()->format('Y-m-d'),
            'quantity' => 10,
            'party_name' => 'Supplier',
            'notes' => 'Stok Awal',
        ]);

        $response->assertRedirect('/items/'.$item->id);
        $this->assertEquals(10, $item->fresh()->current_stock);
    }

    public function test_store_out_insufficient_stock_shows_error(): void
    {
        $user = User::factory()->create(['role' => 'staff']);
        $item = Item::create(['code' => 'ATK-T5', 'name' => 'Test Item 5', 'unit' => 'pcs', 'min_stock' => 5, 'current_stock' => 2]);

        $response = $this->actingAs($user)->post('/transactions/out', [
            'idempotency_key' => 'bbbbbbbb-bbbb-bbbb-bbbb-bbbbbbbbbbbb',
            'item_id' => $item->id,
            'transaction_date' => today()->format('Y-m-d'),
            'quantity' => 10,
            'party_name' => 'Customer',
            'notes' => 'Penjualan',
        ]);

        $response->assertSessionHasErrors('stock');
        $this->assertEquals(2, $item->fresh()->current_stock);
    }
}
