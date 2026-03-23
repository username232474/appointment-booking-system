<?php
/**
 * Slot Management Routes
 */

// Public: List available slots
$router->get('/' . $moduleSlug . '/slots', function () use ($auth, $pdo, $base, $modulePath, $moduleSlug) {
    if (!$auth->isLoggedIn()) {
        header('Location: /login');
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT s.*, 
               (SELECT COUNT(*) FROM lnt_appointment_bookings b 
                WHERE b.slot_id = s.id AND b.status = 'approved') as booked_count
        FROM lnt_appointment_slots s
        WHERE s.slot_date >= CURDATE() AND s.is_active = 1
        ORDER BY s.slot_date, s.start_time
        LIMIT 50
    ");
    $stmt->execute();
    $slots = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    ob_start();
    require $modulePath . '/views/slots/list.php';
    $content = ob_get_clean();
    require $base . '/core/views/layout-admin.php';
});

// ADMIN: List all slots
$router->get('/' . $moduleSlug . '/admin/slots', function () use ($auth, $pdo, $base, $modulePath, $moduleSlug) {
    if (!$auth->isLoggedIn() || !$auth->hasPermission($moduleSlug . '.manage_slots')) {
        http_response_code(403);
        exit;
    }

    $stmt = $pdo->query("SELECT * FROM lnt_appointment_slots ORDER BY slot_date DESC, start_time LIMIT 100");
    $slots = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    ob_start();
    require $modulePath . '/views/slots/admin-list.php';
    $content = ob_get_clean();
    require $base . '/core/views/layout-admin.php';
});