# File Management System - Frontend

Repositori ini berisi kode frontend untuk aplikasi sistem manajemen berkas internal. Tampilan web dirancang dengan estetika modern minimalis, menggunakan tata letak panel samping (sidebar) dan navigasi folder (breadcrumbs).

## Fitur Utama

- **Dashboard Statistik**: Menampilkan total berkas, folder, departemen, serta daftar aktivitas terbaru.
- **Navigasi Folder & Breadcrumbs**: Membuka sub-folder secara dinamis lengkap dengan bar navigasi penunjuk folder.
- **Pencarian & Saringan Terintegrasi**: Mencari nama berkas dan menyaring berdasarkan departemen secara real-time.
- **Unggah Berkas Cepat**: Area drag-and-drop berkas interaktif lengkap dengan panel pemantau status kemajuan unggahan.
- **Pratinjau Berkas Langsung**: Layar pratinjau instan untuk melihat isi dokumen gambar dan PDF.
- **Manajemen Departemen & Akun**: Pengelolaan akses departemen dan hak peran pengguna (khusus Admin).
- **Tampilan Modern & Responsif**: Antarmuka responsif menggunakan Tailwind CSS v4, lengkap dengan scrollbar kustom tipis, dropdown kustom, dan modal dialog interaktif.

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan komputer Anda memenuhi syarat minimum berikut:
- **Node.js**: versi `18.0.0` ke atas (direkomendasikan versi `20.x` LTS)
- **Yarn**: versi `1.22.x` atau versi terbaru

## Teknologi

- **Framework**: Vue 3 (Composition API)
- **Build Tool**: Vite 8
- **State Management**: Pinia (Auth Store)
- **Routing**: Vue Router
- **HTTP Client**: Axios (dengan Interceptor Autentikasi)
- **CSS Framework**: Tailwind CSS v4
- **Ikon**: Lucide Vue Next

## Panduan Instalasi & Menjalankan Project

### 1. Masuk ke Folder Frontend
Buka terminal dan arahkan to folder frontend:
```bash
cd frontend
```

### 2. Instalasi Node Modules
Instal seluruh paket dependensi JavaScript menggunakan Yarn:
```bash
yarn install
```

### 3. Setup Environment File
Salin file `.env.example` menjadi `.env` untuk mengatur alamat API backend:
```bash
cp .env.example .env
```
Secara default, file `.env` akan berisi alamat server lokal Laravel:
```env
VITE_API_BASE_URL=http://localhost:8000/api
```

### 4. Jalankan Aplikasi dalam Mode Development
Mulai server development lokal:
```bash
yarn dev
```
Buka browser Anda dan akses alamat yang tertera di terminal (biasanya `http://localhost:5173`).

### 5. Build untuk Produksi (Opsional)
Jika ingin melakukan build bundle file HTML/JS/CSS yang siap dideploy ke server produksi:
```bash
yarn build
```
Hasil build akan tersimpan di dalam folder `dist/`.

---

## Data Akun Uji Coba

Gunakan kredensial berikut untuk login:

### 1. Akun Admin
- **Email**: `admin@example.com`
- **Password**: `password`

### 2. Akun Viewer
- **Email**: `test@example.com`
- **Password**: `password`
