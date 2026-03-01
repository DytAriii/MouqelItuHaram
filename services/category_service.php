<?php
/**
 * CATEGORY SERVICE
 * 
 * Service ini menangani semua logic bisnis terkait kategori:
 * - CRUD kategori (Create, Read, Update, Delete)
 * - Validasi input kategori
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Ambil semua kategori milik user tertentu
 * 
 * @param int $userId - ID user
 * @return array - Array berisi data kategori
 */
function getCategoriesByUser($userId) {
    global $conn;
    
    $stmt = mysqli_prepare($conn, "SELECT id, name, color, created_at FROM categories WHERE user_id = ? ORDER BY name ASC");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    
    $result = mysqli_stmt_get_result($stmt);
    
    // mysqli_fetch_all() mengambil semua baris sekaligus
    // MYSQLI_ASSOC membuat array associative
    $categories = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
    mysqli_stmt_close($stmt);
    
    return $categories;
}

/**
 * Ambil kategori berdasarkan ID
 * 
 * @param int $categoryId - ID kategori
 * @param int $userId - ID user (untuk validasi kepemilikan)
 * @return array|null - Data kategori atau NULL jika tidak ditemukan
 */
function getCategoryById($categoryId, $userId) {
    global $conn;
    
    // WHERE dengan 2 kondisi untuk memastikan kategori milik user tersebut
    $stmt = mysqli_prepare($conn, "SELECT id, name, color FROM categories WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $categoryId, $userId);
    mysqli_stmt_execute($stmt);
    
    $result = mysqli_stmt_get_result($stmt);
    $category = mysqli_fetch_assoc($result);
    
    mysqli_stmt_close($stmt);
    
    return $category;
}

/**
 * Buat kategori baru
 * 
 * @param int $userId - ID user
 * @param string $name - Nama kategori
 * @param string $color - Kode warna hex (contoh: #3498db)
 * @return array - ['success' => bool, 'message' => string, 'category_id' => int]
 */
function createCategory($userId, $name, $color = '#3498db') {
    global $conn;
    
    // Validasi input
    if (empty($name)) {
        return ['success' => false, 'message' => 'Nama kategori harus diisi'];
    }
    
    if (strlen($name) > 50) {
        return ['success' => false, 'message' => 'Nama kategori maksimal 50 karakter'];
    }
    
    // Validasi format warna hex
    if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
        $color = '#3498db'; // Default color jika format salah
    }
    
    // Cek apakah nama kategori sudah ada untuk user ini
    $stmt = mysqli_prepare($conn, "SELECT id FROM categories WHERE user_id = ? AND name = ?");
    mysqli_stmt_bind_param($stmt, "is", $userId, $name);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Kategori dengan nama ini sudah ada'];
    }
    mysqli_stmt_close($stmt);
    
    // Insert kategori baru
    $stmt = mysqli_prepare($conn, "INSERT INTO categories (user_id, name, color) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iss", $userId, $name, $color);
    
    if (mysqli_stmt_execute($stmt)) {
        // mysqli_insert_id() mengembalikan ID terakhir yang di-insert
        $categoryId = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);
        return ['success' => true, 'message' => 'Kategori berhasil dibuat', 'category_id' => $categoryId];
    } else {
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Gagal membuat kategori'];
    }
}

/**
 * Update kategori
 * 
 * @param int $categoryId - ID kategori
 * @param int $userId - ID user (untuk validasi kepemilikan)
 * @param string $name - Nama kategori baru
 * @param string $color - Kode warna hex baru
 * @return array - ['success' => bool, 'message' => string]
 */
function updateCategory($categoryId, $userId, $name, $color) {
    global $conn;
    
    // Validasi input
    if (empty($name)) {
        return ['success' => false, 'message' => 'Nama kategori harus diisi'];
    }
    
    if (strlen($name) > 50) {
        return ['success' => false, 'message' => 'Nama kategori maksimal 50 karakter'];
    }
    
    // Validasi format warna hex
    if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
        return ['success' => false, 'message' => 'Format warna tidak valid'];
    }
    
    // Cek apakah kategori ada dan milik user ini
    $stmt = mysqli_prepare($conn, "SELECT id FROM categories WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $categoryId, $userId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) == 0) {
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Kategori tidak ditemukan'];
    }
    mysqli_stmt_close($stmt);
    
    // Update kategori
    $stmt = mysqli_prepare($conn, "UPDATE categories SET name = ?, color = ? WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ssii", $name, $color, $categoryId, $userId);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return ['success' => true, 'message' => 'Kategori berhasil diupdate'];
    } else {
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Gagal mengupdate kategori'];
    }
}

/**
 * Hapus kategori
 * 
 * @param int $categoryId - ID kategori
 * @param int $userId - ID user (untuk validasi kepemilikan)
 * @return array - ['success' => bool, 'message' => string]
 */
function deleteCategory($categoryId, $userId) {
    global $conn;
    
    // Cek apakah kategori ada dan milik user ini
    $stmt = mysqli_prepare($conn, "SELECT id FROM categories WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $categoryId, $userId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) == 0) {
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Kategori tidak ditemukan'];
    }
    mysqli_stmt_close($stmt);
    
    // Hapus kategori
    // Task yang menggunakan kategori ini akan otomatis set category_id = NULL (ON DELETE SET NULL)
    $stmt = mysqli_prepare($conn, "DELETE FROM categories WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $categoryId, $userId);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return ['success' => true, 'message' => 'Kategori berhasil dihapus'];
    } else {
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Gagal menghapus kategori'];
    }
}
