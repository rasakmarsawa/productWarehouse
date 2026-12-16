<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\User;
use App\Services\MonthlyRecapService;
use App\Services\StockTransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MonthlyReportTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;
    private Item $item;

    protected function setUp(): void
    {
        parent::setUp();

        $this->staff = User::factory()->create(['role' => 'staff']);
        $this->item = Item::create([
            'code' => 'ATK-R1',
            'name' => 'Report Item',
            'unit' => 'rim',
            'min_stock' => 5,
            'current_stock' => 0,
        ]);
    }

    public function test_authenticated_user_can_access_monthly_report(): void
    {
        $response = $this->actingAs($this->staff)->get('/reports/monthly?month=12&year=2026');

        $response->assertStatus(200);
        $response->assertSee('Rekap Stok Bulanan');
        $response->assertSee('Desember 2026');
    }

    public function test_unauthenticated_user_redirected_from_report(): void
    {
        $this->get('/reports/monthly')->assertRedirect('/login');
    }

    public function test_monthly_recap_uses_service_data(): void
    {
        $service = app(StockTransactionService::class);
        $key = 'rrrrrrrr-rrrr-rrrr-rrrr-rrrrrrrrrrrr';

        $service->createTransaction([
            'idempotency_key' => $key,
            'item_id' => $this->item->id,
            'user_id' => $this->staff->id,
            'type' => 'IN',
            'transaction_date' => '2026-12-05',
            'quantity' => 100,
            'party_name' => 'Supplier',
            'notes' => 'Stok Awal',
        ]);

        $response = $this->actingAs($this->staff)->get('/reports/monthly?month=12&year=2026');

        $response->assertStatus(200);
        $response->assertSee('100');
    }

    public function test_csv_export_returns_csv(): void
    {
        $service = app(StockTransactionService::class);
        $service->createTransaction([
            'idempotency_key' => 'eeeeeeee-eeee-eeee-eeee-eeeeeeeeeeee',
            'item_id' => $this->item->id,
            'user_id' => $this->staff->id,
            'type' => 'IN',
            'transaction_date' => '2026-12-05',
            'quantity' => 10,
            'party_name' => 'Supplier',
            'notes' => 'Stok Awal',
        ]);

        $response = $this->actingAs($this->staff)->get('/reports/monthly/export?month=12&year=2026');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $response->assertHeaderContains('Content-Disposition', 'attachment');
        $response->assertSee('ATK-R1');
    }
}
