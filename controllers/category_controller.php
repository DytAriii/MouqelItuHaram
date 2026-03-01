<?php
/**
 * CATEGORY CONTROLLER
 * 
 * Controller ini menangani semua operasi CRUD untuk kategori
 */

session_start();
require_once __DIR__ . '/../helpers/helper.php';
require_once __DIR__ . '/../services/category_service.php';

// Pastikan user sudah login
requireLogin();

$userId = $_SESSION['user_id'];
$action = $_GET['action'] ?? '';

switch ($action) {
    
    case 'create':
        // Proses create kategori
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = sanitize($_POST['name'] ?? '');
            $color = sanitize($_POST['color'] ?? '#3498db');
            
            $result = createCategory($userId, $name, $color);
            
            if ($result['success']) {
                setFlash('success', $result['message']);
            } else {
                setFlash('error', $result['message']);
            }
        }
        redirect('dashboard');
        break;
    
    case 'update':
        // Proses update kategori
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $name = sanitize($_POST['name'] ?? '');
            $color = sanitize($_POST['color'] ?? '#3498db');
            
            $result = updateCategory($categoryId, $userId, $name, $color);
            
            if ($result['success']) {
                setFlash('success', $result['message']);
            } else {
                setFlash('error', $result['message']);
            }
        }
        redirect('dashboard');
        break;
    
    case 'delete':
        // Proses delete kategori
        $categoryId = (int)($_GET['id'] ?? 0);
        
        if ($categoryId > 0) {
            $result = deleteCategory($categoryId, $userId);
            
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
