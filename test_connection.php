<?php
/**
 * TEST DATABASE CONNECTION
 * 
 * File ini untuk testing koneksi database
 * Jalankan di browser: http://localhost/nama-folder/test_connection.php
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔍 Testing Database Connection</h2>";

// Konfigurasi database
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'todolist_db';

echo "<p><strong>Configuration:</strong></p>";
echo "<ul>";
echo "<li>Host: $host</li>";
echo "<li>User: $user</li>";
echo "<li>Password: " . (empty($pass) ? '(empty)' : '***') . "</li>";
echo "<li>Database: $dbname</li>";
echo "</ul>";

// Test koneksi
echo "<p><strong>Testing connection...</strong></p>";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    echo "<p style='color: red;'>❌ <strong>Connection FAILED!</strong></p>";
    echo "<p>Error: " . mysqli_connect_error() . "</p>";
    echo "<p>Error Code: " . mysqli_connect_errno() . "</p>";
    
    echo "<h3>💡 Troubleshooting:</h3>";
    echo "<ol>";
    echo "<li>Pastikan XAMPP/WAMP sudah running</li>";
    echo "<li>Cek MySQL service sudah start</li>";
    echo "<li>Cek username dan password di config</li>";
    echo "<li>Pastikan database '$dbname' sudah dibuat</li>";
    echo "</ol>";
    
    exit();
}

echo "<p style='color: green;'>✅ <strong>Connection SUCCESS!</strong></p>";

// Set charset
mysqli_set_charset($conn, "utf8mb4");
echo "<p>✅ Charset set to utf8mb4</p>";

// Test query - cek tabel
echo "<h3>📊 Checking Tables...</h3>";

$tables = ['users', 'categories', 'tasks'];
$allTablesExist = true;

foreach ($tables as $table) {
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($result) > 0) {
        echo "<p style='color: green;'>✅ Table '$table' exists</p>";
        
        // Count rows
        $countResult = mysqli_query($conn, "SELECT COUNT(*) as total FROM $table");
        $row = mysqli_fetch_assoc($countResult);
        echo "<p style='margin-left: 20px;'>→ Total rows: " . $row['total'] . "</p>";
    } else {
        echo "<p style='color: red;'>❌ Table '$table' NOT FOUND</p>";
        $allTablesExist = false;
    }
}

if (!$allTablesExist) {
    echo "<h3>⚠️ Warning:</h3>";
    echo "<p>Beberapa tabel tidak ditemukan. Silakan import file <strong>database_schema.sql</strong></p>";
}

// Test prepared statement
echo "<h3>🔐 Testing Prepared Statement...</h3>";

$stmt = mysqli_prepare($conn, "SELECT COUNT(*) as total FROM users");
if ($stmt) {
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    echo "<p style='color: green;'>✅ Prepared statement works!</p>";
    echo "<p>Total users: " . $row['total'] . "</p>";
    mysqli_stmt_close($stmt);
} else {
    echo "<p style='color: red;'>❌ Prepared statement failed</p>";
}

// Close connection
mysqli_close($conn);

echo "<hr>";
echo "<h3>✅ All Tests Completed!</h3>";
echo "<p>Jika semua test berhasil, aplikasi siap digunakan.</p>";
echo "<p><a href='public/index.php'>→ Buka Aplikasi</a></p>";

// PHP Info
echo "<hr>";
echo "<h3>ℹ️ PHP Information</h3>";
echo "<ul>";
echo "<li>PHP Version: " . phpversion() . "</li>";
echo "<li>MySQLi Extension: " . (extension_loaded('mysqli') ? '✅ Loaded' : '❌ Not Loaded') . "</li>";
echo "<li>Server: " . $_SERVER['SERVER_SOFTWARE'] . "</li>";
echo "</ul>";
?>
