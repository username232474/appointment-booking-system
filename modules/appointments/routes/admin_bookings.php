<?php

if (!$isLoggedIn || !$isAdmin) {
    header('Location: ?module=appointments&page=login');
    exit;
}


// HANDLE POST ACTIONS (Approve, Reject, Complete)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    $token = $_POST['csrf_token'] ?? '';
    if ($token !== $csrfToken) {
        die('CSRF validation failed');
    }
    
    $bookingId = (int)$_POST['booking_id'];
    $action = $_POST['action'] ?? '';
    
   
    // APPROVE BOOKING - Check capacity first
   
    if ($action === 'approve') {
        // Check if slot still has capacity
        $checkStmt = $pdo->prepare("
            SELECT 
                s.id as slot_id,
                s.capacity,
                s.slot_date,
                s.start_time,
                (SELECT COUNT(*) FROM lnt_appointment_bookings b2 
                 WHERE b2.slot_id = s.id 
                 AND b2.status = 'approved') as approved_count
            FROM lnt_appointment_bookings b
            JOIN lnt_appointment_slots s ON b.slot_id = s.id
            WHERE b.id = ?
        ");
        $checkStmt->execute([$bookingId]);
        $check = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        // Check if capacity is already full
        if ($check['approved_count'] >= $check['capacity']) {
            header('Location: ?module=appointments&page=admin_bookings&error=Slot is already at capacity (Max: ' . $check['capacity'] . ', Already approved: ' . $check['approved_count'] . ')');
            exit;
        }
        
        // Approve the booking
        $stmt = $pdo->prepare("
            UPDATE lnt_appointment_bookings 
            SET status = 'approved', 
                approved_by_user_id = ?, 
                approved_at = NOW(), 
                updated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$_SESSION['user_id'], $bookingId]);
        
        header('Location: ?module=appointments&page=admin_bookings&success=Booking approved successfully');
        exit;
    }
    
   
    // REJECT BOOKING
   
    if ($action === 'reject') {
        $stmt = $pdo->prepare("
            UPDATE lnt_appointment_bookings 
            SET status = 'rejected', 
                updated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$bookingId]);
        
        header('Location: ?module=appointments&page=admin_bookings&success=Booking rejected');
        exit;
    }
    
    // COMPLETE BOOKING

    if ($action === 'complete') {
        $stmt = $pdo->prepare("
            UPDATE lnt_appointment_bookings 
            SET status = 'completed', 
                completed_at = NOW(), 
                updated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$bookingId]);
        
        header('Location: ?module=appointments&page=admin_bookings&success=Booking marked as completed');
        exit;
    }
}


// GET ALL BOOKINGS FOR DISPLAY

$statusFilter = $_GET['status'] ?? '';
$dateFilter = $_GET['date'] ?? '';

$sql = "
    SELECT 
        b.*, 
        s.slot_date, 
        s.start_time, 
        s.end_time, 
        s.capacity,
        u.username, 
        u.display_name,
        (SELECT COUNT(*) FROM lnt_appointment_bookings b2 
         WHERE b2.slot_id = s.id 
         AND b2.status = 'approved') as approved_count
    FROM lnt_appointment_bookings b
    JOIN lnt_appointment_slots s ON b.slot_id = s.id
    JOIN users u ON b.user_id = u.id
    WHERE 1=1
";

$params = [];

if ($statusFilter) {
    $sql .= " AND b.status = ?";
    $params[] = $statusFilter;
}

if ($dateFilter) {
    $sql .= " AND s.slot_date = ?";
    $params[] = $dateFilter;
}

$sql .= " ORDER BY s.slot_date DESC, s.start_time DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Include the view
require $modulePath . '/views/bookings/admin-list.php';
?>