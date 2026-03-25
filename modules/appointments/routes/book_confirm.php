<?php
if (!$isLoggedIn) {
    header('Location: ?module=appointments&page=login');
    exit;
}

$slotId = $_GET['slot_id'] ?? 0;

// Check slot availability (counts pending AND approved)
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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if ($token !== $csrfToken) die('CSRF validation failed');
    
    // Final check to prevent race condition
    $checkStmt = $pdo->prepare("
        SELECT COUNT(*) FROM lnt_appointment_bookings 
        WHERE slot_id = ? AND status IN ('pending', 'approved')
    ");
    $checkStmt->execute([$slotId]);
    $currentBookings = $checkStmt->fetchColumn();
    
    if ($currentBookings >= $slot['capacity']) {
        header('Location: ?module=appointments&page=book&error=Slot was just booked by someone else');
        exit;
    }
    
    $note = $_POST['note'] ?? '';
    $stmt = $pdo->prepare("INSERT INTO lnt_appointment_bookings (slot_id, user_id, status, note, created_at, updated_at) VALUES (?, ?, 'pending', ?, NOW(), NOW())");
    $stmt->execute([$slotId, $_SESSION['user_id'], $note]);
    
    header('Location: ?module=appointments&page=my_appointments&success=Booking requested');
    exit;
}

require $modulePath . '/views/bookings/book-form.php';
?>