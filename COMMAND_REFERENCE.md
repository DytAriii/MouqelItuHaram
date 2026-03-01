# 🔧 COMMAND REFERENCE - Quick Guide

## 📊 MySQL Commands

### Database Management
```sql
-- Lihat semua database
SHOW DATABASES;

-- Buat database baru
CREATE DATABASE todolist_db;

-- Gunakan database
USE todolist_db;

-- Hapus database
DROP DATABASE todolist_db;
```

### Table Management
```sql
-- Lihat semua tabel
SHOW TABLES;

-- Lihat struktur tabel
DESCRIBE users;
DESC tasks;

-- Lihat CREATE statement
SHOW CREATE TABLE tasks;

-- Hapus tabel
DROP TABLE tasks;

-- Kosongkan tabel (hapus semua data)
TRUNCATE TABLE tasks;
```

### CRUD Operations

#### CREATE (INSERT)
```sql
-- Insert 1 row
INSERT INTO users (username, email, password) 
VALUES ('john', 'john@example.com', 'hashed_password');

-- Insert multiple rows
INSERT INTO tasks (user_id, title, status) VALUES
(1, 'Task 1', 'pending'),
(1, 'Task 2', 'in_progress'),
(1, 'Task 3', 'completed');
```

#### READ (SELECT)
```sql
-- Select semua kolom
SELECT * FROM users;

-- Select kolom tertentu
SELECT id, username, email FROM users;

-- WHERE clause
SELECT * FROM tasks WHERE user_id = 1;
SELECT * FROM tasks WHERE status = 'pending';
SELECT * FROM tasks WHERE priority = 'high' AND status = 'pending';

-- ORDER BY
SELECT * FROM tasks ORDER BY created_at DESC;
SELECT * FROM tasks ORDER BY priority ASC, created_at DESC;

-- LIMIT
SELECT * FROM tasks LIMIT 10;
SELECT * FROM tasks LIMIT 5 OFFSET 10;

-- COUNT
SELECT COUNT(*) FROM tasks;
SELECT COUNT(*) FROM tasks WHERE status = 'completed';

-- GROUP BY
SELECT status, COUNT(*) as total FROM tasks GROUP BY status;
SELECT category_id, COUNT(*) as total FROM tasks GROUP BY category_id;
```

#### UPDATE
```sql
-- Update 1 row
UPDATE tasks SET status = 'completed' WHERE id = 1;

-- Update multiple columns
UPDATE tasks 
SET status = 'in_progress', priority = 'high' 
WHERE id = 1;

-- Update dengan kondisi
UPDATE tasks SET status = 'completed' WHERE user_id = 1 AND status = 'pending';
```

#### DELETE
```sql
-- Delete 1 row
DELETE FROM tasks WHERE id = 1;

-- Delete dengan kondisi
DELETE FROM tasks WHERE status = 'completed';
DELETE FROM tasks WHERE user_id = 1;

-- Delete semua (HATI-HATI!)
DELETE FROM tasks;
```

### JOIN Operations
```sql
-- INNER JOIN (hanya data yang match)
SELECT t.*, c.name as category_name
FROM tasks t
INNER JOIN categories c ON t.category_id = c.id;

-- LEFT JOIN (semua data dari tabel kiri)
SELECT t.*, c.name as category_name
FROM tasks t
LEFT JOIN categories c ON t.category_id = c.id;

-- JOIN 3 tabel
SELECT t.*, c.name as category_name, u.username
FROM tasks t
LEFT JOIN categories c ON t.category_id = c.id
INNER JOIN users u ON t.user_id = u.id;

-- JOIN dengan WHERE
SELECT t.*, c.name as category_name
FROM tasks t
LEFT JOIN categories c ON t.category_id = c.id
WHERE t.user_id = 1 AND t.status = 'pending';
```

### Aggregate Functions
```sql
-- COUNT
SELECT COUNT(*) as total_tasks FROM tasks;

-- SUM
SELECT SUM(column_name) FROM table_name;

-- AVG
SELECT AVG(column_name) FROM table_name;

-- MIN & MAX
SELECT MIN(created_at) as oldest, MAX(created_at) as newest FROM tasks;

-- GROUP BY dengan aggregate
SELECT status, COUNT(*) as total, 
       MIN(created_at) as oldest, 
       MAX(created_at) as newest
FROM tasks
GROUP BY status;
```

### Date Functions
```sql
-- Tanggal hari ini
SELECT CURDATE();
SELECT NOW();

-- Format tanggal
SELECT DATE_FORMAT(created_at, '%d/%m/%Y') FROM tasks;

-- Filter by date
SELECT * FROM tasks WHERE due_date = '2026-03-15';
SELECT * FROM tasks WHERE due_date >= '2026-03-01' AND due_date <= '2026-03-31';
SELECT * FROM tasks WHERE MONTH(due_date) = 3 AND YEAR(due_date) = 2026;

-- Date difference
SELECT DATEDIFF(due_date, NOW()) as days_left FROM tasks;
```

---

## 🐘 PHP MySQLi Commands

### Connection
```php
// Koneksi database
$conn = mysqli_connect('localhost', 'root', '', 'todolist_db');

// Cek koneksi
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8mb4");

// Tutup koneksi
mysqli_close($conn);
```

### Prepared Statement

#### SELECT
```php
// Prepare
$stmt = mysqli_prepare($conn, "SELECT id, username FROM users WHERE id = ?");

// Bind parameter
mysqli_stmt_bind_param($stmt, "i", $userId);

// Execute
mysqli_stmt_execute($stmt);

// Get result
$result = mysqli_stmt_get_result($stmt);

// Fetch 1 row
$user = mysqli_fetch_assoc($result);

// Fetch all rows
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Close
mysqli_stmt_close($stmt);
```

#### INSERT
```php
$stmt = mysqli_prepare($conn, "INSERT INTO tasks (user_id, title, status) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iss", $userId, $title, $status);

if (mysqli_stmt_execute($stmt)) {
    $lastId = mysqli_insert_id($conn);
    echo "Success! ID: " . $lastId;
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
```

#### UPDATE
```php
$stmt = mysqli_prepare($conn, "UPDATE tasks SET title = ?, status = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "ssi", $title, $status, $taskId);

if (mysqli_stmt_execute($stmt)) {
    $affected = mysqli_stmt_affected_rows($stmt);
    echo "Updated " . $affected . " rows";
}

mysqli_stmt_close($stmt);
```

#### DELETE
```php
$stmt = mysqli_prepare($conn, "DELETE FROM tasks WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $taskId);

if (mysqli_stmt_execute($stmt)) {
    echo "Deleted successfully";
}

mysqli_stmt_close($stmt);
```

### Parameter Types
```php
// i = integer
mysqli_stmt_bind_param($stmt, "i", $userId);

// s = string
mysqli_stmt_bind_param($stmt, "s", $username);

// d = double (float)
mysqli_stmt_bind_param($stmt, "d", $price);

// b = blob (binary)
mysqli_stmt_bind_param($stmt, "b", $imageData);

// Multiple parameters
mysqli_stmt_bind_param($stmt, "iss", $userId, $title, $description);
mysqli_stmt_bind_param($stmt, "issd", $id, $name, $email, $price);
```

### Error Handling
```php
// Cek error koneksi
if (!$conn) {
    die("Error: " . mysqli_connect_error());
}

// Cek error query
if (!mysqli_stmt_execute($stmt)) {
    echo "Error: " . mysqli_error($conn);
    echo "Error code: " . mysqli_errno($conn);
}

// Get affected rows
$affected = mysqli_stmt_affected_rows($stmt);

// Get number of rows
$numRows = mysqli_stmt_num_rows($stmt);
```

---

## 🔐 PHP Security Functions

### Password Hashing
```php
// Hash password (register)
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
// Output: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi

// Verify password (login)
if (password_verify($password, $hashedPassword)) {
    echo "Password correct!";
} else {
    echo "Password wrong!";
}

// Check if password needs rehash
if (password_needs_rehash($hashedPassword, PASSWORD_DEFAULT)) {
    $newHash = password_hash($password, PASSWORD_DEFAULT);
    // Update database
}
```

### Input Sanitization
```php
// Sanitize string (prevent XSS)
$clean = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');

// Trim whitespace
$clean = trim($input);

// Remove tags
$clean = strip_tags($input);

// Validate email
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Valid email";
}

// Validate URL
if (filter_var($url, FILTER_VALIDATE_URL)) {
    echo "Valid URL";
}

// Sanitize integer
$id = filter_var($input, FILTER_SANITIZE_NUMBER_INT);

// Kombinasi
$clean = htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
```

---

## 🍪 PHP Session Management

### Session Basics
```php
// Start session (di awal file)
session_start();

// Set session
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'john';

// Get session
$userId = $_SESSION['user_id'];

// Check if session exists
if (isset($_SESSION['user_id'])) {
    echo "Logged in";
}

// Unset specific session
unset($_SESSION['user_id']);

// Destroy all sessions
session_unset();
session_destroy();
```

### Flash Messages
```php
// Set flash message
$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Task created successfully'
];

// Get and remove flash message
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    
    echo $flash['message'];
}
```

---

## 🔄 PHP Redirect & Headers

### Redirect
```php
// Simple redirect
header("Location: index.php");
exit();

// Redirect with query string
header("Location: index.php?page=dashboard");
exit();

// Redirect with status code
header("Location: index.php", true, 301); // Permanent
header("Location: index.php", true, 302); // Temporary
exit();
```

### Other Headers
```php
// Set content type
header("Content-Type: application/json");
header("Content-Type: text/html; charset=UTF-8");

// Set status code
http_response_code(404);
http_response_code(500);

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
```

---

## 🐛 PHP Debugging

### Display Errors
```php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Disable error reporting (production)
error_reporting(0);
ini_set('display_errors', 0);
```

### Debug Variables
```php
// Print readable format
echo "<pre>";
print_r($array);
echo "</pre>";

// Dump variable with type info
var_dump($variable);

// Dump and die
echo "<pre>";
var_dump($variable);
die();

// Check variable type
echo gettype($variable);

// Check if variable is set
if (isset($variable)) {
    echo "Variable is set";
}

// Check if variable is empty
if (empty($variable)) {
    echo "Variable is empty";
}
```

### Debug SQL
```php
// Show SQL error
echo mysqli_error($conn);

// Show error number
echo mysqli_errno($conn);

// Show affected rows
echo mysqli_affected_rows($conn);

// Show last insert ID
echo mysqli_insert_id($conn);
```

---

## 📅 PHP Date & Time

### Get Current Date/Time
```php
// Current timestamp
echo time(); // 1709251200

// Current date
echo date('Y-m-d'); // 2026-03-01
echo date('d/m/Y'); // 01/03/2026

// Current datetime
echo date('Y-m-d H:i:s'); // 2026-03-01 14:30:00

// Day name
echo date('l'); // Sunday
echo date('D'); // Sun
```

### Format Date
```php
// From string to timestamp
$timestamp = strtotime('2026-03-15');

// Format timestamp
echo date('d/m/Y', $timestamp); // 15/03/2026

// Format from database
$dbDate = '2026-03-15';
echo date('d/m/Y', strtotime($dbDate)); // 15/03/2026
```

### Date Calculations
```php
// Add days
$tomorrow = date('Y-m-d', strtotime('+1 day'));
$nextWeek = date('Y-m-d', strtotime('+7 days'));
$nextMonth = date('Y-m-d', strtotime('+1 month'));

// Subtract days
$yesterday = date('Y-m-d', strtotime('-1 day'));
$lastWeek = date('Y-m-d', strtotime('-7 days'));

// Difference between dates
$date1 = strtotime('2026-03-01');
$date2 = strtotime('2026-03-15');
$diff = ($date2 - $date1) / (60 * 60 * 24); // Days
echo $diff; // 14
```

---

## 🔍 PHP Array Functions

### Array Basics
```php
// Create array
$arr = [1, 2, 3, 4, 5];
$assoc = ['name' => 'John', 'age' => 25];

// Count elements
echo count($arr); // 5

// Check if key exists
if (array_key_exists('name', $assoc)) {
    echo "Key exists";
}

// Check if value exists
if (in_array(3, $arr)) {
    echo "Value exists";
}
```

### Array Manipulation
```php
// Add element
array_push($arr, 6);
$arr[] = 6;

// Remove last element
$last = array_pop($arr);

// Remove first element
$first = array_shift($arr);

// Add to beginning
array_unshift($arr, 0);

// Merge arrays
$merged = array_merge($arr1, $arr2);

// Filter array
$filtered = array_filter($arr, function($item) {
    return $item > 3;
});

// Map array
$mapped = array_map(function($item) {
    return $item * 2;
}, $arr);
```

---

## 📝 PHP String Functions

### String Manipulation
```php
// Length
echo strlen("Hello"); // 5

// Uppercase/Lowercase
echo strtoupper("hello"); // HELLO
echo strtolower("HELLO"); // hello
echo ucfirst("hello"); // Hello
echo ucwords("hello world"); // Hello World

// Trim
echo trim("  hello  "); // "hello"
echo ltrim("  hello"); // "hello"
echo rtrim("hello  "); // "hello"

// Replace
echo str_replace("world", "PHP", "Hello world"); // Hello PHP

// Substring
echo substr("Hello World", 0, 5); // Hello
echo substr("Hello World", 6); // World

// Split string
$arr = explode(" ", "Hello World"); // ['Hello', 'World']

// Join array
$str = implode(", ", ['a', 'b', 'c']); // "a, b, c"
```

---

## 🎯 Quick Tips

### Check PHP Version
```bash
php -v
```

### Check PHP Info
```php
<?php phpinfo(); ?>
```

### Check Loaded Extensions
```php
<?php print_r(get_loaded_extensions()); ?>
```

### Check MySQL Connection
```php
<?php
$conn = mysqli_connect('localhost', 'root', '', 'todolist_db');
if ($conn) {
    echo "Connected successfully";
} else {
    echo "Connection failed: " . mysqli_connect_error();
}
?>
```

---

**Simpan file ini sebagai referensi cepat saat coding! 🚀**
