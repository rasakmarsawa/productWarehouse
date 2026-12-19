# AGENTS.md — AI Coding Agent Operational Rules & Execution Plan

> **Konteks Proyek:** Aplikasi Web Manajemen Stok Gudang untuk Toko ATK Pak Hendra.  
> **Dokumen Referensi Utama:** Selalu baca dan patuhi `FSD.md` di root direktori sebelum menulis kode apa pun. Jika terjadi konflik antara asumsi umum dengan `FSD.md`, **`FSD.md` selalu menang**.

---

## 1. Peran & Prinsip Utama (Core Philosophy)

1. **Senior Laravel Engineer Mindset (KISS & Pragmatic):**
   - Gunakan konvensi standar Laravel (Blade, Tailwind CSS, Alpine.js, Form Requests, Eloquent, Service Classes). Boleh juga menggunakan adminlte dan datatable jika user memintanya secara eksplisit.
   - **Hindari over-engineering:** Jangan memasang package pihak ketiga yang tidak perlu (seperti Spatie Permission, Repository Pattern berlapis, atau SPA terpisah) agar aplikasi mudah di-install dan dinilai oleh tim penguji.
2. **User-Centric Bahasa Indonesia UI:**
   - **Kode & Database:** Gunakan Bahasa Inggris standar Laravel untuk nama tabel, kolom, model, method, dan variabel (contoh: `items`, `stock_transactions`, `current_stock`).
   - **Antarmuka & Pesan Error:** **100% teks yang tampil di layar (menu, label form, tombol, notifikasi sukses, dan pesan error validasi) WAJIB menggunakan Bahasa Indonesia yang jelas, sopan, dan mudah dipahami orang non-teknis.**
   - Contoh pesan error yang baik: *"Transaksi ditolak. Sisa stok Kertas HVS A4 saat ini hanya 5 rim, tidak mencukupi untuk pengeluaran sebanyak 8 rim."*
3. **Data Integrity Above All:**
   - Aplikasi akan diuji pada kondisi jaringan tidak stabil dan klik ganda (*spam click*). Integritas saldo stok dan jejak audit adalah prioritas tertinggi.

---

## 2. Larangan Keras (Strict Negative Constraints)

AI Agent **DILARANG KERAS** melakukan hal-hal berikut:

1. **NO Direct Commit to `main` / `master`:**
   - Dilarang keras melakukan `git commit` atau `git push` langsung ke branch utama (`main` atau `master`). Semua commit wajib dilakukan di branch pengembangan (contoh: `dev` atau branch per fase `feat/...`).
2. **NO Edit / Delete on Transactions:**
   - Jangan pernah membuat tombol Edit/Hapus di UI, route `edit`/`update`/`destroy` di `routes/web.php`, maupun method `update`/`delete` di Controller untuk `StockTransaction`.
   - Model `StockTransaction` wajib melempar `\LogicException` pada event `updating` dan `deleting`.
3. **NO Direct Stock Mutation Outside Service:**
   - Dilarang mengubah kolom `items.current_stock` secara langsung di Controller, Observer, atau Seeder mentah.
   - Seluruh pembuatan transaksi (`IN`, `OUT`, `CORRECTION_IN`, `CORRECTION_OUT`) dan pembaruan `current_stock` **wajib** melalui satu pintu: `App\Services\StockTransactionService`.
4. **NO Transaction Form Without Idempotency:**
   - Setiap form pencatatan mutasi stok wajib memiliki field `idempotency_key` (UUID) yang di-generate saat form dibuka, dan tombol submit wajib langsung dinonaktifkan (`disabled`) saat diklik di sisi frontend.
5. **NO Initial Stock Input on Master Item:**
   - Form tambah/edit Master Barang tidak boleh memiliki input `current_stock`. Barang baru selalu dimulai dari saldo `0` dan diisi via transaksi `Barang Masuk`.

---

## 3. Standar Arsitektur & Struktur Kode

Gunakan struktur direktori berikut agar kode bersih, modular, dan mudah diuji:

- `app/Enums/TransactionType.php`: PHP Backed Enum (`IN`, `OUT`, `CORRECTION_IN`, `CORRECTION_OUT`) lengkap dengan helper method seperti `label()` (Bahasa Indonesia), `isIncoming()`, dan `badgeColor()`.
- `app/Services/StockTransactionService.php`:
  - Menangani pengecekan `idempotency_key`.
  - Membungkus eksekusi dalam `DB::transaction()`.
  - Menggunakan `Item::where('id', $id)->lockForUpdate()->firstOrFail()` untuk mencegah *race condition*.
  - Memvalidasi stok saat ini dan simulasi *running balance* kronologis jika terjadi input tanggal mundur (*backdate*).
- `app/Services/MonthlyRecapService.php`:
  - Menghitung `opening_balance`, `total_in`, `total_out`, dan `closing_balance` per barang berdasarkan `month` dan `year` sesuai formula di `FSD.md` Bagian 3.5.
- `app/Http/Requests/`: Gunakan Form Request terpisah (`StoreItemRequest`, `UpdateItemRequest`, `StoreStockTransactionRequest`) dengan custom `messages()` berbahasa Indonesia.
- `app/Exceptions/InsufficientStockException.php`: Custom exception yang otomatis me-redirect kembali dengan error validasi (`withErrors`) dan input sebelumnya (`withInput`).

---

## 4. Rencana Eksekusi Bertahap (Phased Execution Plan)

> **Aturan Penting untuk Agent:**  
> Kerjakan proyek ini secara **bertahap per Fase** di dalam branch pengembangan. Setelah menyelesaikan **satu Fase**, jalankan verifikasi teknis dan langsung jalankan **Protokol Git Auto-Push (Bagian 5)** sebelum melapor ke pengguna atau lanjut ke Fase berikutnya. Jangan menggabungkan semua fase menjadi satu commit raksasa.

### Fase 1: Setup Fondasi, Skema Database & Seeder
- Setup Laravel Breeze (Blade + Tailwind + Alpine.js).
- Buat Enum `TransactionType`.
- Buat migrasi untuk `users` (tambah kolom `role`), `items`, dan `stock_transactions` sesuai `FSD.md` Bagian 4.
- Buat Model `User`, `Item`, dan `StockTransaction` (termasuk guard *immutability* di `StockTransaction`).
- Buat `DatabaseSeeder` dengan 4 akun user (`hendra@tokoatk.test`, dll.) dan 6 barang ATK realistis beserta riwayat transaksi lintas bulan.
- *Verifikasi:* Jalankan `php artisan migrate:fresh --seed` dan `php artisan test`.

### Fase 2: Engine Transaksi & Automated Integrity Tests
- Implementasikan `InsufficientStockException` dan `StockTransactionService` (Idempotency + `lockForUpdate` + Validasi Anti-Minus + Validasi Kronologis Backdate).
- Buat `tests/Feature/StockIntegrityTest.php` yang menguji seluruh 6 skenario penerimaan di `FSD.md` Bagian 7 (termasuk uji duplikasi `idempotency_key`, uji *backdate* yang menyebabkan saldo historis minus, dan uji *immutability*).
- *Verifikasi:* Jalankan `php artisan test` dan pastikan seluruh test hijau (PASS).

### Fase 3: Master Barang & Dashboard Operasional
- Buat `ItemController` (CRUD Master Barang: kode dikunci jika sudah ada transaksi, penghapusan ditolak jika sudah ada transaksi).
- Buat halaman **Kartu Stok** (`items.show`) yang menampilkan profil barang, saldo terkini, serta tabel riwayat mutasi lengkap dengan *running balance* dan nama petugas pencatat (`user.name`).
- Buat `DashboardController` yang menyorot **Panel Peringatan Stok Minimum** (`current_stock <= min_stock`), ringkasan angka harian, dan 10 aktivitas mutasi terbaru.
- *Verifikasi:* Tambahkan feature test dasar untuk akses dashboard dan master barang, lalu jalankan `php artisan test`.

### Fase 4: Antarmuka Pencatatan Transaksi (Masuk, Keluar, Koreksi)
- Buat `StockTransactionController` dan halaman form untuk:
  - Barang Masuk (`IN`)
  - Barang Keluar (`OUT`)
  - Transaksi Koreksi (`CORRECTION_IN` / `CORRECTION_OUT` dengan alasan wajib)
- Terapkan proteksi UX di Blade/Alpine.js: tombol Simpan langsung `disabled` saat di-submit, tampilkan sisa stok pada pilihan barang, dan tampilkan widget **"5 Transaksi Terakhir"** di sisi form untuk mencegah input ulang setelah jaringan *timeout*.
- *Verifikasi:* Pastikan seluruh form transaksi terhubung dengan `StockTransactionService` dan jalankan `php artisan test`.

### Fase 5: Rekap Stok Bulanan, Cetak & Ekspor CSV
- Implementasikan `MonthlyRecapService` dan `ReportController`.
- Buat halaman Rekap Bulanan (`/reports/monthly`) dengan filter Bulan & Tahun.
- Tambahkan fitur **Cetak Laporan** (`@media print` CSS yang bersih tanpa sidebar/tombol navigasi) dan **Unduh CSV** (`/reports/monthly/export`).
- *Verifikasi:* Jalankan `php artisan test` untuk memastikan konsistensi saldo awal/akhir lintas bulan.

### Fase 6: Audit Akhir & Dokumentasi `README.md`
- Lakukan pengecekan ulang terhadap seluruh persyaratan di `FSD.md`.
- Pastikan tidak ada celah keamanan (seperti akses halaman tanpa login atau manipulasi ID barang).
- Susun `README.md` di root proyek sesuai struktur standar (Cara Menjalankan, Akun Uji Coba, Tabel Keputusan & Asumsi, serta Status Penyelesaian).
- *Verifikasi:* Jalankan `php artisan migrate:fresh --seed` dan `php artisan test` secara keseluruhan.

---

## 5. Git Workflow & Auto-Push Protocol (WAJIB)

Seluruh perubahan kode **HANYA boleh di-commit dan di-push ke branch pengembangan (non-`main`/non-`master`)**. Setiap kali kamu menyelesaikan **1 Fase** secara utuh, jalankan protokol berikut secara otomatis:

1. **Branch Guard (Wajib Cek Sebelum Commit):**
   - Periksa branch aktif dengan `git branch --show-current`.
   - **DILARANG keras melakukan commit jika branch aktif adalah `main` atau `master`.**
   - Jika sedang berada di `main` atau `master`, buat dan pindah ke branch pengembangan terlebih dahulu sebelum melakukan commit:
     - Bisa menggunakan satu branch pengembangan berkelanjutan (`git checkout -b dev`), **ATAU**
     - Membuat branch khusus per fase (misal: `git checkout -b feat/phase-1-database`, `feat/phase-2-transaction-engine`, dst. dari branch base yang sesuai).
2. **Quality Gate (Wajib Lulus Sebelum Commit):**
   - Jalankan `php artisan test` di terminal. **DILARANG keras melakukan commit atau push jika ada test yang gagal atau sintaks PHP/Blade error.**
   - Jalankan `git status` untuk memastikan tidak ada file `.env`, file log sementara, atau kredensial rahasia yang ikut masuk ke dalam *staging area*.
3. **Standar Pesan Commit (Conventional Commits):**
   - Gunakan pesan commit yang jelas dan terstruktur sesuai fase yang baru saja diselesaikan:
     - **Fase 1:** `feat(db): setup migrations, models, immutability guards, and initial seeder`
     - **Fase 2:** `feat(tx): implement atomic stock transaction service with idempotency and locking`
     - **Fase 3:** `feat(items): add item master CRUD, stock card view, and operational dashboard`
     - **Fase 4:** `feat(ledger): add stock in/out and correction forms with double-submit protection`
     - **Fase 5:** `feat(report): add monthly stock recap report with print view and CSV export`
     - **Fase 6:** `docs(readme): finalize project documentation and end-to-end verification`
4. **Eksekusi Commit & Push Otomatis ke Branch:**
   - Pastikan branch aktif bukan `main` dan bukan `master`, lalu jalankan:
     ```bash
     git add .
     git commit -m "<pesan_commit_sesuai_fase>"
     git push -u origin $(git branch --show-current)
     ```
   - Jika `git push` gagal karena masalah jaringan atau remote belum dikonfigurasi, laporkan pesan errornya secara jujur kepada pengguna setelah commit lokal berhasil disimpan.
   - Laporkan nama branch, ringkasan perubahan, hasil test, dan hash commit yang baru saja di-push sebelum melanjutkan ke fase berikutnya.

---

## 6. Checklist Sebelum Menyatakan Seluruh Proyek Selesai

Sebelum mengakhiri sesi pengerjaan di Fase 6, AI Agent wajib memverifikasi:
- [ ] Seluruh route aplikasi terlindungi middleware `auth`.
- [ ] `php artisan migrate:fresh --seed` berjalan mulus dan menghasilkan data contoh lintas bulan.
- [ ] `php artisan test` lulus 100% untuk semua pengujian integritas stok.
- [ ] Tidak ada tombol atau endpoint untuk mengedit maupun menghapus transaksi.
- [ ] Seluruh label UI, pesan sukses, dan pesan error menggunakan Bahasa Indonesia yang jelas.
- [ ] Semua commit bertahap dari Fase 1 hingga Fase 6 tersimpan rapi di branch pengembangan (bukan direct commit ke `main`/`master`) dan sudah di-push ke GitHub.