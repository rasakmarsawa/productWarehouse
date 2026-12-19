# [Product Warehouse]


 ## 1. Cara Menjalankan
 - Tech stack dan versi:
        Laravel 13 
        SQLite/ MySQL/ PostgreSQL 
        Laravel Blade 
        Tailwind CSS 
        Alpine.js 
        Laravel Breeze
 - Prasyarat yang harus terinstall:
        Server PHP 8.2
        Compose 2.x
        Node.js 18+/20+
        npm
        git
        MySQL 8.0+ or PostgreSQL 15+

        clone source code dari repository github
```bash
git clone https://github.com/rasakmarsawa/productWarehouse.git
```        

        masuk ke directory source code
```bash
cd productWarehouse
```    
        jalankan instalasi dependency seperti berikut
```bash
composer install
npm install && npm run build
```

 - Cara mengisi konfigurasi (.env):

        copy .env.example menjadi file baru bernama .env
```bash
cp .env.example .env
php artisan key:generate
```        

        generate key aplikasi
```bash
php artisan key:generate
```
      
        sesuaikan konfigurasi  database pada file .env dengan konfigurasi database anda
```env
DB_CONNECTION=mysql
DB_HOST={host server mysql}
DB_PORT={port server mysql}
DB_DATABASE={nama database}
DB_USERNAME={username akun server mysql}
DB_PASSWORD={password akun terkair server mysql}
```

 - Cara menyiapkan database:

        jalankan perintah migrasi dan seed database.
```bash
php artisan migrate:fresh --seed
```

        jika ingin tanpa seed database, jalankan perintah migrasi saja        
```bash
php artisan migrate:fresh
```        

 - Cara menjalankan aplikasi:

        jalankan server
```bash
php artisan serve
```

        buka aplikasi di 'http://localhost:8000'

 ## 2. Akun Uji Coba
 | Role  | Email                | Password | Yang bisa dilakukan    |
 | owner | hendra@tokoatk.test  | password | all feature            |
 | staff | budi@tokoatk.test    | password | all feature            |
 | staff | siti@tokoatk.test    | password | all feature            |
 | staff | agus@tokoatk.test    | password | all feature            |

 ## 3. Keputusan dan Asumsi
 Kenapa memilih kasus ini:
 Selain mengharuskan untuk menyelesaikan persoalan race condition, multiple request yang sama dan audit trail, Kasus ini juga mengharuskan saya memberikan solusi bukan hanya untuk mencatat jumlah saldo barang terakhir, tetapi harus mencatat perkembangan saldo barang tiap harinya dengan transaksi yang jelas seperti sebuah buku besar. Ini bertujuan agar perhitungan akhir bulan dan jumlah saldo awal bulan bisa konsisten.

 | Hal yang kurang jelas | Keputusan saya | Alasannya |
 | transaksi koreksi apakah membatalkan transaksi yang salah dengan transaksi pembatalan dulu atau hanya menyesuaikan jumlah barang | hanya menyesuaikan jumlah barang | agar tidak perlu banyak menyimpan transaksi apalagi dengan kemungkinan user bisa salah input berkali-kali |
 | siapa saja yang bisa mengkoreksi transaksi | semua orang | dengan audit trail yang jelas, sudah tidak diperlukan lagi locking satu transaksi hanya bisa di koreksi oleh pembuatnya saja |
 | barang apakah hanya boleh memiliki satu satuan saja | satu saja | penggunaan satuan terkecil suatu barang bisa memudahkan perhitungan dan pembacaan pengguna jadi lebih jelas tanpa di bagian reporting. User tidak perlu menghitung dan mengingat konversi semua satuan yang tersedia |
 | kode barang auto generate atau tidak | tidak | agar user bisa flexibel mengkategorikan barang dengan kode barangnya |


 ## 4. Yang Belum Selesai
 Bagian yang belum selesai atau masih bermasalah (kalau ada):
    Frontend mungkin bisa diperbaiki lagi
    Concurrency dan race condition perlu di test ulang