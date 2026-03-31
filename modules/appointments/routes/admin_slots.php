<?php
requireAdmin($isLoggedIn, $isAdmin);

// ============================================
// HANDLE DELETE SLOT
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_slot'])) {
    validateCsrf($_POST['csrf_token'] ?? '');
    
    $slotId = (int)$_POST['slot_id'];
    
    // Delete related bookings first to avoid foreign key constraint error
    $stmt = $pdo->prepare("DELETE FROM lnt_appointment_bookings WHERE slot_id = ?");
    $stmt->execute([$slotId]);
    
    $stmt = $pdo->prepare("DELETE FROM lnt_appointment_slots WHERE id = ?");
    $stmt->execute([$slotId]);
    
    header('Location: ?module=appointments&page=admin_slots&deleted=1');
    exit;
}

// ============================================
// HANDLE CREATE SLOT
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_slot'])) {
    validateCsrf($_POST['csrf_token'] ?? '');
    
    $slot_date = $_POST['slot_date'] ?? '';
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';
    $capacity = (int)($_POST['capacity'] ?? 1);
    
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
            INSERT INTO lnt_appointment_slots 
            (slot_date, start_time, end_time, capacity, created_by_user_id, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, NOW(), NOW())
        ");
        $stmt->execute([$slot_date, $start_time, $end_time, $capacity, $_SESSION['user_id']]);
        
        header('Location: ?module=appointments&page=admin_slots&created=1');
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

// ============================================
// HANDLE UPDATE SLOT
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_slot'])) {
    validateCsrf($_POST['csrf_token'] ?? '');
    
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

// ============================================
// HANDLE EDIT SLOT (GET request - shows edit form)
// ============================================
if (isset($_GET['edit'])) {
    $slotId = (int)$_GET['edit'];
    
    $stmt = $pdo->prepare("SELECT * FROM lnt_appointment_slots WHERE id = ?");
    $stmt->execute([$slotId]);
    $editSlot = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$editSlot) {
        header('Location: ?module=appointments&page=admin_slots&error=Slot not found');
        exit;
    }
    
    require $modulePath . '/views/slots/edit-form.php';
    exit;
}

// ============================================
// GET ALL SLOTS FOR DISPLAY
// ============================================
$slots = $pdo->query("SELECT * FROM lnt_appointment_slots ORDER BY slot_date DESC, start_time")->fetchAll();

require $modulePath . '/views/slots/admin-list.php';
?>