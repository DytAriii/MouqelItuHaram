<?php
/**
 * TASK CONTROLLER
 * 
 * Controller ini menangani semua operasi CRUD untuk task
 */

session_start();
require_once __DIR__ . '/../helpers/helper.php';
require_once __DIR__ . '/../services/task_service.php';

// Pastikan user sudah login
requireLogin();

$userId = $_SESSION['user_id'];
$action = $_GET['action'] ?? '';

switch ($action) {
    
    case 'create':
        // Proses create task
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = sanitize($_POST['title'] ?? '');
            $description = sanitize($_POST['description'] ?? '');
            $status = sanitize($_POST['status'] ?? 'pending');
            $priority = sanitize($_POST['priority'] ?? 'medium');
            $dueDate = sanitize($_POST['due_date'] ?? '');
            $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
            
            $result = createTask($userId, $title, $description, $status, $priority, $dueDate, $categoryId);
            
            if ($result['success']) {
                setFlash('success', $result['message']);
            } else {
                setFlash('error', $result['message']);
            }
        }
        redirect('dashboard');
        break;
    
    case 'update':
        // Proses update task
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $taskId = (int)($_POST['task_id'] ?? 0);
            $title = sanitize($_POST['title'] ?? '');
            $description = sanitize($_POST['description'] ?? '');
            $status = sanitize($_POST['status'] ?? 'pending');
            $priority = sanitize($_POST['priority'] ?? 'medium');
            $dueDate = sanitize($_POST['due_date'] ?? '');
            $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
            
            $result = updateTask($taskId, $userId, $title, $description, $status, $priority, $dueDate, $categoryId);
            
            if ($result['success']) {
                setFlash('success', $result['message']);
            } else {
                setFlash('error', $result['message']);
            }
        }
        redirect('dashboard');
        break;
    
    case 'delete':
        // Proses delete task
        $taskId = (int)($_GET['id'] ?? 0);
        
        if ($taskId > 0) {
            $result = deleteTask($taskId, $userId);
            
            if ($result['success']) {
                setFlash('success', $result['message']);
            } else {
                setFlash('error', $result['message']);
            }
        }
        redirect('dashboard');
        break;
    
    default:
        redirect('dashboard');
        break;
}
