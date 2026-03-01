<?php
/**
 * HELPER FUNCTIONS
 * 
 * File ini berisi fungsi-fungsi umum yang dapat digunakan di seluruh aplikasi
 * Fungsi helper bersifat reusable dan tidak terikat pada logic bisnis tertentu
 */

/**
 * Redirect ke halaman lain
 * 
 * @param string $page - Nama halaman tujuan (contoh: 'login', 'dashboard')
 * @return void
 */
function redirect($page) {
    header("Location: /public/index.php?page=" . $page);
    exit();
}

/**
 * Sanitasi input untuk mencegah XSS
 * 
 * htmlspecialchars() mengubah karakter khusus menjadi HTML entities
 * Contoh: <script> menjadi &lt;script&gt;
 * 
 * @param string $data - Data yang akan disanitasi
 * @return string - Data yang sudah aman
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Cek apakah user sudah login
 * 
 * @return bool - TRUE jika sudah login, FALSE jika belum
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Cek login dan redirect jika belum login
 * 
 * @return void
 */
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login');
    }
}

/**
 * Cek jika sudah login, redirect ke dashboard
 * Digunakan di halaman login/register
 * 
 * @return void
 */
function requireGuest() {
    if (isLoggedIn()) {
        redirect('dashboard');
    }
}

/**
 * Set flash message untuk ditampilkan di halaman berikutnya
 * 
 * @param string $type - Tipe pesan: 'success', 'error', 'warning', 'info'
 * @param string $message - Isi pesan
 * @return void
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Ambil dan hapus flash message
 * 
 * @return array|null - Array berisi type dan message, atau NULL jika tidak ada
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Format tanggal ke format Indonesia
 * 
 * @param string $date - Tanggal dalam format Y-m-d
 * @return string - Tanggal dalam format d/m/Y
 */
function formatDate($date) {
    if (empty($date)) return '-';
    return date('d/m/Y', strtotime($date));
}

/**
 * Escape output untuk mencegah XSS saat menampilkan data
 * Alias dari sanitize() untuk kejelasan saat digunakan di view
 * 
 * @param string $data - Data yang akan di-escape
 * @return string - Data yang sudah aman
 */
function e($data) {
    return sanitize($data);
}
