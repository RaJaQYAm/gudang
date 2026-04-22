# Inventory Management System (Sistem Inventaris Mini)

Aplikasi Web Inventory Management System yang dibangun dengan Laravel, Bootstrap 5, dan MySQL untuk mengelola inventaris barang dengan fitur CRUD lengkap, transaksi, dan dashboard.

## 🚀 Fitur Utama

- **Dashboard**: Menampilkan total barang, kategori, transaksi, dan grafik transaksi 7 hari terakhir
- **Manajemen Barang**: CRUD barang lengkap dengan pencarian dan pagination
- **Manajemen Kategori**: CRUD kategori dengan relasi ke barang
- **Transaksi**: Pembuatan transaksi dengan pengurangan stok otomatis
- **Authentication**: Login system dengan role-based access (Admin & User)
- **Responsive Design**: UI yang responsif dengan Bootstrap 5

## 🛠️ Teknologi yang Digunakan

- **Backend**: Laravel 11
- **Database**: MySQL / MariaDB
- **Frontend**: Blade Templating Engine + Bootstrap 5 + Chart.js
- **Authentication**: Laravel Auth (Custom)
- **Validation**: Laravel FormRequest

## 📋 Requirement

- PHP 8.2 atau lebih tinggi
- Composer
- MySQL / MariaDB
- Node.js (optional, untuk development)

## 💻 Instalasi & Setup

### 1. Clone atau Extract Project

```bash
cd path/to/gudang
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Setup Environment

```bash
cp .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_avatar_test
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Buat Database

Buat database baru di MySQL dengan nama `db_avatar_test`:

```sql
CREATE DATABASE db_avatar_test;
```

### 6. Run Migration & Seeder

```bash
php artisan migrate --seed
```

Ini akan membuat semua tabel dan mengisi data demo:
- **Admin**: username `admin`, password `123`
- **User**: username `user`, password `123`
- Sample kategori, barang, dan transaksi

## 🎯 Menjalankan Aplikasi

### Development Server

```bash
php artisan serve
```

Kemudian buka browser dan akses: `http://127.0.0.1:8000`

Atau jika menggunakan Laravel Herd:
```bash
cd gudang
herd open
```

## 📊 Struktur Database

### Tabel: users
```
- id (PK)
- username (Unique)
- password (Hashed)
- role (admin/user)
- timestamps
```

### Tabel: tabel_kategori
```
- id (PK)
- nama_kategori (Unique)
- timestamps
```

### Tabel: tabel_barang
```
- id (PK)
- nama_barang
- stok
- kategori_id (FK)
- timestamps
```

### Tabel: transaksi
```
- id (PK)
- barang_id (FK)
- user_id (FK)
- jumlah
- tanggal_transaksi
- timestamps
```

## 🔐 Sistem Login

### Akun Demo

| Username | Password | Role |
|----------|----------|------|
| admin | 123 | Admin |
| user | 123 | User |

### Fitur Berdasarkan Role

**Admin:**
- ✅ CRUD Barang
- ✅ CRUD Kategori
- ✅ CRUD Transaksi
- ✅ Akses Penuh Dashboard

**User:**
- ✅ Lihat Barang (Read Only)
- ✅ Lihat Kategori (Read Only)
- ✅ Buat Transaksi
- ✅ Lihat Transaksi

## 📁 Struktur Folder

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── BarangController.php
│   │   ├── KategoriController.php
│   │   └── TransaksiController.php
│   └── Requests/
│       ├── StoreKategoriRequest.php
│       ├── StoreBarangRequest.php
│       └── StoreTransaksiRequest.php
├── Models/
│   ├── User.php
│   ├── Kategori.php
│   ├── Barang.php
│   └── Transaksi.php
└── Providers/

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 0001_01_01_000001_create_cache_table.php
│   ├── 0001_01_01_000002_create_jobs_table.php
│   ├── 2024_01_01_000003_create_tabel_kategori.php
│   ├── 2024_01_02_000003_create_tabel_barang.php
│   └── 2024_01_03_000003_create_transaksi.php
└── seeders/
    └── DatabaseSeeder.php

resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php
│   ├── auth/
│   │   └── login.blade.php
│   ├── dashboard.blade.php
│   ├── barang/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── kategori/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   └── transaksi/
│       ├── index.blade.php
│       └── create.blade.php

routes/
└── web.php
```

## 🔄 Relasi Model

```
User (1) ──→ (Many) Transaksi
Kategori (1) ──→ (Many) Barang
Barang (1) ──→ (Many) Transaksi
```

## 📝 Fitur Detail

### 1. Dashboard
- Menampilkan card statistik: Total Barang, Total Kategori, Total Transaksi
- Grafik transaksi 7 hari terakhir menggunakan Chart.js
- Informasi sistem dan barang stok rendah
- Riwayat transaksi terbaru

### 2. Manajemen Barang
- **Index**: Tampilkan semua barang dengan pagination (10 per halaman)
- **Search**: Cari barang berdasarkan nama
- **Create**: Form tambah barang dengan kategori dropdown
- **Edit**: Form edit barang dengan info detail
- **Delete**: Hapus barang dengan konfirmasi
- **Status Stok**: Visual indicator stok (Tersedia, Stok Rendah, Habis)

### 3. Manajemen Kategori
- **CRUD Lengkap**: Create, Read, Update, Delete
- **Unique Validation**: Nama kategori tidak boleh sama
- **Tampilkan Jumlah Barang**: Berapa barang dalam setiap kategori
- **Pagination**: 10 kategori per halaman

### 4. Transaksi
- **Create**: Form pemilihan barang dan jumlah
- **Auto Decrement Stok**: Stok barang otomatis berkurang setelah transaksi
- **Validasi Stok**: Cegah transaksi jika stok tidak cukup
- **Riwayat**: Tampilkan semua transaksi dengan informasi barang, user, dan tanggal
- **Pagination**: 10 transaksi per halaman

### 5. Authentication
- **Login**: Username & password validation
- **Session Management**: Session berlaku 120 menit
- **Logout**: Logout dengan session invalidate
- **Protected Routes**: Middleware 'auth' untuk route yang dilindungi

## ✅ Validation Rules

### Barang
```
- nama_barang: required, string
- stok: required, integer, min:0
- kategori_id: required, exists in tabel_kategori
```

### Kategori
```
- nama_kategori: required, string, unique in tabel_kategori
```

### Transaksi
```
- barang_id: required, exists in tabel_barang
- jumlah: required, integer, min:1
```

## 🎨 UI/UX Features

- **Sidebar Navigation**: Navigasi menu dengan active indicator
- **Flash Messages**: Success dan error messages yang clear
- **Responsive Tables**: Table dengan scroll horizontal di mobile
- **Pagination**: Bootstrap pagination components
- **Icons**: Font Awesome icons untuk better UX
- **Status Badges**: Visual status indicator untuk stok barang
- **Form Validation**: Real-time validation feedback
- **Confirmation Dialog**: Konfirmasi sebelum delete

## 🐛 Troubleshooting

### Database Connection Error
- Pastikan MySQL service berjalan
- Cek konfigurasi di file `.env`
- Pastikan database `db_avatar_test` sudah dibuat

### Migration Error
- Jalankan `php artisan migrate:reset` untuk reset database
- Kemudian jalankan `php artisan migrate --seed` kembali

### Session Tidak Tersimpan
- Jalankan `php artisan cache:clear`
- Jalankan `php artisan config:clear`

### Cannot Find Models
- Jalankan `composer dumpautoload`

## 📝 Notes untuk Pengembang

- Kode ditulis dengan clean code principle untuk kemudahan pemahaman
- Menggunakan Eloquent ORM untuk database queries
- Menggunakan FormRequest untuk validation
- Middleware digunakan untuk route protection
- Flash messages untuk user feedback
- Pagination di semua index views

## 🤝 Tips Penggunaan

1. **Backup Database**: Backup database sebelum menjalankan migration besar
2. **Clear Cache**: Jika ada perubahan konfigurasi, jalankan cache clear
3. **Check Logs**: Lihat file `storage/logs/laravel.log` untuk debug
4. **Test Login**: Selalu test login functionality setelah setup

## 📞 Support

Untuk pertanyaan atau issues, silahkan buat issue di repository atau hubungi tim development.

## 📄 License

Project ini adalah bagian dari pembelajaran SMK dan dapat digunakan untuk keperluan edukasi.

---

**Created**: 2024
**Version**: 1.0.0
**Status**: Production Ready
