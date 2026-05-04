===========================================================
      OPEN API VENDOR / SUPPLIER (PO & BOOKING SYSTEM)
===========================================================

# DESKRIPSI PROJECT
Project ini adalah REST API yang dibangun menggunakan Laravel 11 untuk 
sistem pengelolaan Purchase Order (PO) dan Booking jadwal pengiriman 
bagi Vendor/Supplier.

# REQUIREMENTS SERVER
- PHP >= 8.2
- Composer
- MySQL / MariaDB

# LANGKAH-LANGKAH MENJALANKAN PROJECT
1. Ekstrak file project dan masuk ke direktori project melalui terminal/CMD.
2. Jalankan perintah instalasi dependency:
   composer install
3. Salin file environment:
   cp .env.example .env
4. Konfigurasi Database di file .env:
   Atur DB_DATABASE, DB_USERNAME, dan DB_PASSWORD sesuai database lokal Anda.
5. Generate Application Key:
   php artisan key:generate
6. Jalankan Migrasi Database & Seeder (Fake Data):
   php artisan migrate --seed
7. Jalankan Server Lokal:
   php artisan serve
8. Akses Dokumentasi UI:
   Buka http://localhost:8000 di browser untuk melihat dokumentasi endpoint.

# AKUN TESTING (DARI SEEDER)
- Email    : vendor@rkm.co.id
- Password : password123

# PANDUAN TESTING DI POSTMAN

1. LOGIN (AUTH)
   - Method : POST
   - URL    : http://localhost:8000/api/login
   - Body (JSON) : 
     {
        "email": "vendor@rkm.co.id",
        "password": "password123"
     }
   - Copy "token" dari response untuk digunakan di request selanjutnya.

2. GET PURCHASE ORDER (PO)
   - Method : GET
   - URL    : http://localhost:8000/api/vendor/po?limit=10&page=1
   - Auth   : Pilih tab "Auth" -> "Bearer Token" -> Paste token Anda.
   - Header : Tambahkan Key "Accept" dengan Value "application/json".

3. CREATE BOOKING
   - Method : POST
   - URL    : http://localhost:8000/api/vendor/booking
   - Auth   : Bearer Token (Gunakan token login).
   - Body (JSON) :
     {
        "no_po": "PO123456",
        "tanggal": "2026-05-10",
        "jam": "10:00",
        "qty_kirim": 50,
        "no_kendaraan": "B1234XYZ",
        "driver": "Budi"
     }

# FITUR VALIDASI (BUSINESS LOGIC)
- Security: Vendor hanya bisa melihat & memboking PO milik sendiri.
- Validasi Qty: Qty kirim tidak boleh melebihi sisa qty pada PO.
- Validasi Waktu: Tidak boleh memilih tanggal lampau (masa lalu).
- Validasi Slot: Mencegah duplikasi jadwal (tanggal & jam yang sama).

===========================================================
  HAIKAL AHMAD RIDHA - MAY 2026                            
===========================================================