<?php
/**
 * KONFIGURASI DATABASE
 * 
 * File ini berisi koneksi ke database menggunakan MySQLi (procedural)
 * mysqli_connect() mengembalikan connection object atau FALSE jika gagal
 */

// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'todolist_db');

// Membuat koneksi ke database
// Parameter: host, username, password, database_name
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek apakah koneksi berhasil
if (!$conn) {
    // mysqli_connect_error() mengembalikan pesan error terakhir
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset ke utf8mb4 untuk mendukung karakter unicode
mysqli_set_charset($conn, "utf8mb4");