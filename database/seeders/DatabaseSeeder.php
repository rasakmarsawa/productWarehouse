<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\User;
use App\Services\StockTransactionService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $users = $this->seedUsers();
        $items = $this->seedItems();

        $service = app(StockTransactionService::class);

        $hendra = $users['hendra'];
        $budi = $users['budi'];
        $siti = $users['siti'];
        $agus = $users['agus'];

        $atk001 = $items['ATK-001'];
        $atk002 = $items['ATK-002'];
        $atk003 = $items['ATK-003'];
        $atk004 = $items['ATK-004'];
        $atk005 = $items['ATK-005'];
        $atk006 = $items['ATK-006'];

        // ---- November 2026 (bulan lalu) ----
        $service->createTransaction([
            'idempotency_key' => (string) Str::uuid(),
            'item_id' => $atk001->id,
            'user_id' => $budi->id,
            'type' => 'IN',
            'transaction_date' => '2026-11-02',
            'quantity' => 50,
            'party_name' => 'Toko Maju Jaya',
            'notes' => 'Stok Awal',
        ]);

        $service->createTransaction([
            'idempotency_key' => (string) Str::uuid(),
            'item_id' => $atk001->id,
            'user_id' => $siti->id,
            'type' => 'OUT',
            'transaction_date' => '2026-11-10',
            'quantity' => 5,
            'party_name' => 'CV Sinar Abadi',
            'notes' => 'Penjualan ke pelanggan',
        ]);

        $service->createTransaction([
            'idempotency_key' => (string) Str::uuid(),
            'item_id' => $atk002->id,
            'user_id' => $budi->id,
            'type' => 'IN',
            'transaction_date' => '2026-11-03',
            'quantity' => 30,
            'party_name' => 'Toko Maju Jaya',
            'notes' => 'Stok Awal',
        ]);

        $service->createTransaction([
            'idempotency_key' => (string) Str::uuid(),
            'item_id' => $atk002->id,
            'user_id' => $agus->id,
            'type' => 'OUT',
            'transaction_date' => '2026-11-12',
            'quantity' => 8,
            'party_name' => 'PT Berkah Sejahtera',
            'notes' => 'Penjualan grosir',
        ]);

        $service->createTransaction([
            'idempotency_key' => (string) Str::uuid(),
            'item_id' => $atk003->id,
            'user_id' => $siti->id,
            'type' => 'IN',
            'transaction_date' => '2026-11-04',
            'quantity' => 25,
            'party_name' => 'Toko Maju Jaya',
            'notes' => 'Stok Awal',
        ]);

        $service->createTransaction([
            'idempotency_key' => (string) Str::uuid(),
            'item_id' => $atk004->id,
            'user_id' => $budi->id,
            'type' => 'IN',
            'transaction_date' => '2026-11-05',
            'quantity' => 8,
            'party_name' => 'Toko Maju Jaya',
            'notes' => 'Stok Awal',
        ]);

        $service->createTransaction([
            'idempotency_key' => (string) Str::uuid(),
            'item_id' => $atk004->id,
            'user_id' => $siti->id,
            'type' => 'OUT',
            'transaction_date' => '2026-11-15',
            'quantity' => 3,
            'party_name' => 'Grup Belajar',
            'notes' => 'Penjualan eceran',
        ]);

        $service->createTransaction([
            'idempotency_key' => (string) Str::uuid(),
            'item_id' => $atk005->id,
            'user_id' => $budi->id,
            'type' => 'IN',
            'transaction_date' => '2026-11-06',
            'quantity' => 20,
            'party_name' => 'Toko Maju Jaya',
            'notes' => 'Stok Awal',
        ]);

        // ---- Desember 2026 (bulan berjalan) ----
        $service->createTransaction([
            'idempotency_key' => (string) Str::uuid(),
            'item_id' => $atk001->id,
            'user_id' => $hendra->id,
            'type' => 'IN',
            'transaction_date' => '2026-12-05',
            'quantity' => 20,
            'party_name' => 'Toko Maju Jaya',
            'notes' => 'Restock bulanan',
        ]);

        $service->createTransaction([
            'idempotency_key' => (string) Str::uuid(),
            'item_id' => $atk001->id,
            'user_id' => $siti->id,
            'type' => 'OUT',
            'transaction_date' => '2026-12-10',
            'quantity' => 10,
            'party_name' => 'CV Sinar Abadi',
            'notes' => 'Penjualan ke pelanggan',
        ]);

        $service->createTransaction([
            'idempotency_key' => (string) Str::uuid(),
            'item_id' => $atk002->id,
            'user_id' => $budi->id,
            'type' => 'IN',
            'transaction_date' => '2026-12-08',
            'quantity' => 15,
            'party_name' => 'Toko Maju Jaya',
            'notes' => 'Restock',
        ]);

        $service->createTransaction([
            'idempotency_key' => (string) Str::uuid(),
            'item_id' => $atk002->id,
            'user_id' => $agus->id,
            'type' => 'OUT',
            'transaction_date' => '2026-12-12',
            'quantity' => 5,
            'party_name' => 'PT Berkah Sejahtera',
            'notes' => 'Penjualan grosir',
        ]);

        $service->createTransaction([
            'idempotency_key' => (string) Str::uuid(),
            'item_id' => $atk003->id,
            'user_id' => $siti->id,
            'type' => 'OUT',
            'transaction_date' => '2026-12-14',
            'quantity' => 6,
            'party_name' => 'Grup Belajar',
            'notes' => 'Penjualan eceran',
        ]);

        $service->createTransaction([
            'idempotency_key' => (string) Str::uuid(),
            'item_id' => $atk004->id,
            'user_id' => $hendra->id,
            'type' => 'CORRECTION_IN',
            'transaction_date' => '2026-12-10',
            'quantity' => 2,
            'party_name' => null,
            'notes' => 'Penyesuaian stok findsiswa pencatatan',
        ]);

        $service->createTransaction([
            'idempotency_key' => (string) Str::uuid(),
            'item_id' => $atk005->id,
            'user_id' => $budi->id,
            'type' => 'OUT',
            'transaction_date' => '2026-12-11',
            'quantity' => 4,
            'party_name' => 'CV Sinar Abadi',
            'notes' => 'Penjualan eceran',
        ]);

        // ATK-006 sengaja tidak ada transaksi IN (stok 0 untuk demo stok habis)
    }

    private function seedUsers(): array
    {
        $data = [
            'hendra' => ['name' => 'Pak Hendra', 'email' => 'hendra@tokoatk.test', 'role' => 'owner'],
            'budi' => ['name' => 'Budi Santoso', 'email' => 'budi@tokoatk.test', 'role' => 'staff'],
            'siti' => ['name' => 'Siti Aminah', 'email' => 'siti@tokoatk.test', 'role' => 'staff'],
            'agus' => ['name' => 'Agus Pratama', 'email' => 'agus@tokoatk.test', 'role' => 'staff'],
        ];

        $users = [];
        foreach ($data as $key => $user) {
            $users[$key] = User::create(array_merge($user, [
                'password' => bcrypt('password'),
            ]));
        }

        return $users;
    }

    private function seedItems(): array
    {
        $itemsData = [
            'ATK-001' => ['name' => 'Kertas HVS A4 70gr', 'unit' => 'rim', 'min_stock' => 10, 'current_stock' => 0],
            'ATK-002' => ['name' => 'Pulpen Hitam Standard', 'unit' => 'pak', 'min_stock' => 5, 'current_stock' => 0],
            'ATK-003' => ['name' => 'Buku Tulis 38 Lembar', 'unit' => 'pak', 'min_stock' => 8, 'current_stock' => 0],
            'ATK-004' => ['name' => 'Spidol Whiteboard Hitam', 'unit' => 'pcs', 'min_stock' => 12, 'current_stock' => 0],
            'ATK-005' => ['name' => 'Lakban Bening 2 Inch', 'unit' => 'roll', 'min_stock' => 6, 'current_stock' => 0],
            'ATK-006' => ['name' => 'Map Plastik Kancing', 'unit' => 'lusin', 'min_stock' => 5, 'current_stock' => 0],
        ];

        $items = [];
        foreach ($itemsData as $code => $item) {
            $items[$code] = Item::create(array_merge(['code' => $code], $item));
        }

        return $items;
    }
}
