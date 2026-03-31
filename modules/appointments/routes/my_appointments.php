<?php
requireLogin($isLoggedIn);

// Handle cancel request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking'])) {
    validateCsrf($_POST['csrf_token'] ?? '');
    
    $bookingId = (int)$_POST['booking_id'];
    
    // Security: Check user_id to ensure users can only cancel their own bookings
    $stmt = $pdo->prepare("UPDATE lnt_appointment_bookings SET status = 'cancelled', updated_at = NOW() WHERE id = ? AND user_id = ? AND status IN ('pending', 'approved')");
    $stmt->execute([$bookingId, $_SESSION['user_id']]);
    
    header('Location: ?module=appointments&page=my_appointments&success=Cancelled');
    exit;
}

// Get user's bookings
$stmt = $pdo->prepare("
    SELECT b.*, s.slot_date, s.start_time, s.end_time
    FROM lnt_appointment_bookings b
    JOIN lnt_appointment_slots s ON b.slot_id = s.id
    WHERE b.user_id = ?
    ORDER BY s.slot_date DESC, s.start_time DESC
");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

require $modulePath . '/views/bookings/my-list.php';
?>