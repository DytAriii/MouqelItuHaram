<?php
/**
 * REGISTER CONTROLLER
 * 
 * Controller ini menangani proses registrasi user baru
 * Tugas controller:
 * 1. Ambil input dari form
 * 2. Panggil service untuk proses registrasi
 * 3. Redirect dengan pesan flash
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
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? ''; // Password tidak perlu sanitasi karena akan di-hash
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validasi password confirmation
    if ($password !== $confirmPassword) {
        setFlash('error', 'Password dan konfirmasi password tidak sama');
        redirect('register');
    }
    
    // Panggil service untuk register
    $result = registerUser($username, $email, $password);
    
    if ($result['success']) {
        setFlash('success', $result['message'] . '. Silakan login.');
        redirect('login');
    } else {
        setFlash('error', $result['message']);
        redirect('register');
    }
    
} else {
    // Jika bukan POST, redirect ke halaman register
    redirect('register');
}
