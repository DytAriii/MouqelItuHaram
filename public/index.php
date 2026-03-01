<?php
/**
 * PUBLIC INDEX - ROUTER UTAMA
 * 
 * File ini adalah entry point aplikasi yang menggunakan routing dinamis dengan switch case
 * Semua request akan masuk ke sini dan diarahkan ke halaman yang sesuai
 * 
 * CARA KERJA ROUTING:
 * 1. Ambil parameter 'page' dari URL (contoh: index.php?page=login)
 * 2. Gunakan switch case untuk menentukan halaman mana yang akan ditampilkan
 * 3. Include file view atau controller yang sesuai
 */

session_start();
require_once __DIR__ . '/../helpers/helper.php';

// Ambil parameter page dari URL, default ke 'home'
$page = $_GET['page'] ?? 'home';

// ROUTING DENGAN SWITCH CASE
switch ($page) {
    
    // ==================== HALAMAN PUBLIK ====================
    
    case 'home':
        // Halaman landing page
        if (isLoggedIn()) {
            redirect('dashboard');
        }
        include __DIR__ . '/../views/home_view.php';
        break;
    
    case 'login':
        // Halaman login
        requireGuest(); // Redirect jika sudah login
        include __DIR__ . '/../views/auth/login_view.php';
        break;
    
    case 'register':
        // Halaman register
        requireGuest(); // Redirect jika sudah login
        include __DIR__ . '/../views/auth/register_view.php';
        break;
    
    // ==================== PROSES AUTH ====================
    
    case 'process_login':
        // Proses login (POST)
        include __DIR__ . '/../controllers/login.php';
        break;
    
    case 'process_register':
        // Proses register (POST)
        include __DIR__ . '/../controllers/register.php';
        break;
    
    case 'logout':
        // Proses logout
        include __DIR__ . '/../controllers/logout.php';
        break;
    
    // ==================== HALAMAN PROTECTED ====================
    
    case 'dashboard':
        // Halaman dashboard (harus login)
        requireLogin();
        include __DIR__ . '/../views/dashboard_view.php';
        break;
    
    // ==================== PROSES TASK ====================
    
    case 'task':
        // Proses CRUD task
        requireLogin();
        include __DIR__ . '/../controllers/task_controller.php';
        break;
    
    // ==================== PROSES CATEGORY ====================
    
    case 'category':
        // Proses CRUD category
        requireLogin();
        include __DIR__ . '/../controllers/category_controller.php';
        break;
    
    // ==================== 404 NOT FOUND ====================
    
    default:
        // Halaman tidak ditemukan
        http_response_code(404);
        echo "<h1>404 - Halaman Tidak Ditemukan</h1>";
        echo "<p>Halaman yang Anda cari tidak ada.</p>";
        echo "<a href='/public/index.php?page=home'>Kembali ke Home</a>";
        break;
}
