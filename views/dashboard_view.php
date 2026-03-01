<?php
/**
 * DASHBOARD VIEW
 * 
 * Halaman utama setelah login yang menampilkan:
 * - Statistik task
 * - Daftar task dengan filter
 * - Form untuk create/update task
 * - Manajemen kategori
 */

require_once __DIR__ . '/../services/task_service.php';
require_once __DIR__ . '/../services/category_service.php';

$userId = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Ambil filter dari URL
$filterStatus = $_GET['status'] ?? null;
$filterCategory = isset($_GET['category']) ? (int)$_GET['category'] : null;

// Ambil data
$tasks = getTasksByUser($userId, $filterStatus, $filterCategory);
$categories = getCategoriesByUser($userId);
$stats = getTaskStats($userId);

// Jika ada parameter edit, ambil data task
$editTask = null;
if (isset($_GET['edit'])) {
    $editTask = getTaskById((int)$_GET['edit'], $userId);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - To-Do List</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fa; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 1.5rem 2rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header h1 { font-size: 1.8rem; }
        .header .user-info { display: flex; align-items: center; gap: 1rem; }
        .btn { padding: 0.6rem 1.2rem; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 0.9rem; transition: all 0.3s; }
        .btn-primary { background: #667eea; color: white; }
        .btn-success { background: #2ecc71; color: white; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-secondary { background: #95a5a6; color: white; }
        .btn:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.85rem; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 0 2rem; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center; }
        .stat-card h3 { color: #666; font-size: 0.9rem; margin-bottom: 0.5rem; }
        .stat-card .number { font-size: 2.5rem; font-weight: bold; color: #667eea; }
        .content { display: grid; grid-template-columns: 1fr 350px; gap: 2rem; }
        .main-content { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .sidebar { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .alert { padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; color: #555; font-weight: 500; }
        input, select, textarea { width: 100%; padding: 0.7rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 0.95rem; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #667eea; }
        textarea { resize: vertical; min-height: 80px; }
        .task-list { margin-top: 1.5rem; }
        .task-item { background: #f8f9fa; padding: 1.2rem; border-radius: 8px; margin-bottom: 1rem; border-left: 4px solid #667eea; }
        .task-item.completed { opacity: 0.7; border-left-color: #2ecc71; }
        .task-item.in_progress { border-left-color: #f39c12; }
        .task-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem; }
        .task-title { font-size: 1.1rem; font-weight: 600; color: #333; }
        .task-meta { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-top: 0.5rem; }
        .badge { padding: 0.3rem 0.7rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500; }
        .badge-status { background: #3498db; color: white; }
        .badge-priority { background: #e74c3c; color: white; }
        .badge-category { color: white; }
        .task-actions { display: flex; gap: 0.5rem; }
        .filters { display: flex; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap; }
        .category-list { margin-top: 1rem; }
        .category-item { display: flex; justify-content: space-between; align-items: center; padding: 0.8rem; background: #f8f9fa; border-radius: 6px; margin-bottom: 0.5rem; }
        .category-color { width: 20px; height: 20px; border-radius: 50%; display: inline-block; margin-right: 0.5rem; }
        h2 { color: #333; margin-bottom: 1.5rem; font-size: 1.5rem; }
        h3 { color: #555; margin-bottom: 1rem; font-size: 1.2rem; }
        @media (max-width: 768px) {
            .content { grid-template-columns: 1fr; }
            .stats { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>📝 To-Do List Dashboard</h1>
        <div class="user-info">
            <span>Halo, <?= e($username) ?>!</span>
            <a href="?page=logout" class="btn btn-secondary btn-sm">Logout</a>
        </div>
    </div>

    <div class="container">
        <!-- Flash Message -->
        <?php 
        $flash = getFlash();
        if ($flash): 
        ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <!-- Statistik -->
        <div class="stats">
            <div class="stat-card">
                <h3>Total Task</h3>
                <div class="number"><?= $stats['total'] ?></div>
            </div>
            <div class="stat-card">
                <h3>Pending</h3>
                <div class="number" style="color: #3498db;"><?= $stats['pending'] ?></div>
            </div>
            <div class="stat-card">
                <h3>In Progress</h3>
                <div class="number" style="color: #f39c12;"><?= $stats['in_progress'] ?></div>
            </div>
            <div class="stat-card">
                <h3>Completed</h3>
                <div class="number" style="color: #2ecc71;"><?= $stats['completed'] ?></div>
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Main Content -->
            <div class="main-content">
                <h2>Daftar Task</h2>
                
                <!-- Filter -->
                <div class="filters">
                    <a href="?page=dashboard" class="btn btn-secondary btn-sm">Semua</a>
                    <a href="?page=dashboard&status=pending" class="btn btn-primary btn-sm">Pending</a>
                    <a href="?page=dashboard&status=in_progress" class="btn btn-warning btn-sm">In Progress</a>
                    <a href="?page=dashboard&status=completed" class="btn btn-success btn-sm">Completed</a>
                </div>

                <!-- Task List -->
                <div class="task-list">
                    <?php if (empty($tasks)): ?>
                        <p style="text-align: center; color: #999; padding: 2rem;">Belum ada task. Buat task pertama Anda!</p>
                    <?php else: ?>
                        <?php foreach ($tasks as $task): ?>
                            <div class="task-item <?= e($task['status']) ?>">
                                <div class="task-header">
                                    <div>
                                        <div class="task-title"><?= e($task['title']) ?></div>
                                        <?php if (!empty($task['description'])): ?>
                                            <p style="color: #666; margin-top: 0.5rem;"><?= e($task['description']) ?></p>
                                        <?php endif; ?>
                                        <div class="task-meta">
                                            <span class="badge badge-status"><?= e($task['status']) ?></span>
                                            <span class="badge badge-priority"><?= e($task['priority']) ?></span>
                                            <?php if ($task['category_name']): ?>
                                                <span class="badge badge-category" style="background: <?= e($task['category_color']) ?>">
                                                    <?= e($task['category_name']) ?>
                                                </span>
                                            <?php endif; ?>
                                            <?php if ($task['due_date']): ?>
                                                <span class="badge" style="background: #95a5a6; color: white;">
                                                    📅 <?= formatDate($task['due_date']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="task-actions">
                                        <a href="?page=dashboard&edit=<?= $task['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="?page=task&action=delete&id=<?= $task['id'] ?>" 
                                           onclick="return confirm('Yakin ingin menghapus task ini?')" 
                                           class="btn btn-danger btn-sm">Hapus</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Form Task -->
                <h3><?= $editTask ? 'Edit Task' : 'Buat Task Baru' ?></h3>
                <form action="?page=task&action=<?= $editTask ? 'update' : 'create' ?>" method="POST">
                    <?php if ($editTask): ?>
                        <input type="hidden" name="task_id" value="<?= $editTask['id'] ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="title">Judul Task *</label>
                        <input type="text" id="title" name="title" required 
                               value="<?= $editTask ? e($editTask['title']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description"><?= $editTask ? e($editTask['description']) : '' ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status *</label>
                        <select id="status" name="status" required>
                            <option value="pending" <?= $editTask && $editTask['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="in_progress" <?= $editTask && $editTask['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                            <option value="completed" <?= $editTask && $editTask['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="priority">Prioritas *</label>
                        <select id="priority" name="priority" required>
                            <option value="low" <?= $editTask && $editTask['priority'] === 'low' ? 'selected' : '' ?>>Low</option>
                            <option value="medium" <?= $editTask && $editTask['priority'] === 'medium' ? 'selected' : '' ?>>Medium</option>
                            <option value="high" <?= $editTask && $editTask['priority'] === 'high' ? 'selected' : '' ?>>High</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="category_id">Kategori</label>
                        <select id="category_id" name="category_id">
                            <option value="">-- Tanpa Kategori --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" 
                                        <?= $editTask && $editTask['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                    <?= e($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="due_date">Deadline</label>
                        <input type="date" id="due_date" name="due_date" 
                               value="<?= $editTask ? e($editTask['due_date']) : '' ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <?= $editTask ? 'Update Task' : 'Buat Task' ?>
                    </button>
                    
                    <?php if ($editTask): ?>
                        <a href="?page=dashboard" class="btn btn-secondary" style="width: 100%; margin-top: 0.5rem; text-align: center;">Batal</a>
                    <?php endif; ?>
                </form>

                <!-- Kategori -->
                <h3 style="margin-top: 2rem;">Kategori</h3>
                <form action="?page=category&action=create" method="POST" style="margin-bottom: 1rem;">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Nama kategori" required>
                    </div>
                    <div class="form-group">
                        <input type="color" name="color" value="#3498db">
                    </div>
                    <button type="submit" class="btn btn-success btn-sm" style="width: 100%;">Tambah Kategori</button>
                </form>

                <div class="category-list">
                    <?php foreach ($categories as $cat): ?>
                        <div class="category-item">
                            <div>
                                <span class="category-color" style="background: <?= e($cat['color']) ?>"></span>
                                <?= e($cat['name']) ?>
                            </div>
                            <a href="?page=category&action=delete&id=<?= $cat['id'] ?>" 
                               onclick="return confirm('Yakin ingin menghapus kategori ini?')" 
                               class="btn btn-danger btn-sm">×</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
