# 📦 Aplikasi Gudang — Sistem Manajemen Inventaris

Aplikasi berbasis web untuk mengelola inventaris gudang, dibangun dengan **Laravel 13**.

---

## 🚀 Cara Menjalankan Aplikasi

### Kebutuhan Awal
Pastikan sudah terinstall:
- **PHP** versi 8.3 atau lebih baru
- **Composer**
- **Node.js** & **npm**
- **MySQL** (pakai XAMPP)
- **HeidiSQL**
- **Herd Laravel**

---

### Langkah-langkah

**1. Clone / Download project ini**
```bash
git clone <url-repository>
cd gudang
```

**2. Install dependensi**
```bash
composer install
npm install
```

**3. Salin file konfigurasi & buat App Key**
```bash
cp .env.example .env
php artisan key:generate
```

**4. Sesuaikan konfigurasi database**

Buka file `.env`, lalu sesuaikan bagian ini:
```env
DB_DATABASE=db_test_avatar
DB_USERNAME=root
DB_PASSWORD=----(tidak ada password)
```

**5. Jalankan migrasi & seeder**
```bash
php artisan migrate --seed
```

**6. Jalankan aplikasi**
```bash
composer run dev
```

Buka browser dan akses: **http://gudang.test**

---

## 🔑 Akun Default

| Role  | Username | Password |
|-------|----------|----------|
| Admin | `admin`  | `123`    |
| User  | `user`   | `123`    |

---

## 📖 Dokumentasi Lengkap

Lihat file [DOKUMENTASI_APLIKASI.md](DOKUMENTASI_APLIKASI.md) untuk penjelasan lengkap mengenai fitur, struktur kode, dan alur aplikasi.
