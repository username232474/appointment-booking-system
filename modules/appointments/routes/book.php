<?php
if (!$isLoggedIn) {
    header('Location: ?module=appointments&page=login');
    exit;
}

// Get available slots (counts pending AND approved)
$stmt = $pdo->prepare("
    SELECT s.*, 
        (SELECT COUNT(*) FROM lnt_appointment_bookings b 
         WHERE b.slot_id = s.id 
         AND b.status IN ('pending', 'approved')) as booked_count
    FROM lnt_appointment_slots s
    WHERE s.slot_date >= CURDATE() AND s.is_active = 1
    HAVING booked_count < s.capacity
    ORDER BY s.slot_date, s.start_time
");
$stmt->execute();
$slots = $stmt->fetchAll(PDO::FETCH_ASSOC);

require $modulePath . '/views/bookings/available-slots.php';
?>