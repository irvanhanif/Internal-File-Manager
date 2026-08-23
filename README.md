# Internal File Management System

Repositori ini berisi kode aplikasi Sistem Manajemen Berkas Internal berbasis web. Proyek ini dikonsolidasikan ke dalam struktur monorepo terpadu yang memisahkan aplikasi Backend (API RESTful Laravel) dan Frontend (Single Page Application Vue 3).

## Struktur Repositori

```text
/ (Repository Root)
├── backend/            # RESTful API Laravel 11 (Port Default: 8000)
└── frontend/           # SPA Vue 3 + Tailwind CSS v4 (Port Default: 5173)
```

---

## Fitur Utama

- **Autentikasi API**: Menggunakan Laravel Sanctum dengan token-based authentication.
- **Akses Berbasis Role**: Memisahkan izin antara `admin` (kontrol penuh terhadap semua berkas, departemen, dan pengguna) serta `viewer` (hanya melihat dan mengunduh berkas).
- **Manajemen Folder**: Mendukung struktur folder bertingkat (hierarki parent-child) dengan breadcrumbs navigasi dinamis serta pencegahan referensi memutar (circular references).
- **Manajemen File**: Unggah dengan area drag-and-drop interaktif, panel pemantau status kemajuan unggahan, pratinjau instan untuk PDF/gambar, serta unduh/hapus file.
- **Pembagian Departemen**: Filter dokumen dan folder berdasarkan divisi/departemen tertentu secara real-time.
- **Error Handling Terpusat**: Seluruh respon error dari API terformat secara konsisten dalam struktur JSON.

---

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan komputer/server lokal Anda memiliki:
* **PHP**: versi `8.2.x` atau lebih tinggi
* **Composer**: versi `2.2.x` atau lebih tinggi
* **Node.js**: versi `18.0.0` ke atas (direkomendasikan versi `20.x` LTS)
* **Database**: PostgreSQL (direkomendasikan versi `13` atau versi terbaru) / SQLite untuk development lokal sederhana.

---

## Panduan Instalasi & Menjalankan Project

Jalankan terminal dari root direktori repositori ini:

### 1. Setup Backend (Laravel)

1. **Masuk ke folder backend**:
   ```bash
   cd backend
   ```
2. **Instal dependensi PHP**:
   ```bash
   composer install
   ```
3. **Konfigurasi Environment**:
   Salin `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` baru tersebut dan sesuaikan konfigurasi database Anda. Contoh untuk PostgreSQL:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=file_management_system
   DB_USERNAME=username
   DB_PASSWORD=password
   ```
4. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```
5. **Jalankan Migrasi & Database Seeder**:
   ```bash
   php artisan migrate --seed
   ```
6. **Jalankan Server API**:
   ```bash
   php artisan serve
   ```
   Server backend akan aktif di `http://localhost:8000`.

---

### 2. Setup Frontend (Vue 3)

Buka terminal baru di direktori root repositori ini:

1. **Masuk ke folder frontend**:
   ```bash
   cd frontend
   ```
2. **Instal dependensi JavaScript**:
   ```bash
   npm install   # atau yarn install
   ```
3. **Konfigurasi Environment**:
   Salin `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Secara default file `.env` akan mengarah ke API Laravel di port 8000:
   ```env
   VITE_API_BASE_URL=http://localhost:8000/api
   ```
4. **Jalankan Server Development**:
   ```bash
   npm run dev   # atau yarn dev
   ```
   Aplikasi frontend akan aktif di `http://localhost:5173`. Buka alamat tersebut di browser Anda.

---

## Data Akun Uji Coba

Gunakan kredensial berikut untuk masuk ke aplikasi saat pengujian:

### 1. Akun Admin (Full Access)
* **Email**: `admin@example.com`
* **Password**: `password`

### 2. Akun Viewer (Read-only Access)
* **Email**: `test@example.com`
* **Password**: `password`
