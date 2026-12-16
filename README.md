# Sistem Manajemen Stok Gudang — Toko ATK Pak Hendra

Aplikasi web manajemen stok gudang untuk Toko ATK Pak Hendra yang menggantikan pencatatan Excel manual. Dibangun dengan Laravel (PHP 8.2+), Blade, Tailwind CSS, Alpine.js, dan SQLite/MySQL.

## Tech Stack

- **Backend:** Laravel 13 (PHP 8.2+)
- **Database:** SQLite (default) atau MySQL/PostgreSQL (dukung `SELECT ... FOR UPDATE` dan ACID)
- **Frontend:** Laravel Blade + Tailwind CSS + Alpine.js
- **Auth:** Laravel Breeze (Blade stack)

## Cara Menjalankan

### 1. Clone dan Install Dependensi

```bash
git clone https://github.com/rasakmarsawa/productWarehouse.git
cd productWarehouse
composer install
npm install && npm run build
```

### 2. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` sesuai kebutuhan database. Default menggunakan SQLite:

```env
DB_CONNECTION=sqlite
```

Untuk MySQL, ubah ke:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=product_warehouse
DB_USERNAME=rasakmarsawa
DB_PASSWORD=Panjang123
```

### 3. Jalankan Migrasi dan Seeder

```bash
php artisan migrate:fresh --seed
```

### 4. Jalankan Server

```bash
php artisan serve
```

Buka `http://localhost:8000`.

## Akun Uji Coba

Semua akun memiliki password `password`:

| Email | Role | Nama |
|-------|------|------|
| hendra@tokoatk.test | owner | Pak Hendra |
| budi@tokoatk.test | staff | Budi Santoso |
| siti@tokoatk.test | staff | Siti Aminah |
| agus@tokoatk.test | staff | Agus Pratama |

## Fitur Utama

1. **Dashboard Operasional** (`/dashboard`) — KPI cards, peringatan stok minimum, dan aktivitas mutasi terbaru.
2. **Master Barang** (`/items`) — CRUD barang dengan pencarian, filter stok, dan kode dikunci jika sudah memiliki transaksi.
3. **Kartu Stok** (`/items/{item}`) — Riwayat mutasi lengkap dengan running balance dan nama petugas pencatat.
4. **Transaksi Stok** (`/transactions/in`, `/out`, `/correction`) — Barang masuk, keluar, dan koreksi dengan proteksi double-submit (idempotency key + tombol disabled saat submit).
5. **Rekap Stok Bulanan** (`/reports/monthly`) — Filter bulan & tahun, cetak laporan (CSS print), dan unduh CSV.

## Guardrails Keamanan & Integritas Data

- Semua route dilindungi middleware `auth` (kecuali halaman welcome/login).
- `StockTransaction` immutable: tidak ada route atau controller untuk edit/hapus transaksi; model melempar `\LogicException` pada event updating/deleting.
- Semua pembuatan transaksi melewati `StockTransactionService` dengan `DB::transaction()`, `lockForUpdate()`, dan validasi anti-stok-negatif (termasuk backdate kronologis).
- Idempotency key (UUID) mencegah duplikasi transaksi akibat klik ganda/jaringan timeout.
- Form master barang tidak memiliki input stok awal; barang baru dimulai dari 0 dan diisi via transaksi Barang Masuk.

## Pengujian

```bash
php artisan test
```

Hasil akhir: **45 tes lulus (100%)**, mencakup 6 skenario penerimaan integritas stok dari `FSD.md`:
1. Stok tidak boleh di bawah nol
2. Backdate tidak boleh menyebabkan saldo historis negatif
3. Idempotency mencegah transaksi duplikat
4. Transaksi immutable (anti-edit & anti-delete)
5. Saldo akhir bulan N = saldo awal bulan N+1
6. Audit trail mencatat user yang terautentikasi

## Struktur Commit (per Fase)

Semua commit dilakukan di branch pengembangan `dev` (bukan `main`):

- `feat(db): setup migrations, models, immutability guards, and initial seeder` — Fase 1
- `feat(tx): implement atomic stock transaction service with idempotency and locking` — Fase 2
- `feat(items): add item master CRUD, stock card view, and operational dashboard` — Fase 3
- `feat(ledger): add stock in/out and correction forms with double-submit protection` — Fase 4
- `feat(report): add monthly stock recap report with print view and CSV export` — Fase 5
- `docs(readme): finalize project documentation and end-to-end verification` — Fase 6

## Referensi

- `FSD.md` — Functional Specification Document (single source of truth)
- `AGENTS.md` — Panduan operasional AI agent (aturan kode, larangan keras, dan workflow git)

## Catatan Push ke GitHub

Karena lingkungan build tidak menyimpan kredensial GitHub, perintah `git push` perlu dijalankan secara manual dengan PAT yang memiliki scope `repo`:

```bash
git push -u origin dev
```

## Lisensi

Internal — Toko ATK Pak Hendra.
