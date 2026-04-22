# 🚀 QUICK START GUIDE - Inventory Management System

## ⚡ Instalasi Cepat (5 Menit)

### 1. Persiapan Database
```bash
# Buat database di MySQL
CREATE DATABASE db_avatar_test;
```

### 2. Clone & Install Dependencies
```bash
cd c:\Users\RAJA MAHENDRA\Herd\gudang
composer install
```

### 3. Konfigurasi Environment
File `.env` sudah dikonfigurasi dengan:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=db_avatar_test
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Key
```bash
php artisan key:generate
```

### 5. Run Migration & Seeder
```bash
php artisan migrate:fresh --seed
```

### 6. Jalankan Server
```bash
php artisan serve
```

Buka: **http://127.0.0.1:8000**

## 🔑 Demo Login Credentials

| Username | Password | Role  |
|----------|----------|-------|
| admin    | 123      | Admin |
| user     | 123      | User  |

## 👤 Perbedaan Akses

### Admin (username: admin)
✅ CRUD Barang (Create, Read, Update, Delete)
✅ CRUD Kategori
✅ CRUD Transaksi
✅ Full Dashboard Access

### User (username: user)
✅ View Barang (Read Only)
✅ View Kategori (Read Only)
✅ Create Transaksi (Hanya Buat)
✅ View Transaksi History
❌ Tidak bisa Edit/Delete Barang atau Kategori

## 📊 Data Sample

Setelah seeding, database akan berisi:
- **4 Kategori**: Elektronik, Furniture, Makanan & Minuman, Pakaian
- **6 Barang** dengan stok default
- **5 Sample Transaksi** untuk testing

## 🛣️ Fitur Utama

### 1. Dashboard
- Statistik total barang, kategori, transaksi
- Grafik transaksi 7 hari terakhir
- Info barang dengan stok rendah
- Riwayat transaksi terbaru

### 2. Manajemen Barang
- **List Barang**: Tampilkan semua barang dengan search
- **Tambah Barang**: Form dengan kategori dropdown
- **Edit Barang**: Update nama, kategori, stok
- **Hapus Barang**: Delete dengan konfirmasi
- Status Stok: Visual indicator (Tersedia, Stok Rendah, Habis)

### 3. Manajemen Kategori
- CRUD kategori lengkap
- Tampilkan jumlah barang per kategori
- Validasi unique nama kategori

### 4. Transaksi
- Buat transaksi dengan pilih barang & jumlah
- Auto decrement stok setelah transaksi
- Cek stok availability sebelum transaksi
- View riwayat transaksi dengan JOIN tabel

## 🗂️ File-File Penting

```
Controllers:
- AuthController.php (Login/Logout)
- DashboardController.php
- BarangController.php
- KategoriController.php
- TransaksiController.php

Models:
- User.php
- Kategori.php
- Barang.php
- Transaksi.php

Views:
- resources/views/layouts/app.blade.php (Main Layout)
- resources/views/auth/login.blade.php (Login Page)
- resources/views/dashboard.blade.php
- resources/views/barang/ (Barang Views)
- resources/views/kategori/ (Kategori Views)
- resources/views/transaksi/ (Transaksi Views)

Routes:
- routes/web.php (Semua route definitions)

Middleware:
- app/Http/Middleware/AdminOnly.php (Admin protection)
```

## 🔍 Testing Checklist

### Login Test
- [ ] Login dengan admin (admin/123)
- [ ] Login dengan user (user/123)
- [ ] Invalid login harus error

### Barang Test (Admin Only)
- [ ] List barang muncul
- [ ] Search barang working
- [ ] Tambah barang berhasil
- [ ] Edit barang berhasil
- [ ] Hapus barang working

### Kategori Test (Admin Only)
- [ ] List kategori muncul
- [ ] Tambah kategori berhasil
- [ ] Edit kategori berhasil
- [ ] Duplicate nama kategori error
- [ ] Hapus kategori working

### Transaksi Test (All Users)
- [ ] List transaksi muncul
- [ ] Buat transaksi berhasil
- [ ] Stok berkurang setelah transaksi
- [ ] Stok tidak cukup error muncul
- [ ] Riwayat transaksi tampil dengan benar

### User Role Test
- [ ] User tidak bisa akses tambah barang
- [ ] User tidak bisa akses edit/delete barang
- [ ] User tidak bisa akses kategori management
- [ ] User bisa buat transaksi
- [ ] User bisa lihat barang dan transaksi

## ⚙️ Troubleshooting

### Problem: Database Connection Error
```
Solution: 
1. Cek MySQL service running
2. Verify .env database settings
3. Create database: CREATE DATABASE db_avatar_test;
```

### Problem: Table not exists
```
Solution: Run migration
php artisan migrate:fresh --seed
```

### Problem: Login tidak working
```
Solution:
1. Clear cache: php artisan cache:clear
2. Clear session: php artisan session:forget
3. Check Users table has data from seeder
```

### Problem: Stok tidak berkurang
```
Solution:
1. Check Transaksi controller store logic
2. Verify barang->decrement working
3. Check database transaksi table insert
```

## 📝 Tips Pengembangan

1. **Testing Locally**: Gunakan `php artisan tinker` untuk test queries
2. **Database**: Backup sebelum run `migrate:fresh`
3. **Logs**: Check `storage/logs/laravel.log` untuk debug
4. **Clear Cache**: Jika ada perubahan config jalankan `php artisan config:clear`

## 📚 Resource Links

- Laravel Docs: https://laravel.com/docs
- Blade Template: https://laravel.com/docs/blade
- Eloquent ORM: https://laravel.com/docs/eloquent
- Bootstrap 5: https://getbootstrap.com

## 🎓 Untuk Pembelajaran SMK

Project ini menggunakan:
- ✅ Clean Code principles
- ✅ MVC pattern
- ✅ Eloquent relationships
- ✅ Form validation
- ✅ Middleware & security
- ✅ Responsive UI
- ✅ Pagination
- ✅ Flash messages

Cocok untuk pembelajaran pemrograman web profesional!

---

**Status**: ✅ Ready untuk Production
**Version**: 1.0.0
**Last Updated**: 2024

Untuk pertanyaan, lihat file README_INVENTORY.md untuk dokumentasi lengkap.
