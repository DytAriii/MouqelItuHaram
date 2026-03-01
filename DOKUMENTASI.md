# 📚 DOKUMENTASI TO-DO LIST APP

## 📖 Daftar Isi
1. [Pengenalan](#pengenalan)
2. [Instalasi](#instalasi)
3. [Struktur Database](#struktur-database)
4. [Arsitektur Aplikasi](#arsitektur-aplikasi)
5. [Konsep yang Dipelajari](#konsep-yang-dipelajari)
6. [Cara Membaca Kode](#cara-membaca-kode)
7. [Flow Aplikasi](#flow-aplikasi)
8. [Prepared Statement](#prepared-statement)
9. [Tips Belajar](#tips-belajar)

---

## 🎯 Pengenalan

Ini adalah mini proyek To-Do List yang dirancang khusus untuk pemula belajar PHP dengan konsep:
- ✅ **CRUD** (Create, Read, Update, Delete)
- ✅ **Relasi Tabel** (Foreign Key)
- ✅ **Autentikasi** (Login/Register)
- ✅ **Routing Dinamis** (Switch Case)
- ✅ **Pemisahan Logic & View** (MVC Pattern)
- ✅ **Prepared Statement** (Keamanan SQL Injection)

---

## 🚀 Instalasi

### 1. Persiapan
```bash
# Pastikan sudah install:
- XAMPP/WAMP/MAMP (PHP + MySQL)
- Browser (Chrome/Firefox)
- Text Editor (VS Code)
```

### 2. Setup Database
```sql
# Buka phpMyAdmin (http://localhost/phpmyadmin)
# Import file: database_schema.sql
# Atau copy-paste isi file tersebut ke SQL tab
```

### 3. Konfigurasi Database
```php
# Edit file: config/database.php
# Sesuaikan dengan setting MySQL Anda:

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Kosongkan jika tidak ada password
define('DB_NAME', 'todolist_db');
```

### 4. Jalankan Aplikasi
```bash
# Pindahkan folder proyek ke htdocs (XAMPP) atau www (WAMP)
# Akses di browser:
http://localhost/nama-folder-proyek/public/index.php
```

---

## 🗄️ Struktur Database

### Tabel: `users`
Menyimpan data pengguna yang terdaftar.

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK) | ID unik user |
| username | VARCHAR(50) | Username (unique) |
| email | VARCHAR(100) | Email (unique) |
| password | VARCHAR(255) | Password ter-hash |
| created_at | TIMESTAMP | Waktu registrasi |

### Tabel: `categories`
Menyimpan kategori untuk mengelompokkan task.

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK) | ID unik kategori |
| user_id | INT (FK) | ID user pemilik |
| name | VARCHAR(50) | Nama kategori |
| color | VARCHAR(7) | Kode warna hex |
| created_at | TIMESTAMP | Waktu dibuat |

**Relasi:** `categories.user_id` → `users.id` (ON DELETE CASCADE)

### Tabel: `tasks`
Menyimpan task/tugas dari user.

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK) | ID unik task |
| user_id | INT (FK) | ID user pemilik |
| category_id | INT (FK) | ID kategori (nullable) |
| title | VARCHAR(200) | Judul task |
| description | TEXT | Deskripsi task |
| status | ENUM | pending, in_progress, completed |
| priority | ENUM | low, medium, high |
| due_date | DATE | Tanggal deadline |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diupdate |

**Relasi:**
- `tasks.user_id` → `users.id` (ON DELETE CASCADE)
- `tasks.category_id` → `categories.id` (ON DELETE SET NULL)

### 📊 Penjelasan Relasi

```
users (1) ──────< (N) categories
  │
  └──────< (N) tasks >────── (1) categories
```

**Artinya:**
- 1 user bisa punya banyak categories
- 1 user bisa punya banyak tasks
- 1 task bisa punya 1 category (atau tanpa category)
- Jika user dihapus, semua task & category miliknya ikut terhapus (CASCADE)
- Jika category dihapus, task yang menggunakan category tersebut akan set category_id = NULL

---

## 🏗️ Arsitektur Aplikasi

```
📁 Proyek
├── 📁 config/              # Konfigurasi
│   └── database.php        # Koneksi database
│
├── 📁 controllers/         # Controller (Pintu masuk request)
│   ├── login.php           # Proses login
│   ├── register.php        # Proses register
│   ├── logout.php          # Proses logout
│   ├── task_controller.php # CRUD task
│   └── category_controller.php # CRUD category
│
├── 📁 services/            # Service (Logic bisnis)
│   ├── auth_service.php    # Logic autentikasi
│   ├── task_service.php    # Logic task
│   └── category_service.php # Logic category
│
├── 📁 helpers/             # Helper (Fungsi umum)
│   └── helper.php          # Fungsi reusable
│
├── 📁 views/               # View (Tampilan)
│   ├── home_view.php       # Landing page
│   ├── dashboard_view.php  # Dashboard
│   └── 📁 auth/
│       ├── login_view.php  # Form login
│       └── register_view.php # Form register
│
├── 📁 public/              # Public folder
│   └── index.php           # Router utama (Entry point)
│
├── database_schema.sql     # Schema database
└── DOKUMENTASI.md          # File ini
```

### Alur Kerja (Flow)

```
Browser Request
    ↓
public/index.php (Router)
    ↓
Switch Case (Tentukan halaman)
    ↓
┌─────────────┬─────────────┐
│   View      │  Controller │
│  (Tampilan) │  (Proses)   │
└─────────────┴─────────────┘
                ↓
            Service
         (Logic Bisnis)
                ↓
            Database
```

---

## 📚 Konsep yang Dipelajari

### 1. CRUD (Create, Read, Update, Delete)

**CREATE** - Membuat data baru
```php
// Contoh: services/task_service.php - createTask()
$stmt = mysqli_prepare($conn, "INSERT INTO tasks (...) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iss", $userId, $title, $description);
mysqli_stmt_execute($stmt);
```

**READ** - Membaca data
```php
// Contoh: services/task_service.php - getTasksByUser()
$stmt = mysqli_prepare($conn, "SELECT * FROM tasks WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$tasks = mysqli_fetch_all($result, MYSQLI_ASSOC);
```

**UPDATE** - Mengubah data
```php
// Contoh: services/task_service.php - updateTask()
$stmt = mysqli_prepare($conn, "UPDATE tasks SET title = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "si", $title, $taskId);
mysqli_stmt_execute($stmt);
```

**DELETE** - Menghapus data
```php
// Contoh: services/task_service.php - deleteTask()
$stmt = mysqli_prepare($conn, "DELETE FROM tasks WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $taskId);
mysqli_stmt_execute($stmt);
```

### 2. Relasi Tabel (Foreign Key)

**One-to-Many (1:N)**
```sql
-- 1 user punya banyak tasks
CREATE TABLE tasks (
  id INT PRIMARY KEY,
  user_id INT,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

**JOIN Query**
```php
// Menggabungkan data dari 2 tabel
$query = "SELECT t.*, c.name as category_name 
          FROM tasks t 
          LEFT JOIN categories c ON t.category_id = c.id 
          WHERE t.user_id = ?";
```

### 3. Autentikasi (Login/Register)

**Register - Hash Password**
```php
// JANGAN simpan password plain text!
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
// Hasil: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
```

**Login - Verify Password**
```php
// Bandingkan password input dengan hash di database
if (password_verify($password, $user['password'])) {
    // Login berhasil
    $_SESSION['user_id'] = $user['id'];
}
```

### 4. Routing Dinamis (Switch Case)

```php
// public/index.php
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'login':
        include 'views/auth/login_view.php';
        break;
    case 'dashboard':
        include 'views/dashboard_view.php';
        break;
    default:
        echo "404 Not Found";
}
```

**URL Examples:**
- `index.php?page=login` → Tampilkan halaman login
- `index.php?page=dashboard` → Tampilkan dashboard
- `index.php?page=task&action=create` → Proses create task

### 5. Pemisahan Logic & View

**❌ JANGAN seperti ini (Logic di View):**
```php
<!-- views/dashboard.php -->
<?php
// Query langsung di view - SALAH!
$result = mysqli_query($conn, "SELECT * FROM tasks");
?>
```

**✅ LAKUKAN seperti ini (Logic di Service):**
```php
<!-- views/dashboard_view.php -->
<?php
// Panggil service untuk ambil data
$tasks = getTasksByUser($userId);

// View hanya tampilkan data
foreach ($tasks as $task) {
    echo $task['title'];
}
?>
```

### 6. Prepared Statement (Keamanan)

**❌ BAHAYA - SQL Injection:**
```php
// User bisa inject SQL: ' OR '1'='1
$query = "SELECT * FROM users WHERE username = '$username'";
mysqli_query($conn, $query);
```

**✅ AMAN - Prepared Statement:**
```php
// Parameter otomatis di-escape
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
```

---

## 🔍 Cara Membaca Kode

### Langkah 1: Mulai dari Router
```php
// File: public/index.php
// Ini adalah entry point, semua request masuk ke sini
```

### Langkah 2: Ikuti Switch Case
```php
switch ($page) {
    case 'login':
        // Cari file yang di-include
        include 'views/auth/login_view.php';
        break;
}
```

### Langkah 3: Baca View
```php
// File: views/auth/login_view.php
// Lihat form action: ?page=process_login
<form action="?page=process_login" method="POST">
```

### Langkah 4: Kembali ke Router
```php
// File: public/index.php
case 'process_login':
    // Panggil controller
    include 'controllers/login.php';
    break;
```

### Langkah 5: Baca Controller
```php
// File: controllers/login.php
// Controller ambil input dan panggil service
$result = loginUser($username, $password);
```

### Langkah 6: Baca Service
```php
// File: services/auth_service.php
// Service berisi logic bisnis dan query database
function loginUser($username, $password) {
    // ... logic di sini
}
```

---

## 🔐 Prepared Statement (Detail)

### Apa itu Prepared Statement?

Prepared statement adalah cara aman untuk menjalankan query SQL dengan memisahkan:
1. **Query template** (dengan placeholder `?`)
2. **Data/parameter** (yang akan dimasukkan ke placeholder)

### Kenapa Harus Pakai Prepared Statement?

**Tanpa Prepared Statement:**
```php
$username = $_POST['username']; // Input: admin' OR '1'='1
$query = "SELECT * FROM users WHERE username = '$username'";
// Query jadi: SELECT * FROM users WHERE username = 'admin' OR '1'='1'
// BAHAYA! Semua user bisa login!
```

**Dengan Prepared Statement:**
```php
$username = $_POST['username']; // Input: admin' OR '1'='1
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
// Parameter otomatis di-escape, aman dari SQL injection
```

### Cara Kerja Prepared Statement (Step by Step)

```php
// STEP 1: Prepare - Siapkan query dengan placeholder
$stmt = mysqli_prepare($conn, "INSERT INTO tasks (user_id, title, status) VALUES (?, ?, ?)");
//                                                                                 ^   ^   ^
//                                                                            placeholder

// STEP 2: Bind - Ikat parameter ke placeholder
mysqli_stmt_bind_param($stmt, "iss", $userId, $title, $status);
//                             ^^^    ^^^^^^^  ^^^^^^  ^^^^^^^
//                             tipe   param1   param2  param3

// STEP 3: Execute - Jalankan query
mysqli_stmt_execute($stmt);

// STEP 4: Close - Tutup statement
mysqli_stmt_close($stmt);
```

### Tipe Data Parameter

```php
mysqli_stmt_bind_param($stmt, "iss", $param1, $param2, $param3);
//                             ^^^
//                             Tipe data:
//                             i = integer (angka bulat)
//                             s = string (teks)
//                             d = double (angka desimal)
//                             b = blob (binary data)
```

**Contoh:**
```php
// 3 parameter: integer, string, string
mysqli_stmt_bind_param($stmt, "iss", $userId, $title, $description);

// 2 parameter: integer, integer
mysqli_stmt_bind_param($stmt, "ii", $taskId, $userId);

// 4 parameter: integer, string, string, string
mysqli_stmt_bind_param($stmt, "isss", $userId, $username, $email, $password);
```

### Mengambil Hasil Query

**Untuk SELECT (ambil data):**
```php
// Prepare & execute
$stmt = mysqli_prepare($conn, "SELECT id, username FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);

// Ambil hasil
$result = mysqli_stmt_get_result($stmt);

// Fetch 1 baris
$user = mysqli_fetch_assoc($result);
echo $user['username'];

// Atau fetch semua baris
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);
foreach ($users as $user) {
    echo $user['username'];
}

mysqli_stmt_close($stmt);
```

**Untuk INSERT/UPDATE/DELETE:**
```php
$stmt = mysqli_prepare($conn, "INSERT INTO tasks (title) VALUES (?)");
mysqli_stmt_bind_param($stmt, "s", $title);

if (mysqli_stmt_execute($stmt)) {
    // Berhasil
    $lastId = mysqli_insert_id($conn); // Ambil ID terakhir yang di-insert
} else {
    // Gagal
    echo mysqli_error($conn);
}

mysqli_stmt_close($stmt);
```

### Contoh Lengkap: Create Task

```php
function createTask($userId, $title, $description) {
    global $conn;
    
    // 1. Validasi input
    if (empty($title)) {
        return ['success' => false, 'message' => 'Judul harus diisi'];
    }
    
    // 2. Prepare query
    $stmt = mysqli_prepare($conn, 
        "INSERT INTO tasks (user_id, title, description) VALUES (?, ?, ?)"
    );
    
    // 3. Bind parameter
    //    3 parameter: integer, string, string
    mysqli_stmt_bind_param($stmt, "iss", $userId, $title, $description);
    
    // 4. Execute
    if (mysqli_stmt_execute($stmt)) {
        // Berhasil - ambil ID task yang baru dibuat
        $taskId = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);
        
        return [
            'success' => true, 
            'message' => 'Task berhasil dibuat',
            'task_id' => $taskId
        ];
    } else {
        // Gagal
        $error = mysqli_error($conn);
        mysqli_stmt_close($stmt);
        
        return [
            'success' => false, 
            'message' => 'Gagal membuat task: ' . $error
        ];
    }
}
```

---

## 🌊 Flow Aplikasi

### Flow 1: Register User

```
1. User buka: index.php?page=register
   ↓
2. Router tampilkan: views/auth/register_view.php
   ↓
3. User isi form & submit ke: ?page=process_register
   ↓
4. Router panggil: controllers/register.php
   ↓
5. Controller ambil input & panggil: registerUser()
   ↓
6. Service (auth_service.php):
   - Validasi input
   - Cek username/email sudah ada?
   - Hash password
   - Insert ke database
   ↓
7. Controller set flash message & redirect ke login
```

### Flow 2: Login User

```
1. User buka: index.php?page=login
   ↓
2. Router tampilkan: views/auth/login_view.php
   ↓
3. User isi form & submit ke: ?page=process_login
   ↓
4. Router panggil: controllers/login.php
   ↓
5. Controller ambil input & panggil: loginUser()
   ↓
6. Service (auth_service.php):
   - Ambil user dari database
   - Verify password
   - Return hasil
   ↓
7. Controller:
   - Jika berhasil: set session & redirect ke dashboard
   - Jika gagal: set flash error & redirect ke login
```

### Flow 3: Create Task

```
1. User di dashboard klik "Buat Task"
   ↓
2. User isi form & submit ke: ?page=task&action=create
   ↓
3. Router panggil: controllers/task_controller.php
   ↓
4. Controller:
   - Cek action = 'create'
   - Ambil input dari form
   - Panggil: createTask()
   ↓
5. Service (task_service.php):
   - Validasi input
   - Insert ke database
   - Return hasil
   ↓
6. Controller set flash message & redirect ke dashboard
   ↓
7. Dashboard tampilkan task baru
```

### Flow 4: Update Task

```
1. User klik tombol "Edit" di task
   ↓
2. Redirect ke: ?page=dashboard&edit=123
   ↓
3. Dashboard:
   - Ambil data task dengan ID 123
   - Tampilkan form dengan data task
   ↓
4. User ubah data & submit ke: ?page=task&action=update
   ↓
5. Controller panggil: updateTask()
   ↓
6. Service update database
   ↓
7. Redirect ke dashboard dengan flash message
```

### Flow 5: Delete Task

```
1. User klik tombol "Hapus" di task
   ↓
2. JavaScript confirm: "Yakin ingin menghapus?"
   ↓
3. Jika OK, redirect ke: ?page=task&action=delete&id=123
   ↓
4. Controller panggil: deleteTask()
   ↓
5. Service hapus dari database
   ↓
6. Redirect ke dashboard dengan flash message
```

---

## 💡 Tips Belajar

### 1. Belajar Bertahap

**Minggu 1: Database & Koneksi**
- Pahami struktur tabel
- Belajar relasi (Foreign Key)
- Coba query manual di phpMyAdmin

**Minggu 2: Autentikasi**
- Pahami register & login
- Belajar password hashing
- Pahami session

**Minggu 3: CRUD Task**
- Belajar prepared statement
- Pahami CRUD operations
- Coba modifikasi fitur

**Minggu 4: Eksplorasi**
- Tambah fitur baru
- Perbaiki bug
- Improve UI/UX

### 2. Cara Debug

**Tampilkan Error:**
```php
// Tambahkan di awal file
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

**Debug Variable:**
```php
// Lihat isi variable
echo "<pre>";
print_r($variable);
echo "</pre>";

// Atau
var_dump($variable);
```

**Debug Query:**
```php
// Lihat error MySQL
if (!mysqli_stmt_execute($stmt)) {
    echo "Error: " . mysqli_error($conn);
}
```

### 3. Eksperimen

**Coba modifikasi:**
- Tambah kolom "notes" di tabel tasks
- Buat fitur search task
- Tambah pagination
- Buat filter by date range
- Tambah fitur share task ke user lain

### 4. Baca Kode Orang Lain

- Buka GitHub, cari proyek PHP
- Baca dokumentasi PHP: https://www.php.net/manual/en/
- Join komunitas: Facebook Group, Discord, Forum

### 5. Praktik Konsisten

- Coding minimal 1 jam per hari
- Buat mini project sendiri
- Jangan copy-paste, ketik manual
- Pahami setiap baris kode

---

## 🎓 Latihan

### Latihan 1: Tambah Fitur Search
Buat fitur search task berdasarkan judul.

**Hint:**
```php
// Di service
$query = "SELECT * FROM tasks WHERE user_id = ? AND title LIKE ?";
$searchTerm = "%$keyword%";
mysqli_stmt_bind_param($stmt, "is", $userId, $searchTerm);
```

### Latihan 2: Tambah Kolom Notes
Tambah kolom "notes" di tabel tasks untuk catatan tambahan.

**Hint:**
```sql
ALTER TABLE tasks ADD COLUMN notes TEXT AFTER description;
```

### Latihan 3: Filter by Date Range
Buat filter task berdasarkan range tanggal.

**Hint:**
```php
$query = "SELECT * FROM tasks WHERE user_id = ? AND due_date BETWEEN ? AND ?";
```

### Latihan 4: Statistik per Kategori
Tampilkan jumlah task per kategori.

**Hint:**
```sql
SELECT c.name, COUNT(t.id) as total
FROM categories c
LEFT JOIN tasks t ON c.id = t.category_id
WHERE c.user_id = ?
GROUP BY c.id
```

---

## 📞 Troubleshooting

### Error: "Connection failed"
```
Solusi:
1. Cek XAMPP/WAMP sudah running
2. Cek username/password di config/database.php
3. Cek nama database sudah dibuat
```

### Error: "Undefined function mysqli_prepare"
```
Solusi:
1. Aktifkan extension mysqli di php.ini
2. Restart Apache
```

### Error: "Headers already sent"
```
Solusi:
1. Pastikan tidak ada output (echo/html) sebelum header()
2. Cek tidak ada spasi sebelum <?php
3. Gunakan exit() setelah header()
```

### Error: "Call to undefined function password_hash"
```
Solusi:
1. Update PHP ke versi 5.5 atau lebih baru
2. Atau gunakan library password_compat
```

---

## 🚀 Next Steps

Setelah menguasai proyek ini, lanjut belajar:

1. **OOP PHP** - Belajar class, object, inheritance
2. **PDO** - Alternative dari MySQLi (lebih modern)
3. **Framework** - Laravel, CodeIgniter, Symfony
4. **API** - Buat REST API dengan JSON
5. **JavaScript** - AJAX, Fetch API untuk dynamic content
6. **Security** - CSRF protection, XSS prevention
7. **Deployment** - Upload ke hosting, domain

---

## 📝 Kesimpulan

Proyek ini mengajarkan fundamental PHP yang sangat penting:
- Database design & relasi
- CRUD operations
- Security (prepared statement, password hashing)
- Separation of concerns (MVC pattern)
- Routing & session management

**Selamat belajar! 🎉**

Jika ada pertanyaan, jangan ragu untuk bertanya atau eksperimen sendiri.
Remember: **The best way to learn is by doing!**
