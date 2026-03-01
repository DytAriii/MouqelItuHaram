<?php
/**
 * LOGIN CONTROLLER
 * 
 * Controller ini menangani proses login user
 * Tugas controller:
 * 1. Ambil input dari form
 * 2. Panggil service untuk proses login
 * 3. Set session jika berhasil
 * 4. Redirect dengan pesan flash
 */

session_start();
require_once __DIR__ . '/../helpers/helper.php';
require_once __DIR__ . '/../services/auth_service.php';

// Cek jika sudah login, redirect ke dashboard
requireGuest();

// Cek apakah form di-submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Ambil input dari form dan sanitasi
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Panggil service untuk login
    $result = loginUser($username, $password);
    
    if ($result['success']) {
        // Set session
        $_SESSION['user_id'] = $result['user_id'];
        $_SESSION['username'] = $result['username'];
        
        setFlash('success', 'Selamat datang, ' . $result['username'] . '!');
        redirect('dashboard');
    } else {
        setFlash('error', $result['message']);
        redirect('login');
    }
    
} else {
    // Jika bukan POST, redirect ke halaman login
    redirect('login');
}
