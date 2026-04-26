# 📚 Dokumentasi Aplikasi Gudang - Sistem Manajemen Inventaris

## 📖 Daftar Isi
1. [Pengenalan Aplikasi](#pengenalan-aplikasi)
2. [Struktur Folder & File](#struktur-folder--file)
3. [Database Schema](#database-schema)
4. [Models dan Relationships](#models-dan-relationships)
5. [Routes dan URL](#routes-dan-url)
6. [Controllers dan Fungsi-Fungsinya](#controllers-dan-fungsi-fungsinya)
7. [Views (Template)](#views-template)
8. [Form Validation](#form-validation)
9. [Middleware](#middleware)
10. [User Workflows](#user-workflows)
11. [Alur Data dalam Aplikasi](#alur-data-dalam-aplikasi)

---

## Pengenalan Aplikasi

### 📝 Apa itu Aplikasi Gudang?

Aplikasi **Gudang** adalah sistem manajemen inventaris berbasis web yang dibangun menggunakan **Laravel 11** dan **Blade Template Engine**. Aplikasi ini dirancang untuk:

- 📦 **Mengelola barang** di gudang/warehouse
- 📂 **Mengorganisir barang** berdasarkan kategori
- 👥 **Mencatat transaksi** penarikan barang oleh pengguna
- 📊 **Menyajikan statistik** dan analitik inventaris
- 🔐 **Mengontrol akses** berdasarkan role (Admin vs User)

### 🎯 Fitur Utama

| Fitur | Admin | User |
|-------|-------|------|
| Melihat Barang | ✅ | ✅ |
| Menambah Barang | ✅ | ❌ |
| Edit/Hapus Barang | ✅ | ❌ |
| Kelola Kategori | ✅ | ❌ |
| Ambil Barang | ✅ | ✅ |
| Lihat Transaksi | ✅ | ✅ |
| Lihat Dashboard/Analytics | ✅ | ❌ |

---

## Struktur Folder & File

```
gudang/
├── app/
│   ├── Http/
│   │   ├── Controllers/          📌 Logika bisnis aplikasi
│   │   │   ├── AuthController.php
│   │   │   ├── BarangController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── KategoriController.php
│   │   │   ├── RegisterController.php
│   │   │   └── TransaksiController.php
│   │   ├── Middleware/           📌 Filter/penjaga rute
│   │   │   └── AdminOnly.php
│   │   └── Requests/             📌 Validasi form input
│   │       ├── StoreBarangRequest.php
│   │       ├── StoreKategoriRequest.php
│   │       └── StoreTransaksiRequest.php
│   └── Models/                   📌 Representasi data
│       ├── User.php
│       ├── Barang.php
│       ├── Kategori.php
│       └── Transaksi.php
│
├── database/
│   ├── migrations/               📌 Blueprint tabel database
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2024_01_01_000003_create_tabel_kategori.php
│   │   ├── 2024_01_02_000003_create_tabel_barang.php
│   │   ├── 2024_01_03_000003_create_transaksi.php
│   │   └── 2026_04_21_000000_add_status_to_transaksi.php
│   ├── seeders/                  📌 Data awal database
│   │   └── DatabaseSeeder.php
│   └── factories/                📌 Generator data untuk testing
│       └── UserFactory.php
│
├── resources/views/              📌 Template HTML (Blade)
│   ├── auth/
│   │   └── login.blade.php
│   ├── barang/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── kategori/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── transaksi/
│   │   ├── index.blade.php
│   │   └── create.blade.php
│   ├── layouts/
│   │   └── app.blade.php
│   ├── dashboard.blade.php
│   └── welcome.blade.php
│
├── routes/
│   ├── web.php                   📌 Definisi URL dan routing
│   └── console.php
│
├── config/                       📌 File konfigurasi
├── storage/                      📌 File upload & logs
├── bootstrap/                    📌 Bootstrap aplikasi
├── public/                       📌 File publik (CSS, JS)
├── composer.json                 📌 Dependency PHP
├── package.json                  📌 Dependency Node.js
└── vite.config.js               📌 Asset bundler
```

---

## Database Schema

### 📊 Entity Relationship Diagram (ERD)

```
┌─────────────┐           ┌──────────────┐
│   Users     │           │  Kategori    │
├─────────────┤           ├──────────────┤
│ id (PK)     │──1────┐   │ id (PK)      │
│ username    │       │   │ nama_kategori│
│ password    │       │   │ created_at   │
│ role        │       │   │ updated_at   │
│ created_at  │       │   └──────────────┤
│ updated_at  │       │        │1
└─────────────┤       │        │
              │       │        │
              │   Many    Many │
              │       │        │
       ┌──────┴───┐   ┌────────┴──────┐
       │Transaksi │   │    Barang     │
       ├──────────┤   ├───────────────┤
       │ id (PK)  │   │ id (PK)       │
       │barang_id │──┘│ nama_barang   │
       │ user_id  │   │ stok          │
       │ jumlah   │   │ kategori_id   │
       │tanggal_..│   │ created_at    │
       │ status   │   │ updated_at    │
       │created_at│   └───────────────┘
       │updated_at│
       └──────────┘
```

### 📋 Tabel-Tabel Database

#### 1️⃣ **Tabel `users`** - Data Pengguna
```sql
CREATE TABLE users (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```
**Isi Awal (Seeder):**
- Admin: username `admin`, password `123`
- User: username `user`, password `123`

**Fungsi:** Menyimpan data login dan role (hak akses) pengguna.

---

#### 2️⃣ **Tabel `tabel_kategori`** - Kategori Barang
```sql
CREATE TABLE tabel_kategori (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(255) UNIQUE NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```
**Fungsi:** Mengelompokkan barang ke dalam kategori (contoh: Elektronik, Makanan, dll).

---

#### 3️⃣ **Tabel `tabel_barang`** - Data Barang
```sql
CREATE TABLE tabel_barang (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nama_barang VARCHAR(255) NOT NULL,
    stok INT NOT NULL,
    kategori_id BIGINT NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (kategori_id) REFERENCES tabel_kategori(id) ON DELETE CASCADE
);
```
**Fungsi:** Menyimpan data barang beserta stok dan kategorinya.

---

#### 4️⃣ **Tabel `transaksi`** - Catatan Penarikan Barang
```sql
CREATE TABLE transaksi (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    barang_id BIGINT NOT NULL,
    user_id BIGINT NOT NULL,
    jumlah INT NOT NULL,
    tanggal_transaksi TIMESTAMP NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    approved_at TIMESTAMP NULL,
    approved_by BIGINT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (barang_id) REFERENCES tabel_barang(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```
**Fungsi:** Mencatat setiap transaksi (penarikan) barang beserta siapa yang mengambil, berapa banyak, dan kapan.

---

## Models dan Relationships

### 🏗️ Model User

**Lokasi:** [app/Models/User.php](app/Models/User.php)

```php
class User extends Model {
    protected $fillable = ['username', 'password', 'role'];
    protected $hidden = ['password'];
    protected $casts = ['password' => 'hashed'];
    
    // Relasi: 1 User bisa punya banyak Transaksi
    public function transaksi() {
        return $this->hasMany(Transaksi::class);
    }
}
```

**Properti:**
- `username` - Nama pengguna (unik)
- `password` - Password (di-hash/enkripsi)
- `role` - Tipe akses: 'admin' atau 'user'

**Relasi:**
- **hasMany(Transaksi)** - Satu user bisa punya banyak transaksi

---

### 🏗️ Model Kategori

**Lokasi:** [app/Models/Kategori.php](app/Models/Kategori.php)

```php
class Kategori extends Model {
    protected $table = 'tabel_kategori';
    protected $fillable = ['nama_kategori'];
    
    // Relasi: 1 Kategori bisa punya banyak Barang
    public function barang() {
        return $this->hasMany(Barang::class, 'kategori_id');
    }
}
```

**Properti:**
- `nama_kategori` - Nama kategori (unik)

**Relasi:**
- **hasMany(Barang)** - Satu kategori bisa punya banyak barang

---

### 🏗️ Model Barang

**Lokasi:** [app/Models/Barang.php](app/Models/Barang.php)

```php
class Barang extends Model {
    protected $table = 'tabel_barang';
    protected $fillable = ['nama_barang', 'stok', 'kategori_id'];
    
    // Relasi: Barang punya 1 Kategori
    public function kategori() {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
    
    // Relasi: 1 Barang bisa punya banyak Transaksi
    public function transaksi() {
        return $this->hasMany(Transaksi::class, 'barang_id');
    }
}
```

**Properti:**
- `nama_barang` - Nama barang
- `stok` - Jumlah stok tersedia
- `kategori_id` - ID kategori (Foreign Key)

**Relasi:**
- **belongsTo(Kategori)** - Setiap barang punya 1 kategori
- **hasMany(Transaksi)** - Satu barang bisa punya banyak transaksi

---

### 🏗️ Model Transaksi

**Lokasi:** [app/Models/Transaksi.php](app/Models/Transaksi.php)

```php
class Transaksi extends Model {
    protected $table = 'transaksi';
    protected $fillable = ['barang_id', 'user_id', 'jumlah', 'tanggal_transaksi'];
    protected $casts = ['tanggal_transaksi' => 'datetime'];
    
    // Relasi: Transaksi punya 1 Barang
    public function barang() {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
    
    // Relasi: Transaksi punya 1 User
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
```

**Properti:**
- `barang_id` - ID barang yang ditarik (Foreign Key)
- `user_id` - ID pengguna yang mengambil (Foreign Key)
- `jumlah` - Jumlah barang yang diambil
- `tanggal_transaksi` - Tanggal dan waktu transaksi

**Relasi:**
- **belongsTo(Barang)** - Setiap transaksi milik 1 barang
- **belongsTo(User)** - Setiap transaksi milik 1 user

---

## Routes dan URL

### 🛣️ Struktur Routes

**Lokasi:** [routes/web.php](routes/web.php)

#### 👤 Routes untuk Guest (Belum Login)
```
GET  /login            → AuthController@showLogin   (tampil form login)
POST /login            → AuthController@login       (proses login)
POST /register         → RegisterController@register (proses registrasi)
```

#### 🔐 Routes untuk User yang Sudah Login (Semua User)
```
POST /logout           → AuthController@logout       (logout)
GET  /                 → redirect ke /dashboard
GET  /dashboard        → DashboardController@index  (halaman utama)
GET  /barang           → BarangController@index     (lihat daftar barang)
POST /barang/{id}/take → BarangController@take      (ambil 1 barang)
GET  /transaksi        → TransaksiController@index  (lihat transaksi)
GET  /transaksi/create → TransaksiController@create (form buat transaksi)
POST /transaksi        → TransaksiController@store  (simpan transaksi baru)
```

#### 👑 Routes untuk Admin SAJA (Authenticated + Admin Role)
```
GET    /barang/create     → BarangController@create    (form tambah barang)
POST   /barang            → BarangController@store     (simpan barang baru)
GET    /barang/{id}/edit  → BarangController@edit      (form edit barang)
PUT    /barang/{id}       → BarangController@update    (update barang)
DELETE /barang/{id}       → BarangController@destroy   (hapus barang)

GET    /kategori          → KategoriController@index   (lihat kategori)
GET    /kategori/create   → KategoriController@create  (form tambah kategori)
POST   /kategori          → KategoriController@store   (simpan kategori)
GET    /kategori/{id}/edit→ KategoriController@edit    (form edit kategori)
PUT    /kategori/{id}     → KategoriController@update  (update kategori)
DELETE /kategori/{id}     → KategoriController@destroy (hapus kategori)
```

---

## Controllers dan Fungsi-Fungsinya

### 🎮 AuthController - Mengelola Login/Logout

**Lokasi:** [app/Http/Controllers/AuthController.php](app/Http/Controllers/AuthController.php)

#### Fungsi 1: `showLogin()`
```php
public function showLogin() {
    return view('auth.login');
}
```
- **Tujuan:** Menampilkan halaman form login
- **Return:** View `auth/login.blade.php`
- **Akses:** Guest (belum login)

#### Fungsi 2: `login(Request $request)`
```php
public function login(Request $request) {
    $request->validate([
        'username' => 'required|string',
        'password' => 'required|string'
    ]);
    
    if (Auth::attempt($request->only('username', 'password'))) {
        $request->session()->regenerate();
        return redirect('/dashboard');
    }
    
    return back()->withErrors(['login' => 'Username atau password salah']);
}
```
- **Tujuan:** Memproses login (validasi username & password)
- **Proses:**
  1. Validasi input username & password
  2. Cek apakah username & password cocok di database
  3. Jika cocok → redirect ke dashboard
  4. Jika tidak → kembali ke form login dengan error
- **Akses:** Guest

#### Fungsi 3: `logout(Request $request)`
```php
public function logout(Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    return redirect('/login');
}
```
- **Tujuan:** Logout pengguna
- **Proses:** Hapus session & redirect ke login
- **Akses:** Authenticated (sudah login)

---

### 📝 RegisterController - Mendaftarkan Pengguna Baru

**Lokasi:** [app/Http/Controllers/RegisterController.php](app/Http/Controllers/RegisterController.php)

#### Fungsi: `register(Request $request)`
```php
public function register(Request $request) {
    $request->validate([
        'username'              => 'required|string|unique:users|max:255',
        'password'              => 'required|string|confirmed|min:8',
        'password_confirmation' => 'required'
    ]);
    
    $user = User::create([
        'username' => $request->username,
        'password' => Hash::make($request->password),
        'role'     => 'user'
    ]);
    
    Auth::login($user);
    return redirect('/dashboard');
}
```
- **Tujuan:** Mendaftarkan pengguna baru
- **Validasi:**
  - Username harus unik dan max 255 karakter
  - Password minimal 8 karakter
  - Password harus cocok dengan konfirmasi
- **Proses:**
  1. Validasi input
  2. Buat user baru dengan role 'user'
  3. Auto-login user
  4. Redirect ke dashboard
- **Akses:** Guest

---

### 📊 DashboardController - Halaman Utama & Statistik

**Lokasi:** [app/Http/Controllers/DashboardController.php](app/Http/Controllers/DashboardController.php)

#### Fungsi: `index()`
```php
public function index() {
    $totalBarang = Barang::count();
    $totalKategori = Kategori::count();
    $totalTransaksi = Transaksi::count();
    
    if (Auth::user()->role === 'admin') {
        // Dashboard Admin
        $statistik7Hari = collect();
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = now()->subDays($i)->format('Y-m-d');
            $jumlah = Transaksi::whereDate('tanggal_transaksi', $tanggal)->count();
            $statistik7Hari->push(['tanggal' => $tanggal, 'jumlah' => $jumlah]);
        }
        
        $topBarang = Barang::orderBy('stok', 'desc')->paginate(6);
        
        return view('dashboard', [
            'totalBarang' => $totalBarang,
            'totalKategori' => $totalKategori,
            'totalTransaksi' => $totalTransaksi,
            'statistik7Hari' => $statistik7Hari,
            'topBarang' => $topBarang
        ]);
    }
    
    return view('dashboard', [
        'totalBarang' => $totalBarang,
        'totalKategori' => $totalKategori,
        'totalTransaksi' => $totalTransaksi
    ]);
}
```
- **Tujuan:** Menampilkan dashboard dengan statistik
- **Untuk Admin:**
  - Total barang, kategori, transaksi
  - Statistik transaksi 7 hari terakhir
  - Top 6 barang dengan stok terbanyak (paginated)
- **Untuk User Biasa:**
  - Hanya total barang, kategori, transaksi
- **Akses:** Authenticated

---

### 📦 BarangController - Mengelola Barang

**Lokasi:** [app/Http/Controllers/BarangController.php](app/Http/Controllers/BarangController.php)

#### Fungsi 1: `index(Request $request)` - Daftar Barang
```php
public function index(Request $request) {
    $query = Barang::with('kategori');
    
    if ($request->has('search')) {
        $query->where('nama_barang', 'like', '%' . $request->search . '%');
    }
    
    $barang = $query->paginate(10);
    return view('barang.index', ['barang' => $barang]);
}
```
- **Tujuan:** Menampilkan daftar semua barang
- **Fitur:**
  - Tampil 10 barang per halaman (paginated)
  - Bisa cari berdasarkan nama barang
  - Tampil kategori barang juga
- **Akses:** Authenticated

#### Fungsi 2: `create()` - Form Tambah Barang
```php
public function create() {
    $kategori = Kategori::all();
    return view('barang.create', ['kategori' => $kategori]);
}
```
- **Tujuan:** Menampilkan form untuk tambah barang baru
- **Data yang dikirim:** List semua kategori (untuk dropdown)
- **Akses:** Admin only

#### Fungsi 3: `store(StoreBarangRequest $request)` - Simpan Barang Baru
```php
public function store(StoreBarangRequest $request) {
    Barang::create($request->validated());
    return redirect('/barang')->with('success', 'Barang berhasil ditambahkan');
}
```
- **Tujuan:** Menyimpan barang baru ke database
- **Proses:**
  1. Validasi input (via StoreBarangRequest)
  2. Simpan ke database
  3. Redirect ke halaman barang dengan pesan sukses
- **Akses:** Admin only

#### Fungsi 4: `edit(Barang $barang)` - Form Edit Barang
```php
public function edit(Barang $barang) {
    $kategori = Kategori::all();
    return view('barang.edit', ['barang' => $barang, 'kategori' => $kategori]);
}
```
- **Tujuan:** Menampilkan form edit barang tertentu
- **Akses:** Admin only

#### Fungsi 5: `update(StoreBarangRequest $request, Barang $barang)` - Update Barang
```php
public function update(StoreBarangRequest $request, Barang $barang) {
    $barang->update($request->validated());
    return redirect('/barang')->with('success', 'Barang berhasil diperbarui');
}
```
- **Tujuan:** Update data barang
- **Akses:** Admin only

#### Fungsi 6: `destroy(Barang $barang)` - Hapus Barang
```php
public function destroy(Barang $barang) {
    $barang->delete();
    return redirect('/barang')->with('success', 'Barang berhasil dihapus');
}
```
- **Tujuan:** Menghapus barang dari database
- **Akses:** Admin only

#### Fungsi 7: `take(Barang $barang)` - Ambil/Tarik Barang
```php
public function take(Barang $barang) {
    if ($barang->stok <= 0) {
        return back()->with('error', 'Stok habis');
    }
    
    Transaksi::create([
        'barang_id' => $barang->id,
        'user_id' => Auth::id(),
        'jumlah' => 1,
        'tanggal_transaksi' => now()
    ]);
    
    $barang->decrement('stok');
    
    return back()->with('success', 'Barang berhasil diambil');
}
```
- **Tujuan:** User mengambil 1 barang dari gudang
- **Proses:**
  1. Cek apakah stok masih ada
  2. Jika ada → buat record transaksi baru
  3. Kurangi stok sebanyak 1
  4. Kembali dengan pesan sukses
- **Akses:** Authenticated (all users)

---

### 📂 KategoriController - Mengelola Kategori

**Lokasi:** [app/Http/Controllers/KategoriController.php](app/Http/Controllers/KategoriController.php)

#### Fungsi 1: `index()` - Daftar Kategori
```php
public function index() {
    $kategori = Kategori::paginate(10);
    return view('kategori.index', ['kategori' => $kategori]);
}
```
- **Tujuan:** Menampilkan daftar kategori
- **Fitur:** 10 kategori per halaman
- **Akses:** Admin only

#### Fungsi 2: `create()` - Form Tambah Kategori
```php
public function create() {
    return view('kategori.create');
}
```
- **Tujuan:** Menampilkan form tambah kategori
- **Akses:** Admin only

#### Fungsi 3: `store(StoreKategoriRequest $request)` - Simpan Kategori Baru
```php
public function store(StoreKategoriRequest $request) {
    Kategori::create($request->validated());
    return redirect('/kategori')->with('success', 'Kategori berhasil ditambahkan');
}
```
- **Tujuan:** Menyimpan kategori baru
- **Akses:** Admin only

#### Fungsi 4: `edit(Kategori $kategori)` - Form Edit Kategori
```php
public function edit(Kategori $kategori) {
    return view('kategori.edit', ['kategori' => $kategori]);
}
```
- **Tujuan:** Menampilkan form edit kategori
- **Akses:** Admin only

#### Fungsi 5: `update(StoreKategoriRequest $request, Kategori $kategori)` - Update Kategori
```php
public function update(StoreKategoriRequest $request, Kategori $kategori) {
    $kategori->update($request->validated());
    return redirect('/kategori')->with('success', 'Kategori berhasil diperbarui');
}
```
- **Tujuan:** Update data kategori
- **Akses:** Admin only

#### Fungsi 6: `destroy(Kategori $kategori)` - Hapus Kategori
```php
public function destroy(Kategori $kategori) {
    $kategori->delete();
    return redirect('/kategori')->with('success', 'Kategori berhasil dihapus');
}
```
- **Tujuan:** Menghapus kategori
- **Akses:** Admin only

---

### 💳 TransaksiController - Mengelola Transaksi

**Lokasi:** [app/Http/Controllers/TransaksiController.php](app/Http/Controllers/TransaksiController.php)

#### Fungsi 1: `index()` - Daftar Transaksi
```php
public function index() {
    $transaksi = Transaksi::with('barang', 'user')
                          ->orderBy('tanggal_transaksi', 'desc')
                          ->paginate(10);
    return view('transaksi.index', ['transaksi' => $transaksi]);
}
```
- **Tujuan:** Menampilkan daftar semua transaksi
- **Fitur:**
  - Menampilkan 10 transaksi per halaman
  - Diurutkan dari yang terbaru
  - Tampil info barang & user juga (eager load)
- **Akses:** Authenticated

#### Fungsi 2: `create()` - Form Buat Transaksi Manual
```php
public function create() {
    $barang = Barang::with('kategori')->get();
    return view('transaksi.create', ['barang' => $barang]);
}
```
- **Tujuan:** Menampilkan form untuk membuat transaksi manual
- **Data yang dikirim:** Semua barang dengan kategorinya
- **Akses:** Authenticated

#### Fungsi 3: `store(StoreTransaksiRequest $request)` - Simpan Transaksi Baru
```php
public function store(StoreTransaksiRequest $request) {
    $barang = Barang::find($request->barang_id);
    
    if ($barang->stok < $request->jumlah) {
        return back()->with('error', 'Stok tidak cukup');
    }
    
    Transaksi::create([
        'barang_id' => $request->barang_id,
        'user_id' => Auth::id(),
        'jumlah' => $request->jumlah,
        'tanggal_transaksi' => now()
    ]);
    
    $barang->decrement('stok', $request->jumlah);
    
    return redirect('/transaksi')->with('success', 'Transaksi berhasil dicatat');
}
```
- **Tujuan:** Membuat dan menyimpan transaksi baru
- **Proses:**
  1. Validasi input
  2. Cek apakah stok cukup
  3. Jika cukup → buat transaksi
  4. Kurangi stok barang
  5. Redirect dengan pesan sukses
- **Akses:** Authenticated

---

## Views (Template)

### 🎨 Struktur Views

Views adalah file HTML dengan template Blade Engine. Berikut adalah penjelasan setiap view:

### **auth/login.blade.php** - Halaman Login
```
Menampilkan:
- Form login dengan input username & password
- Button untuk login
- Link untuk registrasi
- Design: Gradient purple

Data yang diterima:
- Error messages (jika ada)
```

### **dashboard.blade.php** - Dashboard/Halaman Utama
```
Untuk Admin menampilkan:
- Total barang, kategori, transaksi (widgets)
- Grafik transaksi 7 hari terakhir
- Tabel top 6 barang dengan stok terbanyak

Untuk User menampilkan:
- Total barang, kategori, transaksi saja

Navigation menu ke halaman lain
```

### **barang/index.blade.php** - Daftar Barang
```
Menampilkan:
- Form search untuk cari barang berdasarkan nama
- Tabel daftar barang dengan kolom: No, Nama, Stok, Kategori
- Tombol Edit & Hapus (untuk admin)
- Tombol Ambil (untuk semua user)
- Pagination (10 per halaman)

Akses Admin: + Tombol Tambah Barang
```

### **barang/create.blade.php** - Form Tambah Barang
```
Menampilkan form dengan input:
- Nama Barang (text input)
- Stok (number input)
- Kategori (dropdown select)
- Button Submit

Validasi: di-handle oleh StoreBarangRequest
```

### **barang/edit.blade.php** - Form Edit Barang
```
Sama seperti create.blade.php, tapi:
- Form sudah pre-filled dengan data barang
- Method: PUT (untuk update)
```

### **kategori/index.blade.php** - Daftar Kategori
```
Menampilkan:
- Tabel daftar kategori: No, Nama, Aksi (Edit/Hapus)
- Button Tambah Kategori
- Pagination (10 per halaman)

Akses: Admin only
```

### **kategori/create.blade.php** - Form Tambah Kategori
```
Menampilkan form dengan input:
- Nama Kategori (text input)
- Button Submit
```

### **kategori/edit.blade.php** - Form Edit Kategori
```
Sama seperti create.blade.php, tapi:
- Form sudah pre-filled dengan data kategori
- Method: PUT
```

### **transaksi/index.blade.php** - Daftar Transaksi
```
Menampilkan:
- Tabel daftar transaksi dengan kolom:
  * No, Tanggal, Barang, Kategori, Jumlah, User, Status
- Pagination (10 per halaman)
- Tombol Buat Transaksi

Diurutkan dari transaksi terbaru
```

### **transaksi/create.blade.php** - Form Buat Transaksi
```
Menampilkan form dengan input:
- Pilih Barang (dropdown dengan kategori)
- Jumlah (number input)
- Button Submit

Form untuk membuat transaksi secara manual
```

### **layouts/app.blade.php** - Layout Master
```
Menampilkan:
- Header/Navigation bar
- Sidebar dengan menu
- User info & logout button
- Flash messages (success/error)
- Main content area (yield)
- Footer

Layout ini di-extend oleh semua view lain
```

---

## Form Validation

Form validation di Laravel dilakukan di **Form Request Classes**. Berikut adalah penjelasannya:

### 1️⃣ StoreBarangRequest - Validasi Input Barang

**Lokasi:** [app/Http/Requests/StoreBarangRequest.php](app/Http/Requests/StoreBarangRequest.php)

```php
public function rules() {
    return [
        'nama_barang' => 'required|string',
        'stok' => 'required|integer|min:0',
        'kategori_id' => 'required|integer|exists:tabel_kategori,id'
    ];
}
```

**Penjelasan:**
- `nama_barang`: Wajib diisi, tipe string
- `stok`: Wajib diisi, tipe integer, minimal 0
- `kategori_id`: Wajib diisi, harus ID yang ada di tabel kategori

---

### 2️⃣ StoreKategoriRequest - Validasi Input Kategori

**Lokasi:** [app/Http/Requests/StoreKategoriRequest.php](app/Http/Requests/StoreKategoriRequest.php)

```php
public function rules() {
    $rules = [
        'nama_kategori' => 'required|string|unique:tabel_kategori,nama_kategori'
    ];
    
    // Untuk edit, ignore unique check dari kategori yang sedang diedit
    if ($this->method() === 'PUT') {
        $kategori_id = $this->route('kategori')->id;
        $rules['nama_kategori'] = "required|string|unique:tabel_kategori,nama_kategori,{$kategori_id}";
    }
    
    return $rules;
}
```

**Penjelasan:**
- `nama_kategori`: Wajib diisi, tipe string, dan harus UNIK
- Saat edit, skip unique check dari kategori yang sedang diedit

---

### 3️⃣ StoreTransaksiRequest - Validasi Input Transaksi

**Lokasi:** [app/Http/Requests/StoreTransaksiRequest.php](app/Http/Requests/StoreTransaksiRequest.php)

```php
public function rules() {
    return [
        'barang_id' => 'required|integer|exists:tabel_barang,id',
        'jumlah' => 'required|integer|min:1'
    ];
}
```

**Penjelasan:**
- `barang_id`: Wajib diisi, harus ID barang yang ada di database
- `jumlah`: Wajib diisi, tipe integer, minimal 1

---

## Middleware

### 🔐 AdminOnly Middleware - Proteksi Akses Admin

**Lokasi:** [app/Http/Middleware/AdminOnly.php](app/Http/Middleware/AdminOnly.php)

```php
public function handle(Request $request, Closure $next): Response {
    if (Auth::user() && Auth::user()->role === 'admin') {
        return $next($request);
    }
    
    return redirect('/dashboard')->with('error', 'Hanya admin yang bisa akses');
}
```

**Fungsi:**
- Mengecek apakah user yang login adalah admin
- Jika admin → lanjutkan request
- Jika bukan admin → redirect ke dashboard dengan error message

**Digunakan di Routes:**
- Semua route untuk create, store, edit, update, destroy barang
- Semua route untuk kategori (CRUD)

---

## User Workflows

### 🔄 Workflow 1: Proses Login & Register

```
User Baru
    ↓
[/login] ← Halaman Login
    ↓
[Klik "Registrasi"]
    ↓
[Input username & password]
    ↓
[POST /register]
    ↓
[RegisterController@register]
    ├─ Validasi username (unik, unique)
    ├─ Validasi password (min 8 char, confirmed)
    ├─ Buat user baru di database
    ├─ Auto-login user
    ↓
[Redirect ke /dashboard]
```

---

### 🔄 Workflow 2: Admin Menambah Kategori Barang

```
[Admin Login]
    ↓
[/dashboard]
    ↓
[Klik "Kategori" di sidebar]
    ↓
[/kategori] ← KategoriController@index
    ├─ Tampilkan daftar kategori
    ├─ Tombol "Tambah Kategori"
    ↓
[Klik "Tambah Kategori"]
    ↓
[/kategori/create] ← KategoriController@create
    ├─ Tampilkan form input kategori
    ↓
[Input nama kategori & submit]
    ↓
[POST /kategori]
    ↓
[KategoriController@store]
    ├─ Validasi input (StoreKategoriRequest)
    ├─ Simpan ke database tabel_kategori
    ↓
[Redirect ke /kategori]
    ├─ Tampilkan success message
    ├─ Kategori baru terlihat di list
```

---

### 🔄 Workflow 3: Admin Menambah Barang

```
[Admin Login → /dashboard]
    ↓
[Klik "Barang"]
    ↓
[/barang] ← BarangController@index
    ├─ Tampilkan daftar barang
    ├─ Tombol "Tambah Barang"
    ↓
[Klik "Tambah Barang"]
    ↓
[/barang/create] ← BarangController@create
    ├─ Ambil semua kategori dari database
    ├─ Tampilkan form: nama barang, stok, kategori (dropdown)
    ↓
[Input data & submit]
    ↓
[POST /barang]
    ↓
[BarangController@store]
    ├─ Validasi input (StoreBarangRequest)
    ├─ Simpan ke database tabel_barang
    ↓
[Redirect ke /barang]
    ├─ Tampilkan success message
    ├─ Barang baru terlihat di list
```

---

### 🔄 Workflow 4: User Mengambil Barang (Quick Method)

```
[User Login → /dashboard]
    ↓
[Klik "Barang"]
    ↓
[/barang] ← BarangController@index
    ├─ Tampilkan daftar barang dengan stok
    ├─ Tombol "Ambil" untuk setiap barang
    ↓
[Klik Tombol "Ambil" pada barang tertentu]
    ↓
[POST /barang/{id}/take]
    ↓
[BarangController@take]
    ├─ Cek stok barang
    ├─ Jika stok = 0 → error "Stok Habis"
    ├─ Jika stok > 0:
    │   ├─ Buat record TRANSAKSI baru
    │   │   ├─ barang_id = barang yg diambil
    │   │   ├─ user_id = user yg login
    │   │   ├─ jumlah = 1
    │   │   ├─ tanggal_transaksi = now()
    │   │
    │   ├─ Kurangi stok barang sebanyak 1
    │   ├─ Redirect ke /barang
    │   ├─ Tampilkan success message
```

---

### 🔄 Workflow 5: User Membuat Transaksi Manual

```
[User Login → /dashboard]
    ↓
[Klik "Transaksi"]
    ↓
[/transaksi] ← TransaksiController@index
    ├─ Tampilkan daftar transaksi
    ├─ Tombol "Buat Transaksi"
    ↓
[Klik "Buat Transaksi"]
    ↓
[/transaksi/create] ← TransaksiController@create
    ├─ Ambil semua barang dengan kategori
    ├─ Tampilkan form: pilih barang, jumlah
    ↓
[Pilih barang & input jumlah]
    ↓
[POST /transaksi]
    ↓
[TransaksiController@store]
    ├─ Validasi input (StoreTransaksiRequest)
    ├─ Ambil data barang dari database
    ├─ Cek stok: if stok < jumlah → error
    ├─ Jika stok cukup:
    │   ├─ Buat record TRANSAKSI
    │   ├─ Kurangi stok barang
    │   ├─ Redirect ke /transaksi
    │   ├─ Tampilkan success message
```

---

### 🔄 Workflow 6: Admin Melihat Dashboard dengan Statistik

```
[Admin Login]
    ↓
[GET /] atau [GET /dashboard]
    ↓
[DashboardController@index]
    ├─ Count total barang
    ├─ Count total kategori
    ├─ Count total transaksi
    ├─ Jika admin:
    │   ├─ Generate statistik 7 hari terakhir
    │   │   ├─ Loop dari 6 hari lalu sampai hari ini
    │   │   ├─ Count transaksi untuk setiap hari
    │   │
    │   ├─ Query top 6 barang dengan stok terbanyak
    │
    ├─ Return view dashboard dengan data
    ↓
[dashboard.blade.php]
    ├─ Tampilkan 3 widget: Total Barang, Kategori, Transaksi
    ├─ Tampilkan grafik statistik 7 hari
    ├─ Tampilkan tabel top 6 barang
```

---

## Alur Data dalam Aplikasi

### 📊 Alur Umum: Request → Controller → Model → Database → View

```
┌─────────────────────────────────────────────────────────────┐
│ 1. USER MEMBUAT REQUEST (ke URL/Route)                     │
├─────────────────────────────────────────────────────────────┤
│ Contoh: GET /barang                                         │
│         POST /barang                                        │
│         PUT /barang/5                                       │
│         DELETE /barang/5                                    │
└─────────────────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────────────────┐
│ 2. ROUTER COCOKKAN ROUTE (routes/web.php)                 │
├─────────────────────────────────────────────────────────────┤
│ Cocokkan URL dengan route yang terdaftar                    │
│ Tentukan Controller & Method yang harus dijalankan          │
└─────────────────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────────────────┐
│ 3. CEK MIDDLEWARE (jika ada)                               │
├─────────────────────────────────────────────────────────────┤
│ Contoh: AdminOnly → cek apakah user adalah admin           │
│ Jika tidak lolos → abort request                            │
│ Jika lolos → lanjut ke controller                           │
└─────────────────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────────────────┐
│ 4. JALANKAN METHOD CONTROLLER                              │
├─────────────────────────────────────────────────────────────┤
│ Contoh: BarangController@index()                            │
│                                                             │
│ Di dalam method:                                            │
│ - Proses input / request data                              │
│ - Jalankan Form Request untuk validasi                     │
│ - Hubungi Model untuk query database                       │
│ - Lakukan logika bisnis                                    │
└─────────────────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────────────────┐
│ 5. MODEL QUERY DATABASE                                    │
├─────────────────────────────────────────────────────────────┤
│ Contoh: Barang::with('kategori')->paginate(10)             │
│                                                             │
│ Model menggunakan relasi untuk fetch data terkait          │
│ Query SQL dijalankan ke database                           │
└─────────────────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────────────────┐
│ 6. DATABASE RETURN DATA                                    │
├─────────────────────────────────────────────────────────────┤
│ Data barang dari tabel tabel_barang                        │
│ + kategori dari tabel tabel_kategori (via relasi)         │
│ Return ke controller                                        │
└─────────────────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────────────────┐
│ 7. CONTROLLER KIRIM DATA KE VIEW                           │
├─────────────────────────────────────────────────────────────┤
│ return view('barang.index', ['barang' => $barang]);        │
│                                                             │
│ Kirim data ke Blade template untuk rendering               │
└─────────────────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────────────────┐
│ 8. VIEW RENDER HTML                                        │
├─────────────────────────────────────────────────────────────┤
│ barang/index.blade.php menerima $barang                    │
│ Template render HTML dengan data dari $barang              │
│ Generate tabel, form, tombol, dll                          │
└─────────────────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────────────────┐
│ 9. RESPONSE DIKIRIM KE BROWSER USER                        │
├─────────────────────────────────────────────────────────────┤
│ HTML di-render di browser                                   │
│ User melihat halaman daftar barang                         │
└─────────────────────────────────────────────────────────────┘
```

---

### 📝 Contoh Alur Konkret: User Mengambil Barang

```
┌─────────────────────────────────────────────────────────────────┐
│ User klik tombol "Ambil" pada barang id=5                       │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│ REQUEST: POST /barang/5/take                                    │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│ ROUTE MATCH: routes/web.php                                     │
│ Route: Route::post('/barang/{barang}/take', [...@take])         │
│ → Controller: BarangController@take                             │
│ → Parameter: $barang = object Barang dengan id=5                │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│ MIDDLEWARE: 'auth' (user harus sudah login)                     │
│ ✓ User sudah login → lanjut ke controller                       │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│ CONTROLLER: BarangController@take($barang)                      │
│                                                                 │
│ 1. Cek stok: if ($barang->stok <= 0) → error                  │
│    Barang id=5 stok=10 → stok cukup ✓                          │
│                                                                 │
│ 2. Create Transaksi baru:                                      │
│    Transaksi::create([                                         │
│        'barang_id' => 5,                                       │
│        'user_id' => Auth::id(),  // user id=2                  │
│        'jumlah' => 1,                                          │
│        'tanggal_transaksi' => now()  // 2026-04-25 10:30      │
│    ]);                                                          │
│                                                                 │
│ 3. Kurangi stok:                                               │
│    $barang->decrement('stok');  // stok 10 → 9                │
│                                                                 │
│ 4. Return response dengan redirect                            │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│ MODEL QUERY DIJALANKAN:                                         │
│                                                                 │
│ 1. INSERT ke tabel transaksi:                                 │
│    INSERT INTO transaksi                                       │
│    (barang_id, user_id, jumlah, tanggal_transaksi, ...)       │
│    VALUES (5, 2, 1, '2026-04-25 10:30', ...)                  │
│                                                                 │
│ 2. UPDATE tabel barang:                                        │
│    UPDATE tabel_barang SET stok=9 WHERE id=5                  │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│ DATABASE RESPONSE: SUCCESS                                      │
│ - Transaksi baru berhasil disimpan                             │
│ - Stok barang berhasil dikurangi                               │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│ RESPONSE: Redirect ke /barang                                   │
│ + Flash message: "Barang berhasil diambil"                     │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│ BROWSER: Redirect ke GET /barang                               │
│ → BarangController@index()                                     │
│ → Query tabel_barang (barang id=5 stok=9)                      │
│ → Tampilkan view barang/index.blade.php                        │
│ → User lihat stok barang id=5 sudah berkurang menjadi 9        │
└─────────────────────────────────────────────────────────────────┘
```

---

## 🎓 Kesimpulan: Fungsi-Fungsi Penting

Tabel ringkasan fungsi penting di setiap komponen:

### Controllers
| File | Fungsi | Tujuan |
|------|--------|--------|
| AuthController | login() | Proses login user |
| AuthController | logout() | Logout user |
| RegisterController | register() | Registrasi user baru |
| DashboardController | index() | Tampil dashboard & statistik |
| BarangController | index() | Tampil daftar barang |
| BarangController | store() | Simpan barang baru |
| BarangController | take() | User ambil barang |
| KategoriController | index() | Tampil daftar kategori |
| KategoriController | store() | Simpan kategori baru |
| TransaksiController | index() | Tampil daftar transaksi |
| TransaksiController | store() | Simpan transaksi baru |

### Models
| Model | Relasi | Fungsi |
|-------|--------|--------|
| User | hasMany(Transaksi) | User punya banyak transaksi |
| Kategori | hasMany(Barang) | Kategori punya banyak barang |
| Barang | belongsTo(Kategori) | Barang punya 1 kategori |
| Barang | hasMany(Transaksi) | Barang punya banyak transaksi |
| Transaksi | belongsTo(User) | Transaksi punya 1 user |
| Transaksi | belongsTo(Barang) | Transaksi punya 1 barang |

---

## 📞 Catatan Penting untuk Pembelajaran

1. **Flow Request-Response**: Setiap request user mengikuti pattern Controller → Model → Database → View
2. **Middleware**: Melindungi route agar hanya user tertentu yang bisa akses
3. **Model Relationships**: Penting untuk memahami relasi 1-to-Many untuk query yang efisien
4. **Form Request**: Memvalidasi input user sebelum disimpan ke database
5. **Blade Template**: Menggunakan syntax `{{ }}` untuk print variable dan `@if` untuk kondisi
6. **Foreign Key**: Menghubungkan tabel yang berbeda untuk menjaga integritas data

**Semoga dokumentasi ini membantu dalam pembelajaran! 🎉**
