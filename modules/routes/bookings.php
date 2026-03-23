<?php
/**
 * Booking Routes - User Flow
 */

// Show available slots to book
$router->get('/' . $moduleSlug . '/book', function () use ($auth, $pdo, $base, $modulePath, $moduleSlug) {
    if (!$auth->isLoggedIn()) {
        header('Location: /login');
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT s.*, 
               (SELECT COUNT(*) FROM lnt_appointment_bookings b 
                WHERE b.slot_id = s.id AND b.status = 'approved') as booked_count
        FROM lnt_appointment_slots s
        WHERE s.slot_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
          AND s.is_active = 1
        HAVING booked_count < s.capacity
        ORDER BY s.slot_date, s.start_time
    ");
    $stmt->execute();
    $slots = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    ob_start();
    require $modulePath . '/views/bookings/available-slots.php';
    $content = ob_get_clean();
    require $base . '/core/views/layout-admin.php';
});

// View user's appointments
$router->get('/' . $moduleSlug . '/my-appointments', function () use ($auth, $pdo, $base, $modulePath, $moduleSlug) {
    if (!$auth->isLoggedIn()) {
        header('Location: /login');
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT b.*, s.slot_date, s.start_time, s.end_time
        FROM lnt_appointment_bookings b
        JOIN lnt_appointment_slots s ON b.slot_id = s.id
        WHERE b.user_id = ?
        ORDER BY s.slot_date DESC, s.start_time DESC
        LIMIT 50
    ");
    $stmt->execute([$auth->user()['id']]);
    $bookings = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    ob_start();
    require $modulePath . '/views/bookings/my-list.php';
    $content = ob_get_clean();
    require $base . '/core/views/layout-admin.php';
});