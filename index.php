<?php
session_start();

// Define base path
define('BASE_PATH', __DIR__);

// Database connection
try {
    $pdo = new PDO('mysql:host=localhost;port=3307;dbname=lnt_framework', 'root', '');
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

// Handle Logout (must happen before any output)
if ($page === 'logout') {
    session_destroy();
    header('Location: ?module=appointments&page=home');
    exit;
}

// Handle Login POST (must happen before any output)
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

// Handle Registration POST (must happen before any output)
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
        }
    }
    
    // Store in session to show after redirect
    if ($success) {
        header('Location: ?module=appointments&page=login&success=' . urlencode($success));
        exit;
    }
}

// Handle Create Slot POST
if ($page === 'admin_slots' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_slot'])) {
    if (!$isLoggedIn || !$isAdmin) {
        header('Location: ?module=appointments&page=login');
        exit;
    }
    
    $token = $_POST['csrf_token'] ?? '';
    if ($token !== $csrfToken) die('CSRF validation failed');
    
    $slot_date = $_POST['slot_date'] ?? '';
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';
    $capacity = (int)($_POST['capacity'] ?? 1);
    
    if ($slot_date && $start_time && $end_time) {
        $stmt = $pdo->prepare("INSERT INTO lnt_appointment_slots (slot_date, start_time, end_time, capacity, created_by_user_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
        $stmt->execute([$slot_date, $start_time, $end_time, $capacity, $_SESSION['user_id']]);
        header('Location: ?module=appointments&page=admin_slots&success=Slot created');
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
    if ($token !== $csrfToken) die('CSRF validation failed');
    
    $slotId = $_POST['slot_id'];
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM lnt_appointment_bookings WHERE slot_id = ?");
    $stmt->execute([$slotId]);
    
    if ($stmt->fetchColumn() > 0) {
        $pdo->prepare("UPDATE lnt_appointment_slots SET is_active = 0 WHERE id = ?")->execute([$slotId]);
        header('Location: ?module=appointments&page=admin_slots&warning=Slot deactivated (has bookings)');
    } else {
        $pdo->prepare("DELETE FROM lnt_appointment_slots WHERE id = ?")->execute([$slotId]);
        header('Location: ?module=appointments&page=admin_slots&success=Slot deleted');
    }
    exit;
}

// Handle Booking POST
if ($page === 'book_confirm' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$isLoggedIn) {
        header('Location: ?module=appointments&page=login');
        exit;
    }
    
    $token = $_POST['csrf_token'] ?? '';
    if ($token !== $csrfToken) die('CSRF validation failed');
    
    $slotId = $_GET['slot_id'] ?? 0;
    $note = $_POST['note'] ?? '';
    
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
    
    $bookingId = $_POST['booking_id'];
    $stmt = $pdo->prepare("UPDATE lnt_appointment_bookings SET status = 'cancelled', updated_at = NOW() WHERE id = ? AND user_id = ? AND status IN ('pending', 'approved')");
    $stmt->execute([$bookingId, $_SESSION['user_id']]);
    
    header('Location: ?module=appointments&page=my_appointments&success=Cancelled');
    exit;
}

// Handle Admin Booking Actions POST
if ($page === 'admin_bookings' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$isLoggedIn || !$isAdmin) {
        header('Location: ?module=appointments&page=login');
        exit;
    }
    
    $token = $_POST['csrf_token'] ?? '';
    if ($token !== $csrfToken) die('CSRF validation failed');
    
    $bookingId = $_POST['booking_id'];
    $action = $_POST['action'];
    
    if ($action === 'approve') {
        $pdo->prepare("UPDATE lnt_appointment_bookings SET status = 'approved', approved_by_user_id = ?, approved_at = NOW(), updated_at = NOW() WHERE id = ?")->execute([$_SESSION['user_id'], $bookingId]);
    } elseif ($action === 'reject') {
        $pdo->prepare("UPDATE lnt_appointment_bookings SET status = 'rejected', updated_at = NOW() WHERE id = ?")->execute([$bookingId]);
    } elseif ($action === 'complete') {
        $pdo->prepare("UPDATE lnt_appointment_bookings SET status = 'completed', completed_at = NOW(), updated_at = NOW() WHERE id = ?")->execute([$bookingId]);
    }
    
    header('Location: ?module=appointments&page=admin_bookings');
    exit;
}

// Include the main layout
require BASE_PATH . '/core/views/layout-admin.php';