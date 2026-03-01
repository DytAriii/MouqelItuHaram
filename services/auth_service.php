<?php
/**
 * AUTH SERVICE
 * 
 * Service ini menangani semua logic bisnis terkait autentikasi:
 * - Register user baru
 * - Login user
 * - Validasi input
 * - Hashing password
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Register user baru
 * 
 * PREPARED STATEMENT EXPLAINED:
 * 1. mysqli_prepare() - Menyiapkan query dengan placeholder (?)
 * 2. mysqli_stmt_bind_param() - Mengikat nilai ke placeholder
 *    - "sss" = tipe data (s=string, i=integer, d=double, b=blob)
 *    - Urutan harus sesuai dengan urutan placeholder
 * 3. mysqli_stmt_execute() - Menjalankan query
 * 4. mysqli_stmt_close() - Menutup statement
 * 
 * @param string $username
 * @param string $email
 * @param string $password
 * @return array - ['success' => bool, 'message' => string]
 */
function registerUser($username, $email, $password) {
    global $conn;
    
    // Validasi input kosong
    if (empty($username) || empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'Semua field harus diisi'];
    }
    
    // Validasi panjang username
    if (strlen($username) < 3 || strlen($username) > 50) {
        return ['success' => false, 'message' => 'Username harus 3-50 karakter'];
    }
    
    // Validasi format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Format email tidak valid'];
    }
    
    // Validasi panjang password
    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'Password minimal 6 karakter'];
    }
    
    // Cek apakah username sudah ada
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Username sudah digunakan'];
    }
    mysqli_stmt_close($stmt);
    
    // Cek apakah email sudah ada
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Email sudah digunakan'];
    }
    mysqli_stmt_close($stmt);
    
    // Hash password menggunakan bcrypt
    // password_hash() otomatis generate salt dan sangat aman
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user baru
    $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashedPassword);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return ['success' => true, 'message' => 'Registrasi berhasil'];
    } else {
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Registrasi gagal: ' . mysqli_error($conn)];
    }
}

/**
 * Login user
 * 
 * @param string $username
 * @param string $password
 * @return array - ['success' => bool, 'message' => string, 'user_id' => int, 'username' => string]
 */
function loginUser($username, $password) {
    global $conn;
    
    // Validasi input kosong
    if (empty($username) || empty($password)) {
        return ['success' => false, 'message' => 'Username dan password harus diisi'];
    }
    
    // Ambil data user berdasarkan username
    $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    
    // mysqli_stmt_get_result() mengambil hasil query
    $result = mysqli_stmt_get_result($stmt);
    
    // mysqli_fetch_assoc() mengambil 1 baris sebagai associative array
    $user = mysqli_fetch_assoc($result);
    
    mysqli_stmt_close($stmt);
    
    // Cek apakah user ditemukan
    if (!$user) {
        return ['success' => false, 'message' => 'Username atau password salah'];
    }
    
    // Verifikasi password
    // password_verify() membandingkan password plain dengan hash
    if (password_verify($password, $user['password'])) {
        return [
            'success' => true,
            'message' => 'Login berhasil',
            'user_id' => $user['id'],
            'username' => $user['username']
        ];
    } else {
        return ['success' => false, 'message' => 'Username atau password salah'];
    }
}

/**
 * Get user by ID
 * 
 * @param int $userId
 * @return array|null - Data user atau NULL jika tidak ditemukan
 */
function getUserById($userId) {
    global $conn;
    
    $stmt = mysqli_prepare($conn, "SELECT id, username, email, created_at FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    
    mysqli_stmt_close($stmt);
    
    return $user;
}
