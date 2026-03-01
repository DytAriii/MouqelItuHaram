<?php
/**
 * TASK SERVICE
 * 
 * Service ini menangani semua logic bisnis terkait task:
 * - CRUD task (Create, Read, Update, Delete)
 * - Filter task berdasarkan status, kategori, dll
 * - Validasi input task
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Ambil semua task milik user dengan JOIN ke tabel categories
 * 
 * JOIN EXPLAINED:
 * LEFT JOIN = Ambil semua data dari tabel kiri (tasks) meskipun tidak ada match di tabel kanan (categories)
 * Jika task tidak punya kategori, kolom category_name akan NULL
 * 
 * @param int $userId - ID user
 * @param string $status - Filter status (optional: 'pending', 'in_progress', 'completed', atau NULL untuk semua)
 * @param int $categoryId - Filter kategori (optional)
 * @return array - Array berisi data task
 */
function getTasksByUser($userId, $status = null, $categoryId = null) {
    global $conn;
    
    // Query dasar dengan LEFT JOIN
    $query = "SELECT t.id, t.title, t.description, t.status, t.priority, t.due_date, t.created_at, 
                     t.category_id, c.name as category_name, c.color as category_color
              FROM tasks t
              LEFT JOIN categories c ON t.category_id = c.id
              WHERE t.user_id = ?";
    
    // Array untuk menyimpan parameter
    $params = [$userId];
    $types = "i"; // i = integer
    
    // Tambahkan filter status jika ada
    if ($status !== null) {
        $query .= " AND t.status = ?";
        $params[] = $status;
        $types .= "s"; // s = string
    }
    
    // Tambahkan filter kategori jika ada
    if ($categoryId !== null) {
        $query .= " AND t.category_id = ?";
        $params[] = $categoryId;
        $types .= "i";
    }
    
    $query .= " ORDER BY t.created_at DESC";
    
    $stmt = mysqli_prepare($conn, $query);
    
    // Bind parameter secara dinamis
    // mysqli_stmt_bind_param() membutuhkan reference, jadi kita buat array reference
    $bindParams = [$stmt, $types];
    foreach ($params as $key => $value) {
        $bindParams[] = &$params[$key];
    }
    call_user_func_array('mysqli_stmt_bind_param', $bindParams);
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $tasks = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
    mysqli_stmt_close($stmt);
    
    return $tasks;
}

/**
 * Ambil task berdasarkan ID
 * 
 * @param int $taskId - ID task
 * @param int $userId - ID user (untuk validasi kepemilikan)
 * @return array|null - Data task atau NULL jika tidak ditemukan
 */
function getTaskById($taskId, $userId) {
    global $conn;
    
    $stmt = mysqli_prepare($conn, "SELECT t.*, c.name as category_name 
                                   FROM tasks t 
                                   LEFT JOIN categories c ON t.category_id = c.id 
                                   WHERE t.id = ? AND t.user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $taskId, $userId);
    mysqli_stmt_execute($stmt);
    
    $result = mysqli_stmt_get_result($stmt);
    $task = mysqli_fetch_assoc($result);
    
    mysqli_stmt_close($stmt);
    
    return $task;
}

/**
 * Buat task baru
 * 
 * @param int $userId - ID user
 * @param string $title - Judul task
 * @param string $description - Deskripsi task
 * @param string $status - Status: 'pending', 'in_progress', 'completed'
 * @param string $priority - Prioritas: 'low', 'medium', 'high'
 * @param string $dueDate - Tanggal deadline (format: Y-m-d)
 * @param int $categoryId - ID kategori (optional)
 * @return array - ['success' => bool, 'message' => string, 'task_id' => int]
 */
function createTask($userId, $title, $description, $status, $priority, $dueDate, $categoryId = null) {
    global $conn;
    
    // Validasi input
    if (empty($title)) {
        return ['success' => false, 'message' => 'Judul task harus diisi'];
    }
    
    if (strlen($title) > 200) {
        return ['success' => false, 'message' => 'Judul task maksimal 200 karakter'];
    }
    
    // Validasi status
    $validStatus = ['pending', 'in_progress', 'completed'];
    if (!in_array($status, $validStatus)) {
        $status = 'pending';
    }
    
    // Validasi priority
    $validPriority = ['low', 'medium', 'high'];
    if (!in_array($priority, $validPriority)) {
        $priority = 'medium';
    }
    
    // Validasi due_date (jika ada)
    if (!empty($dueDate)) {
        $dateObj = DateTime::createFromFormat('Y-m-d', $dueDate);
        if (!$dateObj || $dateObj->format('Y-m-d') !== $dueDate) {
            return ['success' => false, 'message' => 'Format tanggal tidak valid'];
        }
    } else {
        $dueDate = null;
    }
    
    // Jika categoryId kosong, set ke NULL
    if (empty($categoryId)) {
        $categoryId = null;
    }
    
    // Insert task baru
    $stmt = mysqli_prepare($conn, "INSERT INTO tasks (user_id, category_id, title, description, status, priority, due_date) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iisssss", $userId, $categoryId, $title, $description, $status, $priority, $dueDate);
    
    if (mysqli_stmt_execute($stmt)) {
        $taskId = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);
        return ['success' => true, 'message' => 'Task berhasil dibuat', 'task_id' => $taskId];
    } else {
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Gagal membuat task'];
    }
}

/**
 * Update task
 * 
 * @param int $taskId - ID task
 * @param int $userId - ID user (untuk validasi kepemilikan)
 * @param string $title - Judul task
 * @param string $description - Deskripsi task
 * @param string $status - Status task
 * @param string $priority - Prioritas task
 * @param string $dueDate - Tanggal deadline
 * @param int $categoryId - ID kategori
 * @return array - ['success' => bool, 'message' => string]
 */
function updateTask($taskId, $userId, $title, $description, $status, $priority, $dueDate, $categoryId = null) {
    global $conn;
    
    // Validasi input (sama seperti createTask)
    if (empty($title)) {
        return ['success' => false, 'message' => 'Judul task harus diisi'];
    }
    
    if (strlen($title) > 200) {
        return ['success' => false, 'message' => 'Judul task maksimal 200 karakter'];
    }
    
    $validStatus = ['pending', 'in_progress', 'completed'];
    if (!in_array($status, $validStatus)) {
        return ['success' => false, 'message' => 'Status tidak valid'];
    }
    
    $validPriority = ['low', 'medium', 'high'];
    if (!in_array($priority, $validPriority)) {
        return ['success' => false, 'message' => 'Prioritas tidak valid'];
    }
    
    if (!empty($dueDate)) {
        $dateObj = DateTime::createFromFormat('Y-m-d', $dueDate);
        if (!$dateObj || $dateObj->format('Y-m-d') !== $dueDate) {
            return ['success' => false, 'message' => 'Format tanggal tidak valid'];
        }
    } else {
        $dueDate = null;
    }
    
    if (empty($categoryId)) {
        $categoryId = null;
    }
    
    // Cek apakah task ada dan milik user ini
    $stmt = mysqli_prepare($conn, "SELECT id FROM tasks WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $taskId, $userId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) == 0) {
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Task tidak ditemukan'];
    }
    mysqli_stmt_close($stmt);
    
    // Update task
    $stmt = mysqli_prepare($conn, "UPDATE tasks SET title = ?, description = ?, status = ?, priority = ?, due_date = ?, category_id = ? 
                                   WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ssssssii", $title, $description, $status, $priority, $dueDate, $categoryId, $taskId, $userId);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return ['success' => true, 'message' => 'Task berhasil diupdate'];
    } else {
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Gagal mengupdate task'];
    }
}

/**
 * Hapus task
 * 
 * @param int $taskId - ID task
 * @param int $userId - ID user (untuk validasi kepemilikan)
 * @return array - ['success' => bool, 'message' => string]
 */
function deleteTask($taskId, $userId) {
    global $conn;
    
    // Cek apakah task ada dan milik user ini
    $stmt = mysqli_prepare($conn, "SELECT id FROM tasks WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $taskId, $userId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) == 0) {
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Task tidak ditemukan'];
    }
    mysqli_stmt_close($stmt);
    
    // Hapus task
    $stmt = mysqli_prepare($conn, "DELETE FROM tasks WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $taskId, $userId);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return ['success' => true, 'message' => 'Task berhasil dihapus'];
    } else {
        mysqli_stmt_close($stmt);
        return ['success' => false, 'message' => 'Gagal menghapus task'];
    }
}

/**
 * Hitung statistik task user
 * 
 * @param int $userId - ID user
 * @return array - ['total' => int, 'pending' => int, 'in_progress' => int, 'completed' => int]
 */
function getTaskStats($userId) {
    global $conn;
    
    $stats = [
        'total' => 0,
        'pending' => 0,
        'in_progress' => 0,
        'completed' => 0
    ];
    
    $stmt = mysqli_prepare($conn, "SELECT status, COUNT(*) as count FROM tasks WHERE user_id = ? GROUP BY status");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    
    $result = mysqli_stmt_get_result($stmt);
    
    while ($row = mysqli_fetch_assoc($result)) {
        $stats[$row['status']] = (int)$row['count'];
        $stats['total'] += (int)$row['count'];
    }
    
    mysqli_stmt_close($stmt);
    
    return $stats;
}
