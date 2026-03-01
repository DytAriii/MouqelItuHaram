# ✅ LEARNING CHECKLIST - Track Progress Anda

Gunakan checklist ini untuk melacak progress belajar Anda. Centang setiap item setelah Anda memahaminya.

---

## 📦 Setup & Installation

- [ ] XAMPP/WAMP terinstall dan berjalan
- [ ] Database `todolist_db` sudah dibuat
- [ ] File `database_schema.sql` sudah di-import
- [ ] Test connection berhasil (test_connection.php)
- [ ] Aplikasi bisa diakses di browser
- [ ] Bisa register user baru
- [ ] Bisa login dengan user yang dibuat

---

## 🗄️ Database Concepts

### Struktur Tabel
- [ ] Memahami struktur tabel `users`
- [ ] Memahami struktur tabel `categories`
- [ ] Memahami struktur tabel `tasks`
- [ ] Memahami tipe data kolom (INT, VARCHAR, TEXT, ENUM, etc)
- [ ] Memahami PRIMARY KEY
- [ ] Memahami AUTO_INCREMENT

### Relasi Tabel
- [ ] Memahami FOREIGN KEY
- [ ] Memahami relasi One-to-Many (1:N)
- [ ] Memahami ON DELETE CASCADE
- [ ] Memahami ON DELETE SET NULL
- [ ] Bisa membaca diagram relasi tabel

### SQL Query
- [ ] Bisa menulis SELECT query
- [ ] Bisa menulis INSERT query
- [ ] Bisa menulis UPDATE query
- [ ] Bisa menulis DELETE query
- [ ] Memahami WHERE clause
- [ ] Memahami ORDER BY
- [ ] Memahami LIMIT
- [ ] Memahami COUNT() dan aggregate functions
- [ ] Memahami GROUP BY

### JOIN Query
- [ ] Memahami konsep JOIN
- [ ] Memahami INNER JOIN
- [ ] Memahami LEFT JOIN
- [ ] Bisa menulis query dengan JOIN
- [ ] Bisa JOIN 3 tabel atau lebih

---

## 🐘 PHP Basics

### Sintaks Dasar
- [ ] Memahami tag PHP `<?php ?>`
- [ ] Memahami variable `$nama`
- [ ] Memahami tipe data (string, integer, boolean, array)
- [ ] Memahami operator aritmatika (+, -, *, /, %)
- [ ] Memahami operator perbandingan (==, ===, !=, <, >)
- [ ] Memahami operator logika (&&, ||, !)
- [ ] Memahami semicolon `;` di akhir statement

### Control Structure
- [ ] Memahami if-else
- [ ] Memahami if-elseif-else
- [ ] Memahami switch-case
- [ ] Memahami ternary operator `? :`
- [ ] Memahami null coalescing operator `??`

### Loop
- [ ] Memahami for loop
- [ ] Memahami while loop
- [ ] Memahami foreach loop
- [ ] Memahami foreach dengan key-value
- [ ] Memahami break dan continue

### Function
- [ ] Memahami cara membuat function
- [ ] Memahami parameter function
- [ ] Memahami return value
- [ ] Memahami global variable
- [ ] Memahami scope (local vs global)

### Array
- [ ] Memahami indexed array
- [ ] Memahami associative array
- [ ] Memahami multi-dimensional array
- [ ] Memahami array functions (count, in_array, array_push, etc)

### String
- [ ] Memahami string concatenation
- [ ] Memahami string functions (strlen, strtoupper, substr, etc)
- [ ] Memahami explode dan implode

---

## 🔐 Security

### Password Security
- [ ] Memahami kenapa tidak boleh simpan password plain text
- [ ] Memahami `password_hash()`
- [ ] Memahami `password_verify()`
- [ ] Memahami bcrypt algorithm

### SQL Injection
- [ ] Memahami apa itu SQL injection
- [ ] Memahami bahaya SQL injection
- [ ] Memahami kenapa prepared statement penting
- [ ] Bisa membedakan query aman vs tidak aman

### XSS (Cross-Site Scripting)
- [ ] Memahami apa itu XSS
- [ ] Memahami `htmlspecialchars()`
- [ ] Memahami kapan harus sanitize input
- [ ] Memahami kapan harus escape output

---

## 🔌 MySQLi (Procedural)

### Connection
- [ ] Memahami `mysqli_connect()`
- [ ] Memahami parameter koneksi (host, user, pass, db)
- [ ] Memahami cara cek koneksi berhasil/gagal
- [ ] Memahami `mysqli_connect_error()`
- [ ] Memahami `mysqli_set_charset()`
- [ ] Memahami `mysqli_close()`

### Prepared Statement
- [ ] Memahami konsep prepared statement
- [ ] Memahami `mysqli_prepare()`
- [ ] Memahami placeholder `?`
- [ ] Memahami `mysqli_stmt_bind_param()`
- [ ] Memahami tipe parameter (i, s, d, b)
- [ ] Memahami `mysqli_stmt_execute()`
- [ ] Memahami `mysqli_stmt_get_result()`
- [ ] Memahami `mysqli_fetch_assoc()`
- [ ] Memahami `mysqli_fetch_all()`
- [ ] Memahami `mysqli_stmt_close()`

### Error Handling
- [ ] Memahami `mysqli_error()`
- [ ] Memahami `mysqli_errno()`
- [ ] Memahami `mysqli_affected_rows()`
- [ ] Memahami `mysqli_insert_id()`
- [ ] Memahami `mysqli_num_rows()`

---

## 🏗️ Architecture

### MVC Pattern
- [ ] Memahami konsep MVC
- [ ] Memahami peran Controller
- [ ] Memahami peran Service (Model)
- [ ] Memahami peran View
- [ ] Memahami separation of concerns

### Routing
- [ ] Memahami routing dengan switch-case
- [ ] Memahami `$_GET['page']`
- [ ] Memahami query string (?page=login)
- [ ] Memahami include/require
- [ ] Memahami include vs require
- [ ] Memahami include_once vs require_once

### Session
- [ ] Memahami `session_start()`
- [ ] Memahami `$_SESSION`
- [ ] Memahami cara set session
- [ ] Memahami cara get session
- [ ] Memahami `isset()` untuk cek session
- [ ] Memahami `unset()` untuk hapus session
- [ ] Memahami `session_destroy()`

### Flash Message
- [ ] Memahami konsep flash message
- [ ] Memahami cara set flash message
- [ ] Memahami cara get dan hapus flash message
- [ ] Memahami kapan menggunakan flash message

---

## 📁 Project Structure

### Config
- [ ] Memahami file `config/database.php`
- [ ] Memahami konstanta `define()`
- [ ] Memahami global variable `$conn`

### Controllers
- [ ] Memahami tugas controller
- [ ] Memahami `controllers/login.php`
- [ ] Memahami `controllers/register.php`
- [ ] Memahami `controllers/logout.php`
- [ ] Memahami `controllers/task_controller.php`
- [ ] Memahami `controllers/category_controller.php`
- [ ] Memahami kapan menggunakan controller

### Services
- [ ] Memahami tugas service
- [ ] Memahami `services/auth_service.php`
- [ ] Memahami `services/task_service.php`
- [ ] Memahami `services/category_service.php`
- [ ] Memahami return value service (array dengan success/message)
- [ ] Memahami kapan menggunakan service

### Helpers
- [ ] Memahami tugas helper
- [ ] Memahami `helpers/helper.php`
- [ ] Memahami function `redirect()`
- [ ] Memahami function `sanitize()`
- [ ] Memahami function `isLoggedIn()`
- [ ] Memahami function `requireLogin()`
- [ ] Memahami function `requireGuest()`
- [ ] Memahami function `setFlash()` dan `getFlash()`

### Views
- [ ] Memahami tugas view
- [ ] Memahami `views/home_view.php`
- [ ] Memahami `views/auth/login_view.php`
- [ ] Memahami `views/auth/register_view.php`
- [ ] Memahami `views/dashboard_view.php`
- [ ] Memahami cara menampilkan data di view
- [ ] Memahami cara escape output dengan `e()`

### Public
- [ ] Memahami `public/index.php` sebagai router
- [ ] Memahami switch-case routing
- [ ] Memahami flow request-response

---

## 🔄 CRUD Operations

### Create (INSERT)
- [ ] Memahami flow create task
- [ ] Memahami validasi input
- [ ] Memahami prepared statement untuk INSERT
- [ ] Memahami `mysqli_insert_id()`
- [ ] Bisa membuat fitur create sendiri

### Read (SELECT)
- [ ] Memahami flow read tasks
- [ ] Memahami prepared statement untuk SELECT
- [ ] Memahami `mysqli_fetch_assoc()`
- [ ] Memahami `mysqli_fetch_all()`
- [ ] Memahami filter data (WHERE)
- [ ] Memahami JOIN untuk relasi
- [ ] Bisa membuat fitur read sendiri

### Update
- [ ] Memahami flow update task
- [ ] Memahami prepared statement untuk UPDATE
- [ ] Memahami `mysqli_affected_rows()`
- [ ] Memahami cara pre-fill form dengan data existing
- [ ] Bisa membuat fitur update sendiri

### Delete
- [ ] Memahami flow delete task
- [ ] Memahami prepared statement untuk DELETE
- [ ] Memahami konfirmasi sebelum delete (JavaScript)
- [ ] Memahami CASCADE delete
- [ ] Bisa membuat fitur delete sendiri

---

## 🎯 Features

### Authentication
- [ ] Memahami flow register
- [ ] Memahami flow login
- [ ] Memahami flow logout
- [ ] Memahami validasi input
- [ ] Memahami cek username/email duplicate
- [ ] Memahami session management

### Task Management
- [ ] Memahami create task
- [ ] Memahami read/list tasks
- [ ] Memahami update task
- [ ] Memahami delete task
- [ ] Memahami filter by status
- [ ] Memahami task statistics

### Category Management
- [ ] Memahami create category
- [ ] Memahami list categories
- [ ] Memahami delete category
- [ ] Memahami relasi task-category

### Dashboard
- [ ] Memahami tampilan dashboard
- [ ] Memahami statistik task
- [ ] Memahami filter task
- [ ] Memahami form create/edit task
- [ ] Memahami manajemen kategori

---

## 🐛 Debugging

### Error Handling
- [ ] Memahami `error_reporting()`
- [ ] Memahami `ini_set('display_errors')`
- [ ] Memahami cara membaca error message
- [ ] Memahami cara membaca stack trace

### Debugging Tools
- [ ] Memahami `echo` untuk debug
- [ ] Memahami `print_r()` untuk debug array
- [ ] Memahami `var_dump()` untuk debug variable
- [ ] Memahami `die()` untuk stop execution
- [ ] Memahami cara debug SQL query

### Common Errors
- [ ] Bisa fix "Connection failed"
- [ ] Bisa fix "Table not found"
- [ ] Bisa fix "Headers already sent"
- [ ] Bisa fix "Undefined variable"
- [ ] Bisa fix "Undefined function"
- [ ] Bisa fix "Parse error"
- [ ] Bisa fix "SQL syntax error"

---

## 🎓 Advanced Concepts

### Dynamic Query
- [ ] Memahami query dengan kondisi dinamis
- [ ] Memahami bind parameter dinamis
- [ ] Memahami `call_user_func_array()`

### Date & Time
- [ ] Memahami `date()` function
- [ ] Memahami `strtotime()` function
- [ ] Memahami format tanggal
- [ ] Memahami kalkulasi tanggal

### File Organization
- [ ] Memahami kenapa perlu pisah file
- [ ] Memahami struktur folder yang baik
- [ ] Memahami naming convention
- [ ] Memahami code organization

---

## 🚀 Next Steps

### Setelah Menguasai Project Ini
- [ ] Belajar OOP PHP (Class, Object, Inheritance)
- [ ] Belajar PDO (alternative MySQLi)
- [ ] Belajar Composer (dependency manager)
- [ ] Belajar Framework (Laravel, CodeIgniter)
- [ ] Belajar REST API
- [ ] Belajar JavaScript & AJAX
- [ ] Belajar Git & GitHub
- [ ] Build portfolio project

---

## 💪 Challenges Completed

- [ ] Challenge 1: Search Feature
- [ ] Challenge 2: Task Notes
- [ ] Challenge 3: Due Date Alert
- [ ] Challenge 4: Task Priority Color
- [ ] Challenge 5: Export to CSV
- [ ] Challenge 6: Share Task

---

## 📝 Personal Notes

Gunakan space di bawah untuk catatan pribadi Anda:

### Hal yang Sudah Dipahami
```
(Tulis di sini)
```

### Hal yang Masih Bingung
```
(Tulis di sini)
```

### Pertanyaan untuk Dicari Jawabannya
```
(Tulis di sini)
```

### Ide Fitur Baru
```
(Tulis di sini)
```

---

## 🎉 Completion

Jika Anda sudah centang semua checklist di atas, SELAMAT! 🎊

Anda sudah menguasai:
- ✅ PHP Procedural
- ✅ MySQLi Prepared Statement
- ✅ CRUD Operations
- ✅ Database Relations
- ✅ Authentication
- ✅ MVC Pattern
- ✅ Security Basics

**You're ready for the next level! 🚀**

---

**Tips:** Print atau save checklist ini, dan centang secara berkala untuk track progress Anda!
