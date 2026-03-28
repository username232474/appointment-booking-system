<?php
/**
 * Appointment Booking System - Main Entry Point
 */
session_start();

// Define base path
define('BASE_PATH', __DIR__);

// Database connection
try {
    $pdo = new PDO('mysql:host=localhost;port=3306;dbname=lnt_framework', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $dbConnected = true;
} catch (PDOException $e) {
    $dbConnected = false;
    $dbError = $e->getMessage();
}

// User session data
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

// Get the module and page from URL
$module = $_GET['module'] ?? 'appointments';
$page = $_GET['page'] ?? 'home';

// Define module path
$modulePath = BASE_PATH . '/modules/' . $module;

// Check if module exists
if (!is_dir($modulePath)) {
    die('Module not found: ' . $module);
}

// ============================================
// HANDLE POST REQUESTS (All form submissions)
// ============================================

// Handle Logout
if ($page === 'logout') {
    session_destroy();
    header('Location: ?module=appointments&page=home');
    exit;
}

// Handle Login POST
if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['is_admin'] = ($user['username'] === 'admin') ? true : false;
        header('Location: ?module=appointments&page=home');
        exit;
    } else {
        $loginError = 'Invalid username or password';
    }
}

// Handle Registration POST
if ($page === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if ($token !== $csrfToken) die('CSRF validation failed');
    
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $display_name = trim($_POST['display_name'] ?? '');
    
    $error = '';
    $success = '';
    
    if (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters';
    } elseif (strlen($password) < 4) {
        $error = 'Password must be at least 4 characters';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Username already exists';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, email, display_name, is_active, created_at) VALUES (?, ?, ?, ?, 1, NOW())");
            $stmt->execute([$username, $password_hash, $email, $display_name]);
            $success = 'Registration successful! You can now login.';
            header('Location: ?module=appointments&page=login&success=' . urlencode($success));
            exit;
        }
    }
}

// Handle Create Slot POST (with duplicate error handling)
if ($page === 'admin_slots' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_slot'])) {
    if (!$isLoggedIn || !$isAdmin) {
        header('Location: ?module=appointments&page=login');
        exit;
    }
    
    $token = $_POST['csrf_token'] ?? '';
    if ($token !== $csrfToken) {
        die('CSRF validation failed');
    }
    
    $slot_date = $_POST['slot_date'] ?? '';
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';
    $capacity = (int)($_POST['capacity'] ?? 1);
    
    // Validate inputs
    if (empty($slot_date)) {
        header('Location: ?module=appointments&page=admin_slots&error=Date is required');
        exit;
    }
    if (empty($start_time)) {
        header('Location: ?module=appointments&page=admin_slots&error=Start time is required');
        exit;
    }
    if (empty($end_time)) {
        header('Location: ?module=appointments&page=admin_slots&error=End time is required');
        exit;
    }
    if ($start_time >= $end_time) {
        header('Location: ?module=appointments&page=admin_slots&error=End time must be after start time');
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO lnt_appointment_slots 
            (slot_date, start_time, end_time, capacity, created_by_user_id, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, NOW(), NOW())
        ");
        $stmt->execute([$slot_date, $start_time, $end_time, $capacity, $_SESSION['user_id']]);
        
        header('Location: ?module=appointments&page=admin_slots&created=1');
        exit;
        
    } catch (PDOException $e) {
        // Check for duplicate entry error (error code 1062)
        if ($e->errorInfo[1] == 1062) {
            header('Location: ?module=appointments&page=admin_slots&error=A slot with this exact date and time already exists');
        } else {
            header('Location: ?module=appointments&page=admin_slots&error=Database error: ' . urlencode($e->getMessage()));
        }
        exit;
    }
}

// Handle Delete Slot POST
if ($page === 'admin_slots' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_slot'])) {
    if (!$isLoggedIn || !$isAdmin) {
        header('Location: ?module=appointments&page=login');
        exit;
    }
    
    $token = $_POST['csrf_token'] ?? '';
    if ($token !== $csrfToken) {
        die('CSRF validation failed');
    }
    
    $slotId = (int)$_POST['slot_id'];
    
    $stmt = $pdo->prepare("DELETE FROM lnt_appointment_bookings WHERE slot_id = ?");
    $stmt->execute([$slotId]);
    
    $stmt = $pdo->prepare("DELETE FROM lnt_appointment_slots WHERE id = ?");
    $stmt->execute([$slotId]);
    
    header('Location: ?module=appointments&page=admin_slots&deleted=1');
    exit;
}

// Handle Update Slot POST
if ($page === 'admin_slots' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_slot'])) {
    if (!$isLoggedIn || !$isAdmin) {
        header('Location: ?module=appointments&page=login');
        exit;
    }
    
    $token = $_POST['csrf_token'] ?? '';
    if ($token !== $csrfToken) {
        die('CSRF validation failed');
    }
    
    $slotId = (int)$_POST['slot_id'];
    $slot_date = $_POST['slot_date'] ?? '';
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';
    $capacity = (int)($_POST['capacity'] ?? 1);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($slot_date) || empty($start_time) || empty($end_time)) {
        header('Location: ?module=appointments&page=admin_slots&error=All fields are required');
        exit;
    }
    if ($start_time >= $end_time) {
        header('Location: ?module=appointments&page=admin_slots&error=End time must be after start time');
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("
            UPDATE lnt_appointment_slots 
            SET slot_date = ?, start_time = ?, end_time = ?, capacity = ?, is_active = ?, updated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$slot_date, $start_time, $end_time, $capacity, $is_active, $slotId]);
        
        header('Location: ?module=appointments&page=admin_slots&updated=1');
        exit;
        
    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1062) {
            header('Location: ?module=appointments&page=admin_slots&error=A slot with this exact date and time already exists');
        } else {
            header('Location: ?module=appointments&page=admin_slots&error=Database error');
        }
        exit;
    }
}

// Handle Booking POST
if ($page === 'book_confirm' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$isLoggedIn) {
        header('Location: ?module=appointments&page=login');
        exit;
    }
    
    $token = $_POST['csrf_token'] ?? '';
    if ($token !== $csrfToken) die('CSRF validation failed');
    
    $slotId = (int)($_GET['slot_id'] ?? 0);
    $note = $_POST['note'] ?? '';
    
    // Check if slot still has capacity
    $stmt = $pdo->prepare("
        SELECT s.*, 
            (SELECT COUNT(*) FROM lnt_appointment_bookings b 
             WHERE b.slot_id = s.id 
             AND b.status IN ('pending', 'approved')) as booked_count
        FROM lnt_appointment_slots s
        WHERE s.id = ? AND s.is_active = 1
    ");
    $stmt->execute([$slotId]);
    $slot = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$slot || $slot['booked_count'] >= $slot['capacity']) {
        header('Location: ?module=appointments&page=book&error=Slot is no longer available');
        exit;
    }
    
    $stmt = $pdo->prepare("INSERT INTO lnt_appointment_bookings (slot_id, user_id, status, note, created_at, updated_at) VALUES (?, ?, 'pending', ?, NOW(), NOW())");
    $stmt->execute([$slotId, $_SESSION['user_id'], $note]);
    
    header('Location: ?module=appointments&page=my_appointments&success=Booking requested');
    exit;
}

// Handle Cancel Booking POST
if ($page === 'my_appointments' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking'])) {
    if (!$isLoggedIn) {
        header('Location: ?module=appointments&page=login');
        exit;
    }
    
    $token = $_POST['csrf_token'] ?? '';
    if ($token !== $csrfToken) die('CSRF validation failed');
    
    $bookingId = (int)$_POST['booking_id'];
    $stmt = $pdo->prepare("UPDATE lnt_appointment_bookings SET status = 'cancelled', updated_at = NOW() WHERE id = ? AND user_id = ? AND status IN ('pending', 'approved')");
    $stmt->execute([$bookingId, $_SESSION['user_id']]);
    
    header('Location: ?module=appointments&page=my_appointments&success=Cancelled');
    exit;
}

// Handle Admin Booking Actions POST (Approve, Reject, Complete)
if ($page === 'admin_bookings' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$isLoggedIn || !$isAdmin) {
        header('Location: ?module=appointments&page=login');
        exit;
    }
    
    $token = $_POST['csrf_token'] ?? '';
    if ($token !== $csrfToken) die('CSRF validation failed');
    
    $bookingId = (int)$_POST['booking_id'];
    $action = $_POST['action'] ?? '';
    
    if ($action === 'approve') {
        // Check capacity before approving
        $checkStmt = $pdo->prepare("
            SELECT s.capacity,
                (SELECT COUNT(*) FROM lnt_appointment_bookings b2 
                 WHERE b2.slot_id = s.id AND b2.status = 'approved') as approved_count
            FROM lnt_appointment_bookings b
            JOIN lnt_appointment_slots s ON b.slot_id = s.id
            WHERE b.id = ?
        ");
        $checkStmt->execute([$bookingId]);
        $check = $checkStmt->fetch();
        
        if ($check['approved_count'] >= $check['capacity']) {
            header('Location: ?module=appointments&page=admin_bookings&error=Slot is already at capacity');
            exit;
        }
        
        $pdo->prepare("UPDATE lnt_appointment_bookings SET status = 'approved', approved_by_user_id = ?, approved_at = NOW(), updated_at = NOW() WHERE id = ?")->execute([$_SESSION['user_id'], $bookingId]);
    } elseif ($action === 'reject') {
        $pdo->prepare("UPDATE lnt_appointment_bookings SET status = 'rejected', updated_at = NOW() WHERE id = ?")->execute([$bookingId]);
    } elseif ($action === 'complete') {
        $pdo->prepare("UPDATE lnt_appointment_bookings SET status = 'completed', completed_at = NOW(), updated_at = NOW() WHERE id = ?")->execute([$bookingId]);
    }
    
    header('Location: ?module=appointments&page=admin_bookings');
    exit;
}

// ============================================
// HANDLE EDIT SLOT (GET request - shows edit form)
// ============================================
if ($page === 'admin_slots' && isset($_GET['edit'])) {
    if (!$isLoggedIn || !$isAdmin) {
        header('Location: ?module=appointments&page=login');
        exit;
    }
    
    $slotId = (int)$_GET['edit'];
    
    $stmt = $pdo->prepare("SELECT * FROM lnt_appointment_slots WHERE id = ?");
    $stmt->execute([$slotId]);
    $editSlot = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$editSlot) {
        header('Location: ?module=appointments&page=admin_slots&error=Slot not found');
        exit;
    }
    
    // Show edit form without layout
    require $modulePath . '/views/slots/edit-form.php';
    exit;
}

// ============================================
// LOAD THE MAIN LAYOUT
// ============================================
require BASE_PATH . '/core/views/layout-admin.php';
?>