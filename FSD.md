# Functional Specification Document (FSD): Sistem Manajemen Stok Gudang ATK

> **Instruksi untuk AI Agent:**
> Dokumen ini adalah spesifikasi tunggal (*Single Source of Truth*) untuk membangun aplikasi web manajemen stok gudang. Patuhi seluruh aturan bisnis, skema database, batasan keamanan, dan kriteria penerimaan di bawah ini. Jangan menambahkan fitur di luar ruang lingkup yang dapat melanggar aturan *immutability* atau integritas saldo.

---

## 1. System Overview & Tech Stack

- **Nama Aplikasi:** Sistem Manajemen Stok Gudang — Toko ATK Pak Hendra
- **Masalah Utama:** Menggantikan pencatatan stok Excel manual pada satu gudang yang dikelola oleh 1 pemilik dan 3 petugas secara bergantian. Mencegah selisih stok, manipulasi riwayat transaksi, stok minus akibat transaksi bersamaan (*race condition*), dan duplikasi data akibat jaringan tidak stabil.
- **Tech Stack:**
  - **Backend Framework:** Laravel (PHP 8.2+)
  - **Database:** MySQL 8.0+ atau PostgreSQL 15+ (Wajib mendukung `SELECT ... FOR UPDATE` dan ACID Transactions)
  - **Frontend:** Laravel Blade + Tailwind CSS + Alpine.js (atau Livewire jika diperlukan, pastikan form menggunakan token *idempotency* standar)
  - **Authentication:** Laravel Breeze (Blade stack)

---

## 2. User Roles & Permissions Matrix

Sistem memiliki 4 pengguna terdaftar (`owner` dan `staff`). Seluruh pengguna yang terautentikasi memiliki hak akses operasional yang sama untuk mendukung kelancaran operasional toko, dengan catatan **setiap transaksi wajib merekam `user_id` pelaku input**.

| Action / Resource | `owner` (Pak Hendra) | `staff` (3 Petugas) | Enforcement Rule |
| :--- | :---: | :---: | :--- |
| View Dashboard & Low Stock Alerts | ALLOW | ALLOW | Authenticated users only |
| Create Master Item | ALLOW | ALLOW | Initial `current_stock` MUST be `0` |
| Update Master Item (`name`, `unit`, `min_stock`) | ALLOW | ALLOW | `code` is immutable if item has $\ge 1$ transaction |
| Delete Master Item | DENY (if has tx) | DENY (if has tx) | Foreign key `RESTRICT` on `stock_transactions` |
| Create `IN` / `OUT` / `CORRECTION` Transaction | ALLOW | ALLOW | Must use DB transaction + row lock + idempotency key |
| Update / Delete `StockTransaction` | **DENY** | **DENY** | **STRICTLY FORBIDDEN** at Route, Controller, Policy, and Model levels |
| View Stock Card & Monthly Recap | ALLOW | ALLOW | Includes Print CSS and CSV Export |

---

## 3. Core Business Rules & Assumptions

AI Agent **wajib** mengimplementasikan aturan berikut tanpa penyimpangan:

1. **Zero Initial Stock Policy:**
   - Saat master barang baru dibuat, kolom `current_stock` wajib diinisialisasi ke `0` dan tidak boleh ada input stok awal di form master barang.
   - Stok awal dimasukkan melalui transaksi `IN` pertama dengan keterangan `"Stok Awal"`.
2. **Discrete Integer Quantities:**
   - Semua kuantitas (`quantity`, `min_stock`, `current_stock`) bertipe `unsignedInteger` (bilangan bulat $\ge 0$, dan untuk transaksi `quantity >= 1`). Tidak mengizinkan angka desimal atau negatif.
3. **Immutable Ledger (Anti-Edit & Anti-Delete):**
   - Baris di tabel `stock_transactions` tidak boleh pernah diubah (`UPDATE`) atau dihapus (`DELETE`).
   - Kesalahan input diperbaiki dengan membuat transaksi baru bertipe `CORRECTION_IN` atau `CORRECTION_OUT` yang wajib menyertakan `notes` (alasan koreksi, minimal 5 karakter).
4. **Strict Anti-Negative Stock & Chronological Backdate Validation:**
   - Tanggal transaksi (`transaction_date`) default ke hari ini (`today()`), tidak boleh melebihi hari ini (`<= today()`).
   - Diperbolehkan menginput tanggal lampau (*backdate*). Namun, sistem **wajib memvalidasi saldo berjalan (*running balance*) secara kronologis** dari tanggal paling awal hingga hari ini. Jika penambahan/pengurangan pada `transaction_date` menyebabkan saldo pada tanggal tersebut atau tanggal mana pun setelahnya menjadi `< 0`, transaksi **wajib ditolak**.
5. **Monthly Recap Formula:**
   - Periode laporan dipilih berdasarkan `month` (1–12) dan `year` (YYYY).
   - Batas awal periode: $T_{start} = \text{YYYY-MM-01}$. Batas akhir periode: $T_{end} = \text{end of month YYYY-MM}$.
   - $\text{Saldo Awal} = \sum (\text{IN} + \text{CORRECTION\_IN}) - \sum (\text{OUT} + \text{CORRECTION\_OUT})$ untuk semua transaksi dengan `transaction_date < T_start`.
   - $\text{Total Masuk} = \sum (\text{IN} + \text{CORRECTION\_IN})$ di mana $T_{start} \le \text{transaction\_date} \le T_{end}$.
   - $\text{Total Keluar} = \sum (\text{OUT} + \text{CORRECTION\_OUT})$ di mana $T_{start} \le \text{transaction\_date} \le T_{end}$.
   - $\text{Saldo Akhir} = \text{Saldo Awal} + \text{Total Masuk} - \text{Total Keluar}$.
   - *Invariant:* Saldo Awal bulan $N$ harus selalu sama persis dengan Saldo Akhir bulan $N-1$.

---

## 4. Database Schema Specification

### 4.1. Table: `users`
- `id`: `bigIncrements` (PK)
- `name`: `string`
- `email`: `string` (UNIQUE)
- `password`: `string`
- `role`: `enum('owner', 'staff')` (default: `'staff'`)
- `created_at`, `updated_at`: `timestamps`

### 4.2. Table: `items`
- `id`: `bigIncrements` (PK)
- `code`: `string(50)` (UNIQUE, uppercase, contoh: `ATK-001`)
- `name`: `string(255)`
- `unit`: `string(30)` (contoh: `pcs`, `pak`, `rim`, `dus`, `lusin`, `roll`)
- `min_stock`: `unsignedInteger` (default: `0`)
- `current_stock`: `unsignedInteger` (default: `0`) — *Cached current balance, updated atomically within DB transactions*
- `created_at`, `updated_at`: `timestamps`

### 4.3. Table: `stock_transactions`
- `id`: `bigIncrements` (PK)
- `idempotency_key`: `uuid` (UNIQUE) — *Mencegah double submit*
- `item_id`: `foreignId` -> `items.id` (`onDelete('restrict')`)
- `user_id`: `foreignId` -> `users.id` (`onDelete('restrict')`)
- `type`: `enum('IN', 'OUT', 'CORRECTION_IN', 'CORRECTION_OUT')`
- `transaction_date`: `date` (INDEXED)
- `quantity`: `unsignedInteger` (wajib $\ge 1$)
- `party_name`: `string(255)` (nullable) — *Supplier untuk `IN`, Tujuan untuk `OUT`, null/opsional untuk `CORRECTION_*`*
- `notes`: `text` (nullable) — *Wajib diisi jika `type` adalah `CORRECTION_IN` atau `CORRECTION_OUT`*
- `created_at`: `timestamp` (gunakan `useCurrent()`, **tanpa `updated_at`**)

---

## 5. Technical Guardrails & Concurrency Controls

AI Agent **wajib** menerapkan pola arsitektur berikut pada `StockTransactionService`:

### 5.1. Idempotency Handling (Anti-Double Submit)
- **Frontend:** Setiap form transaksi menyertakan `<input type="hidden" name="idempotency_key" value="{{ (string) Str::uuid() }}">`. Saat form di-submit, Alpine.js/JS langsung menonaktifkan tombol submit (`disabled = true`).
- **Backend:** Sebelum memulai transaksi database, cek apakah `StockTransaction::where('idempotency_key', $key)->exists()`. Jika `true`, hentikan eksekusi dan langsung kembalikan respons sukses (*redirect* dengan pesan bahwa transaksi sudah tercatat).

### 5.2. Pessimistic Locking & Running Balance Check
Seluruh pembuatan transaksi dijalankan di dalam `DB::transaction(function () { ... })`:
1. Kunci baris item: `$item = Item::where('id', $itemId)->lockForUpdate()->firstOrFail();`
2. Jika tipe transaksi mengurangi stok (`OUT` atau `CORRECTION_OUT`), lakukan pengecekan cepat: jika `$item->current_stock < $quantity`, lempar `InsufficientStockException` dengan pesan jelas dalam Bahasa Indonesia.
3. Lakukan validasi kronologis (*running balance*): ambil semua transaksi `item_id` terkait diurutkan berdasarkan `transaction_date ASC, created_at ASC, id ASC`, simulasikan penambahan transaksi baru pada posisi kronologisnya, dan pastikan saldo berjalan (`running_balance`) tidak pernah `< 0` pada titik mana pun. Jika `< 0`, lempar `InsufficientStockException`.
4. Simpan record baru ke `stock_transactions`.
5. Perbarui `$item->current_stock` secara atomik (`increment` atau `decrement`).

### 5.3. Model-Level Immutability Guard
Pada model `App\Models\StockTransaction`:
```php
public $timestamps = false; // Hanya menggunakan created_at

protected static function booted(): void
{
    static::updating(function () {
        throw new \LogicException('Riwayat transaksi stok bersifat immutable dan tidak dapat diubah.');
    });

    static::deleting(function () {
        throw new \LogicException('Riwayat transaksi stok bersifat immutable dan tidak dapat dihapus.');
    });
}
```

---

## 6. Functional Requirements & UI Pages

### 6.1. Dashboard (`/dashboard`)
- **KPI Cards:** Total Jenis Barang, Total Transaksi Hari Ini, Jumlah Barang Stok Menipis.
- **Low Stock Alert Table (Prioritas Utama):** Menampilkan semua barang di mana `current_stock <= min_stock`. Menampilkan kolom: Kode, Nama Barang, Saldo Saat Ini, Stok Minimum, Selisih, dan tombol cepat **"Catat Masuk"** (`/transactions/in?item_id={id}`).
- **Recent Activity Feed:** 10 mutasi terakhir beserta nama petugas (`user.name`), tipe mutasi, jumlah, dan waktu input.

### 6.2. Master Items (`/items`)
- **List View:** Tabel barang dengan pencarian (`code` / `name`) dan filter status stok (`all`, `low_stock`, `out_of_stock`).
- **Create / Edit Form:** Input `code`, `name`, `unit`, `min_stock`. Field `code` dibuat `disabled/readonly` saat edit jika `$item->transactions()->exists()`.
- **Item Detail / Stock Card (`/items/{item}`):**
  - Menampilkan header informasi barang dan `current_stock`.
  - Tombol aksi: **"Catat Masuk"**, **"Catat Keluar"**, dan **"Buat Koreksi"**.
  - Tabel **Kartu Stok** (urut kronologis) menampilkan: Tanggal Transaksi, Waktu Input, Jenis Mutasi (badge warna), Masuk, Keluar, Saldo Berjalan (*Running Balance*), Supplier/Tujuan, Keterangan, dan **Dicatat Oleh (`user.name`)**.

### 6.3. Transaction Forms (`/transactions/in`, `/transactions/out`, `/transactions/correction`)
- **Form Barang Masuk (`IN`):** Input `item_id`, `transaction_date` (default hari ini, max hari ini), `quantity`, `party_name` (Supplier, required), `notes` (optional).
- **Form Barang Keluar (`OUT`):** Input `item_id` (tampilkan sisa stok pada opsi pilihan), `transaction_date` (default hari ini, max hari ini), `quantity`, `party_name` (Tujuan, required), `notes` (optional).
- **Form Transaksi Koreksi (`CORRECTION_IN` / `CORRECTION_OUT`):** Input `item_id`, `correction_type` (`CORRECTION_IN` atau `CORRECTION_OUT`), `transaction_date`, `quantity`, `notes` (Alasan Koreksi, required, min 5 chars).
- **UX Anti-Duplicate After Network Timeout:** Pada halaman form transaksi, tampilkan komponen **"5 Transaksi Terakhir"** di sisi kanan/bawah form agar petugas langsung melihat apakah data sudah masuk jika terjadi *timeout* atau *refresh*.

### 6.4. Monthly Recap Report (`/reports/monthly`)
- **Filter:** Dropdown `month` (1–12) dan `year` (default bulan & tahun berjalan).
- **Report Table:** Menampilkan seluruh master barang dengan kolom: Kode, Nama Barang, Satuan, **Saldo Awal**, **Total Masuk**, **Total Keluar**, dan **Saldo Akhir**.
- **Export Actions:**
  - Tombol **Cetak Laporan** (memicu `window.print()` dengan stylesheet `@media print` yang menyembunyikan sidebar/navbar).
  - Tombol **Unduh CSV** (`/reports/monthly/export?month=X&year=Y`) yang menghasilkan file CSV standar UTF-8.

---

## 7. Automated Testing & Acceptance Criteria

AI Agent wajib membuat Feature Test (menggunakan PHPUnit atau Pest) di `tests/Feature/StockIntegrityTest.php` yang memverifikasi seluruh kriteria berikut:

1. **`test_stock_cannot_go_below_zero`:** Percobaan mengeluarkan stok melebihi `current_stock` gagal dengan pesan validasi yang jelas dan tidak mengubah saldo.
2. **`test_backdate_transaction_cannot_cause_negative_historical_balance`:** Jika tanggal 10 masuk 10 pcs, tanggal 15 keluar 8 pcs (sisa 2), lalu diinput transaksi keluar 5 pcs pada tanggal 12, sistem menolak karena pada tanggal 15 saldo historis akan menjadi `-3`.
3. **`test_idempotency_prevents_duplicate_transactions`:** Mengirim HTTP POST sebanyak 3 kali dengan `idempotency_key` yang sama hanya menghasilkan 1 baris transaksi di database dan mengubah `current_stock` sebanyak 1 kali.
4. **`test_transactions_are_strictly_immutable`:** Memanggil `$transaction->update(...)` atau `$transaction->delete()` melemparkan `\LogicException`, serta tidak ada route `PUT`/`PATCH`/`DELETE` untuk transaksi.
5. **`test_monthly_recap_closing_balance_equals_next_month_opening_balance`:** Saldo akhir bulan Januari pada laporan rekap sama persis dengan saldo awal bulan Februari untuk setiap barang.
6. **`test_audit_trail_records_authenticated_user`:** Setiap transaksi menyimpan `user_id` pengguna yang sedang login dan menampilkannya pada halaman Kartu Stok.

---

## 8. Seeder Requirements (`DatabaseSeeder`)

Untuk mempermudah pengujian dan pembuatan panduan pengguna (*User Manual*), buat seeder dengan data realistis Toko ATK:
- **Users (4 akun, password: `password`):**
  - `hendra@tokoatk.test` (Role: `owner`, Name: `Pak Hendra`)
  - `budi@tokoatk.test` (Role: `staff`, Name: `Budi Santoso`)
  - `siti@tokoatk.test` (Role: `staff`, Name: `Siti Aminah`)
  - `agus@tokoatk.test` (Role: `staff`, Name: `Agus Pratama`)
- **Items (minimal 6 barang ATK realistis):**
  - `ATK-001` | Kertas HVS A4 70gr | `rim` | min_stock: `10`
  - `ATK-002` | Pulpen Hitam Standard | `pak` | min_stock: `5`
  - `ATK-003` | Buku Tulis 38 Lembar | `pak` | min_stock: `8`
  - `ATK-004` | Spidol Whiteboard Hitam | `pcs` | min_stock: `12` (set stok awal di bawah minimum untuk demo alert)
  - `ATK-005` | Lakban Bening 2 Inch | `roll` | min_stock: `6`
  - `ATK-006` | Map Plastik Kancing | `lusin` | min_stock: `5` (set stok awal `0` untuk demo stok habis)
- **Sample Transactions:** Buat riwayat mutasi lintas bulan (bulan lalu dan bulan berjalan) dari berbagai petugas, termasuk 1 contoh transaksi koreksi, agar Rekap Bulanan dan Kartu Stok langsung terisi data yang masuk akal.