<?php
if (!$isLoggedIn || !$isAdmin) {
    header('Location: ?module=appointments&page=login');
    exit;
}

// SIMPLE DEBUG - Show message if POST received

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Instead of log file, we'll show a message on screen
    $debugMessage = "POST received! ";
    if (isset($_POST['delete_slot'])) {
        $debugMessage .= "Delete button was clicked for slot ID: " . $_POST['slot_id'];
    } elseif (isset($_POST['create_slot'])) {
        $debugMessage .= "Create button was clicked";
    } else {
        $debugMessage .= "Unknown POST action";
    }
}

// HANDLE DELETE SLOT

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_slot'])) {
    $slotId = (int)$_POST['slot_id'];
    $debugMessage .= " - Deleting slot ID: $slotId";
    
    // Delete all bookings for this slot
    $stmt = $pdo->prepare("DELETE FROM lnt_appointment_bookings WHERE slot_id = ?");
    $stmt->execute([$slotId]);
    
    // Delete the slot
    $stmt = $pdo->prepare("DELETE FROM lnt_appointment_slots WHERE id = ?");
    $stmt->execute([$slotId]);
    
    header('Location: ?module=appointments&page=admin_slots&deleted=1&msg=' . urlencode($debugMessage));
    exit;
}

// HANDLE CREATE SLOT

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_slot'])) {
    $token = $_POST['csrf_token'] ?? '';
    if ($token !== $csrfToken) {
        die('CSRF validation failed');
    }
    
    $slot_date = $_POST['slot_date'] ?? '';
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';
    $capacity = (int)($_POST['capacity'] ?? 1);
    
    if ($slot_date && $start_time && $end_time) {
        $stmt = $pdo->prepare("INSERT INTO lnt_appointment_slots (slot_date, start_time, end_time, capacity, created_by_user_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
        $stmt->execute([$slot_date, $start_time, $end_time, $capacity, $_SESSION['user_id']]);
        header('Location: ?module=appointments&page=admin_slots&created=1');
        exit;
    }
}

// GET ALL SLOTS

$slots = $pdo->query("SELECT * FROM lnt_appointment_slots ORDER BY slot_date DESC, start_time")->fetchAll();

// Include the view
require $modulePath . '/views/slots/admin-list.php';
?>