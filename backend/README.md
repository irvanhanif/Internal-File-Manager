# File Management System - Backend

Repositori ini berisi kode backend untuk aplikasi sistem manajemen berkas internal berbasis web. Backend ini dibangun menggunakan Laravel 11 dengan API RESTful, menyediakan kontrol autentikasi, manajemen folder dan file bertingkat, pembagian akses departemen, serta error handling terpusat.

## Fitur Utama

- **Autentikasi API**: Menggunakan Laravel Sanctum dengan token-based authentication.
- **Manajemen Folder**: Mendukung struktur folder bertingkat (hierarki parent-child) dengan pencegahan referensi memutar (circular references).
- **Manajemen File**: Unggah, perbarui metadata, unduh, dan hapus file. File dapat diletakkan di root directory atau di dalam sub-folder tertentu.
- **Pembagian Departemen**: Dokumen dapat disaring berdasarkan departemen tertentu.
- **Akses Berbasis Role**: Memisahkan izin antara `admin` (kontrol penuh terhadap semua berkas, departemen, dan pengguna) serta `viewer` (hanya melihat dan mengunduh berkas).
- **Error Handling Terpusat**: Seluruh respon error (not found, validasi, unauthorized) memiliki format JSON yang konsisten.

## Persyaratan Sistem

Sebelum menjalankan aplikasi backend, pastikan server lokal Anda telah terpasang:
- **PHP**: versi `8.2.x` atau lebih tinggi
- **Composer**: versi `2.2.x` atau lebih tinggi
- **Database**: PostgreSQL (direkomendasikan versi `13` atau versi terbaru)

## Teknologi

- **Framework**: Laravel 11.x
- **Database**: PostgreSQL (Development & Production)
- **Pengujian**: PHPUnit / Artisan Test Tool
- **Autentikasi**: Laravel Sanctum

## Panduan Instalasi & Menjalankan Project

### 1. Kloning Repositori & Masuk ke Folder
Pastikan Anda sudah berada di folder root backend:
```bash
cd backend
```

### 2. Instalasi Dependensi
Instal seluruh paket dependensi PHP menggunakan Composer:
```bash
composer install
```

### 3. Setup Environment File
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` yang baru dibuat, lalu sesuaikan konfigurasi database PostgreSQL Anda:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nama_database_anda
DB_USERNAME=username_anda
DB_PASSWORD=password_anda
```

### 4. Generate Application Key
Jalankan perintah berikut untuk membuat key enkripsi aplikasi:
```bash
php artisan key:generate
```

### 5. Jalankan Migrasi & Database Seeder
Buat skema tabel dan masukkan data awal (departemen dan akun uji coba) ke dalam database:
```bash
php artisan migrate --seed
```

### 6. Jalankan Server Lokal
Nyalakan server development Laravel:
```bash
php artisan serve
```
Backend sekarang dapat diakses secara default di alamat `http://localhost:8000`.

---

## Data Akun Uji Coba

Gunakan kredensial berikut untuk masuk melalui halaman login di frontend:

### 1. Akun Admin (Full Access)
- **Email**: `admin@example.com`
- **Password**: `password`

### 2. Akun Viewer (Read-only Access)
- **Email**: `test@example.com`
- **Password**: `password`
