<?php
requireAdmin($isLoggedIn, $isAdmin);

$date = $_GET['date'] ?? date('Y-m-d');
$prevDate = date('Y-m-d', strtotime($date . ' -1 day'));
$nextDate = date('Y-m-d', strtotime($date . ' +1 day'));

$slots = $pdo->prepare("
    SELECT s.*, 
        (SELECT COUNT(*) FROM lnt_appointment_bookings b WHERE b.slot_id = s.id AND b.status = 'approved') as approved_count,
        (SELECT COUNT(*) FROM lnt_appointment_bookings b WHERE b.slot_id = s.id AND b.status = 'pending') as pending_count,
        (SELECT GROUP_CONCAT(CONCAT(u.display_name, ' (', b.status, ')') SEPARATOR ', ') 
         FROM lnt_appointment_bookings b 
         JOIN users u ON b.user_id = u.id 
         WHERE b.slot_id = s.id) as booking_details
    FROM lnt_appointment_slots s
    WHERE s.slot_date = ?
    ORDER BY s.start_time
");
$slots->execute([$date]);
$slots = $slots->fetchAll();

require $modulePath . '/views/schedule.php';
?>