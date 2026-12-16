<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationalAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Operasional');
    }

    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_items_index(): void
    {
        $user = User::factory()->create(['role' => 'owner']);

        $response = $this->actingAs($user)->get('/items');

        $response->assertStatus(200);
        $response->assertSee('Data Barang');
    }

    public function test_authenticated_user_can_access_item_show(): void
    {
        $user = User::factory()->create(['role' => 'staff']);
        $item = \App\Models\Item::create([
            'code' => 'ATK-TEST',
            'name' => 'Test Item',
            'unit' => 'pcs',
            'min_stock' => 5,
            'current_stock' => 0,
        ]);

        $response = $this->actingAs($user)->get('/items/'.$item->id);

        $response->assertStatus(200);
        $response->assertSee('Detail Barang');
        $response->assertSee('ATK-TEST');
    }
}
