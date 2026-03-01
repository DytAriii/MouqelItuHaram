<?php
/**
 * LOGOUT CONTROLLER
 * 
 * Controller ini menangani proses logout user
 * Tugas controller:
 * 1. Hapus semua session
 * 2. Redirect ke halaman login
 */

session_start();

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke login
header("Location: /public/index.php?page=login");
exit();
