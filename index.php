<?php
/**
 * Appointment Booking System - Main Entry Point
 * Simplified - Only handles session, database connection, and routing
 */
session_start();

// Define base path
define('BASE_PATH', __DIR__);


// HELPER FUNCTIONS


function validateCsrf($token) {
    if ($token !== $_SESSION['csrf_token']) {
        die('CSRF validation failed');
    }
    return true;
}

function requireLogin($isLoggedIn) {
    if (!$isLoggedIn) {
        header('Location: ?module=appointments&page=login');
        exit;
    }
}

function requireAdmin($isLoggedIn, $isAdmin) {
    if (!$isLoggedIn || !$isAdmin) {
        header('Location: ?module=appointments&page=login');
        exit;
    }
}

// ============================================
// DATABASE CONNECTION
// ============================================
try {
    $pdo = new PDO('mysql:host=localhost;port=3306;dbname=lnt_framework', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $dbConnected = true;
} catch (PDOException $e) {
    $dbConnected = false;
    $dbError = $e->getMessage();
}

// ============================================
// SESSION VARIABLES
// ============================================
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

// ============================================
// ROUTING
// ============================================
$module = $_GET['module'] ?? 'appointments';
$page = $_GET['page'] ?? 'home';
$modulePath = BASE_PATH . '/modules/' . $module;

if (!is_dir($modulePath)) {
    die('Module not found: ' . $module);
}

// Load the main layout (which will include the specific route file)
require BASE_PATH . '/core/views/layout-admin.php';
?>