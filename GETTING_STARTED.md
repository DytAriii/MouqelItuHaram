# 🚀 GETTING STARTED - Panduan Cepat Memulai

## 📋 Checklist Persiapan

Sebelum memulai, pastikan Anda sudah punya:

- [ ] XAMPP/WAMP/MAMP terinstall
- [ ] Text Editor (VS Code, Sublime, Notepad++)
- [ ] Browser (Chrome, Firefox, Edge)
- [ ] Pemahaman dasar HTML

---

## ⚡ Quick Start (5 Menit)

### Step 1: Download & Extract
```bash
# Download project ini
# Extract ke folder htdocs (XAMPP) atau www (WAMP)
```

### Step 2: Start Server
```bash
# Buka XAMPP Control Panel
# Start Apache
# Start MySQL
```

### Step 3: Create Database
```bash
# Buka browser: http://localhost/phpmyadmin
# Klik "New" untuk buat database baru
# Nama database: todolist_db
# Collation: utf8mb4_unicode_ci
# Klik "Create"
```

### Step 4: Import Schema
```bash
# Di phpMyAdmin, pilih database todolist_db
# Klik tab "Import"
# Choose file: database_schema.sql
# Klik "Go"
```

### Step 5: Test Connection
```bash
# Buka browser: http://localhost/nama-folder-project/test_connection.php
# Pastikan semua test berhasil (✅)
```

### Step 6: Run Application
```bash
# Buka browser: http://localhost/nama-folder-project/public/index.php
# Selamat! Aplikasi sudah berjalan 🎉
```

---

## 📚 Urutan Belajar (Recommended)

### Week 1: Database & Koneksi
**Tujuan:** Pahami struktur database dan cara koneksi

**Yang Dipelajari:**
1. Buka `database_schema.sql` - Pahami struktur tabel
2. Buka `config/database.php` - Pahami cara koneksi
3. Coba query manual di phpMyAdmin

**Latihan:**
```sql
-- Coba query ini di phpMyAdmin
SELECT * FROM users;
SELECT * FROM tasks WHERE user_id = 1;
SELECT t.*, c.name FROM tasks t LEFT JOIN categories c ON t.category_id = c.id;
```

**File yang Dibaca:**
- `database_schema.sql`
- `config/database.php`
- `DOKUMENTASI.md` (bagian Database)

---

### Week 2: Autentikasi (Register & Login)
**Tujuan:** Pahami cara register dan login user

**Yang Dipelajari:**
1. Flow register: Form → Controller → Service → Database
2. Password hashing dengan `password_hash()`
3. Password verify dengan `password_verify()`
4. Session management

**Trace Flow:**
```
1. Buka: public/index.php
2. Cari: case 'register'
3. Buka: views/auth/register_view.php
4. Lihat form action: ?page=process_register
5. Kembali ke: public/index.php
6. Cari: case 'process_register'
7. Buka: controllers/register.php
8. Buka: services/auth_service.php
9. Baca function: registerUser()
```

**Latihan:**
1. Register user baru
2. Cek di database apakah password ter-hash
3. Login dengan user tersebut
4. Coba login dengan password salah

**File yang Dibaca:**
- `views/auth/register_view.php`
- `views/auth/login_view.php`
- `controllers/register.php`
- `controllers/login.php`
- `services/auth_service.php`
- `DOKUMENTASI.md` (bagian Autentikasi)

---

### Week 3: CRUD Task
**Tujuan:** Pahami operasi Create, Read, Update, Delete

**Yang Dipelajari:**
1. Prepared statement untuk keamanan
2. CRUD operations
3. JOIN query untuk relasi tabel
4. Filter data

**Trace Flow CREATE:**
```
1. Dashboard → Form "Buat Task Baru"
2. Submit form → ?page=task&action=create
3. Buka: controllers/task_controller.php
4. Cari: case 'create'
5. Buka: services/task_service.php
6. Baca function: createTask()
```

**Latihan:**
1. Buat task baru
2. Edit task
3. Hapus task
4. Filter task by status
5. Tambah kategori baru

**File yang Dibaca:**
- `views/dashboard_view.php`
- `controllers/task_controller.php`
- `controllers/category_controller.php`
- `services/task_service.php`
- `services/category_service.php`
- `DOKUMENTASI.md` (bagian CRUD)

---

### Week 4: Prepared Statement (Deep Dive)
**Tujuan:** Pahami prepared statement secara mendalam

**Yang Dipelajari:**
1. Kenapa prepared statement penting
2. Cara kerja prepared statement
3. Tipe data parameter (i, s, d, b)
4. Bind parameter
5. Fetch result

**Contoh Kode untuk Dipelajari:**
```php
// File: services/task_service.php
// Function: getTasksByUser()

// Baca baris per baris:
$stmt = mysqli_prepare($conn, "SELECT * FROM tasks WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$tasks = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);
```

**Latihan:**
1. Buat function baru dengan prepared statement
2. Coba query dengan multiple parameter
3. Coba query dengan JOIN

**File yang Dibaca:**
- Semua file di folder `services/`
- `DOKUMENTASI.md` (bagian Prepared Statement)
- `CARA_MEMBACA_SINTAKS.md` (bagian MySQLi)

---

## 🎯 Cara Efektif Belajar dari Project Ini

### 1. Jangan Langsung Baca Semua
**❌ Salah:**
- Buka semua file sekaligus
- Baca dari atas ke bawah tanpa paham

**✅ Benar:**
- Pilih 1 fitur (misal: Register)
- Trace flow dari awal sampai akhir
- Pahami setiap baris kode
- Coba modifikasi

### 2. Gunakan Debugging
```php
// Tambahkan di kode untuk debug
echo "<pre>";
print_r($variable);
echo "</pre>";
die(); // Stop execution
```

### 3. Eksperimen
**Contoh Eksperimen:**
1. Tambah kolom "notes" di tabel tasks
2. Tampilkan notes di dashboard
3. Buat form untuk edit notes

### 4. Buat Catatan
Buat file `CATATAN_SAYA.md` untuk mencatat:
- Hal yang sudah dipahami
- Hal yang belum dipahami
- Pertanyaan yang muncul
- Ide fitur baru

---

## 🔍 Troubleshooting Common Issues

### Issue 1: Blank Page
**Gejala:** Halaman putih, tidak ada error

**Solusi:**
```php
// Tambahkan di awal file
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Issue 2: Connection Failed
**Gejala:** Error "Connection failed"

**Solusi:**
1. Cek XAMPP/WAMP running
2. Cek MySQL service start
3. Cek config/database.php
4. Jalankan test_connection.php

### Issue 3: Table Not Found
**Gejala:** Error "Table 'todolist_db.users' doesn't exist"

**Solusi:**
1. Buka phpMyAdmin
2. Import database_schema.sql
3. Refresh browser

### Issue 4: Headers Already Sent
**Gejala:** Error "Cannot modify header information"

**Solusi:**
1. Pastikan tidak ada output sebelum `header()`
2. Cek tidak ada spasi sebelum `<?php`
3. Gunakan `exit()` setelah `header()`

### Issue 5: Undefined Function mysqli_prepare
**Gejala:** Error "Call to undefined function mysqli_prepare"

**Solusi:**
1. Buka php.ini
2. Cari `extension=mysqli`
3. Hapus `;` di depannya (uncomment)
4. Restart Apache

---

## 📖 Resource Belajar

### Dokumentasi Project
1. **README.md** - Overview project
2. **DOKUMENTASI.md** - Dokumentasi lengkap
3. **CARA_MEMBACA_SINTAKS.md** - Cara baca kode PHP
4. **COMMAND_REFERENCE.md** - Referensi command cepat

### Dokumentasi Official
1. PHP Manual: https://www.php.net/manual/en/
2. MySQLi: https://www.php.net/manual/en/book.mysqli.php
3. MySQL: https://dev.mysql.com/doc/

### Tutorial Online
1. W3Schools PHP: https://www.w3schools.com/php/
2. PHP The Right Way: https://phptherightway.com/
3. Laracasts (video): https://laracasts.com/

### Komunitas
1. Stack Overflow: https://stackoverflow.com/questions/tagged/php
2. Reddit r/PHP: https://www.reddit.com/r/PHP/
3. Facebook Group: "PHP Indonesia"

---

## 🎓 Challenge untuk Anda

Setelah memahami project ini, coba challenge berikut:

### Challenge 1: Search Feature
**Difficulty:** ⭐ Easy

Buat fitur search task berdasarkan judul.

**Hint:**
```php
// Di service
$query = "SELECT * FROM tasks WHERE user_id = ? AND title LIKE ?";
$searchTerm = "%$keyword%";
```

### Challenge 2: Task Notes
**Difficulty:** ⭐ Easy

Tambah kolom "notes" di tabel tasks untuk catatan tambahan.

**Hint:**
```sql
ALTER TABLE tasks ADD COLUMN notes TEXT AFTER description;
```

### Challenge 3: Due Date Alert
**Difficulty:** ⭐⭐ Medium

Tampilkan alert jika task mendekati deadline (3 hari lagi).

**Hint:**
```php
$daysLeft = (strtotime($task['due_date']) - time()) / (60 * 60 * 24);
if ($daysLeft <= 3 && $daysLeft > 0) {
    echo "⚠️ Deadline soon!";
}
```

### Challenge 4: Task Priority Color
**Difficulty:** ⭐⭐ Medium

Beri warna berbeda untuk setiap priority (high=red, medium=yellow, low=green).

### Challenge 5: Export to CSV
**Difficulty:** ⭐⭐⭐ Hard

Buat fitur export task ke file CSV.

**Hint:**
```php
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="tasks.csv"');
```

### Challenge 6: Share Task
**Difficulty:** ⭐⭐⭐ Hard

Buat fitur untuk share task ke user lain.

**Hint:**
- Buat tabel `task_shares` dengan kolom: task_id, shared_to_user_id
- Buat form untuk pilih user
- Tampilkan shared tasks di dashboard

---

## 💡 Tips Sukses

### 1. Konsisten
- Coding minimal 1 jam per hari
- Jangan skip hari

### 2. Praktik > Teori
- Jangan hanya baca, langsung praktik
- Ketik manual, jangan copy-paste

### 3. Bertanya
- Jika stuck, jangan malu bertanya
- Google adalah teman terbaik
- Join komunitas

### 4. Build Portfolio
- Setelah paham, buat project sendiri
- Upload ke GitHub
- Tambahkan ke portfolio

### 5. Next Level
Setelah menguasai ini, lanjut ke:
1. OOP PHP
2. PDO (alternative MySQLi)
3. Framework (Laravel, CodeIgniter)
4. REST API
5. JavaScript & AJAX

---

## 🎉 Selamat Belajar!

Remember:
> "The expert in anything was once a beginner."

Jangan takut salah, jangan takut error. Setiap error adalah kesempatan belajar!

**Good luck! 🚀**

---

## 📞 Need Help?

Jika ada pertanyaan atau menemukan bug:
1. Baca dokumentasi terlebih dahulu
2. Coba debug sendiri
3. Google error message
4. Tanya di komunitas

**Happy Coding! 💻**
