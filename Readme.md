# 📝 TO-DO LIST APP - Mini Project PHP

> Project pembelajaran PHP untuk pemula dengan konsep CRUD, Relasi Tabel, Auth, dan Prepared Statement

## 🎯 Fitur

- ✅ Register & Login (dengan password hashing)
- ✅ CRUD Task (Create, Read, Update, Delete)
- ✅ CRUD Kategori
- ✅ Filter task berdasarkan status
- ✅ Relasi tabel (User → Task → Category)
- ✅ Prepared Statement (keamanan SQL injection)
- ✅ Routing dinamis dengan switch case
- ✅ Pemisahan logic dan view

## 🚀 Quick Start

### 1. Setup Database
```bash
# Import database_schema.sql ke phpMyAdmin
# Atau jalankan query di MySQL
```

### 2. Konfigurasi
```php
# Edit config/database.php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'todolist_db');
```

### 3. Jalankan
```bash
# Akses di browser:
http://localhost/nama-folder-proyek/public/index.php
```

## 📁 Struktur Folder

```
📦 Proyek
├── 📂 config/              # Konfigurasi database
├── 📂 controllers/         # Controller (proses request)
├── 📂 services/            # Service (logic bisnis & query)
├── 📂 helpers/             # Helper functions (reusable)
├── 📂 views/               # View (tampilan HTML)
├── 📂 public/              # Entry point (router)
├── database_schema.sql    # Schema database
└── DOKUMENTASI.md         # Dokumentasi lengkap
```

## 🏗️ Arsitektur

### Controller (Pintu Masuk Request)
**Tugas:**
1. Ambil input dari form
2. Panggil service
3. Redirect dengan flash message

**Tidak boleh:**
- Ada query SQL
- Ada validasi kompleks
- Ada hashing password

### Service (Jantung Sistem)
**Berisi:**
1. Validasi input
2. Aturan bisnis
3. Query database (prepared statement)
4. Return hasil terstruktur

### Helper (Fungsi Umum)
**Contoh:**
- `redirect()` - Redirect ke halaman lain
- `sanitize()` - Sanitasi input
- `isLoggedIn()` - Cek status login
- `setFlash()` - Set flash message

### View (Tampilan)
**Aturan:**
- Murni HTML + sedikit PHP echo
- Tidak ada query SQL
- Tidak ada logic bisnis

## 🔐 Keamanan

### Prepared Statement
```php
// ❌ BAHAYA - SQL Injection
$query = "SELECT * FROM users WHERE username = '$username'";

// ✅ AMAN - Prepared Statement
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
```

### Password Hashing
```php
// Register - Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Login - Verify password
if (password_verify($password, $user['password'])) {
    // Login berhasil
}
```

## 📊 Database Schema

### Relasi Tabel
```
users (1) ──────< (N) categories
  │
  └──────< (N) tasks >────── (1) categories
```

**Foreign Keys:**
- `categories.user_id` → `users.id` (ON DELETE CASCADE)
- `tasks.user_id` → `users.id` (ON DELETE CASCADE)
- `tasks.category_id` → `categories.id` (ON DELETE SET NULL)

## 🌊 Flow Aplikasi

### Routing (public/index.php)
```php
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'login':
        include 'views/auth/login_view.php';
        break;
    case 'dashboard':
        requireLogin();
        include 'views/dashboard_view.php';
        break;
    case 'task':
        include 'controllers/task_controller.php';
        break;
}
```

### URL Examples
```
index.php?page=home              → Landing page
index.php?page=login             → Halaman login
index.php?page=register          → Halaman register
index.php?page=dashboard         → Dashboard (harus login)
index.php?page=task&action=create → Proses create task
index.php?page=logout            → Logout
```

## 📚 Konsep yang Dipelajari

1. **CRUD** - Create, Read, Update, Delete operations
2. **Relasi Tabel** - Foreign Key, JOIN query
3. **Autentikasi** - Register, Login, Session
4. **Prepared Statement** - Keamanan SQL injection
5. **Routing** - Switch case untuk routing dinamis
6. **MVC Pattern** - Pemisahan Controller, Service, View
7. **Security** - Password hashing, input sanitization

## 🎓 Cara Belajar

### Step 1: Pahami Database
```sql
-- Lihat struktur tabel di phpMyAdmin
-- Pahami relasi antar tabel
-- Coba query manual
```

### Step 2: Trace Flow
```
1. Buka public/index.php (router)
2. Ikuti switch case
3. Baca controller yang dipanggil
4. Baca service yang digunakan
5. Lihat view yang ditampilkan
```

### Step 3: Eksperimen
```php
// Coba modifikasi:
- Tambah kolom baru di tabel
- Buat fitur search
- Tambah filter by date
- Improve UI/UX
```

## 🔧 Command Reference

### MySQL Commands
```sql
-- Lihat semua database
SHOW DATABASES;

-- Gunakan database
USE todolist_db;

-- Lihat semua tabel
SHOW TABLES;

-- Lihat struktur tabel
DESCRIBE users;

-- Lihat data
SELECT * FROM users;
SELECT * FROM tasks WHERE user_id = 1;

-- JOIN query
SELECT t.*, c.name as category_name 
FROM tasks t 
LEFT JOIN categories c ON t.category_id = c.id;
```

### PHP Debug Commands
```php
// Tampilkan error
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Debug variable
echo "<pre>";
print_r($variable);
echo "</pre>";

// Debug query error
echo mysqli_error($conn);
```

## 📖 Dokumentasi Lengkap

### 📚 File Dokumentasi

1. **GETTING_STARTED.md** - Panduan cepat memulai (BACA INI DULU!)
   - Quick start 5 menit
   - Urutan belajar per minggu
   - Troubleshooting common issues
   - Challenge untuk latihan

2. **DOKUMENTASI.md** - Dokumentasi lengkap
   - Penjelasan detail setiap konsep
   - Tutorial prepared statement
   - Flow aplikasi lengkap
   - Tips & tricks
   - Latihan soal

3. **CARA_MEMBACA_SINTAKS.md** - Panduan membaca kode PHP
   - Cara membaca sintaks PHP step by step
   - Penjelasan operator, conditional, loop
   - Cara membaca prepared statement
   - Tips debugging

4. **COMMAND_REFERENCE.md** - Referensi command cepat
   - MySQL commands
   - PHP MySQLi commands
   - Security functions
   - Session management
   - Debugging commands

5. **test_connection.php** - Test koneksi database
   - Jalankan untuk cek koneksi
   - Verifikasi tabel sudah dibuat
   - Test prepared statement

## 🎯 Next Steps

Setelah menguasai project ini:
1. Belajar **OOP PHP** (Class, Object, Inheritance)
2. Belajar **PDO** (alternative MySQLi)
3. Belajar **Framework** (Laravel, CodeIgniter)
4. Belajar **REST API** (JSON response)
5. Belajar **JavaScript** (AJAX, Fetch API)

## 💡 Tips

- Ketik manual, jangan copy-paste
- Pahami setiap baris kode
- Eksperimen dengan fitur baru
- Debug dengan echo/print_r
- Baca error message dengan teliti

## 🐛 Troubleshooting

**Error: Connection failed**
```
✓ Cek XAMPP/WAMP running
✓ Cek config/database.php
✓ Cek database sudah dibuat
```

**Error: Undefined function mysqli_prepare**
```
✓ Aktifkan extension mysqli di php.ini
✓ Restart Apache
```

**Error: Headers already sent**
```
✓ Tidak ada output sebelum header()
✓ Tidak ada spasi sebelum <?php
✓ Gunakan exit() setelah header()
```

## 📞 Support

Jika ada pertanyaan:
1. Baca DOKUMENTASI.md
2. Debug dengan echo/print_r
3. Cek error message
4. Google error message
5. Tanya di forum/komunitas

---

**Selamat Belajar! 🚀**

> "The best way to learn is by doing!"

## 📂 File Structure

```
📦 To-Do List Project
├── 📄 README.md                    ← Anda di sini
├── 📄 GETTING_STARTED.md           ← Mulai dari sini!
├── 📄 DOKUMENTASI.md               ← Dokumentasi lengkap
├── 📄 CARA_MEMBACA_SINTAKS.md      ← Panduan baca kode
├── 📄 COMMAND_REFERENCE.md         ← Referensi command
├── 📄 LEARNING_CHECKLIST.md        ← Track progress
├── 📄 PROJECT_SUMMARY.md           ← Ringkasan proyek
├── 📄 database_schema.sql          ← Schema database
├── 📄 test_connection.php          ← Test koneksi
├── 📄 index.php                    ← Landing page (old)
│
├── 📁 config/
│   └── database.php                ← Koneksi database
│
├── 📁 controllers/
│   ├── login.php                   ← Proses login
│   ├── register.php                ← Proses register
│   ├── logout.php                  ← Proses logout
│   ├── task_controller.php         ← CRUD task
│   └── category_controller.php     ← CRUD category
│
├── 📁 services/
│   ├── auth_service.php            ← Logic autentikasi
│   ├── task_service.php            ← Logic task
│   └── category_service.php        ← Logic category
│
├── 📁 helpers/
│   └── helper.php                  ← Fungsi reusable
│
├── 📁 views/
│   ├── home_view.php               ← Landing page
│   ├── dashboard_view.php          ← Dashboard
│   └── auth/
│       ├── login_view.php          ← Form login
│       └── register_view.php       ← Form register
│
└── 📁 public/
    ├── index.php                   ← Router (entry point)
    └── .htaccess                   ← URL rewriting
```