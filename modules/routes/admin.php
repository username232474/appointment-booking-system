<?php
/**
 * @var \Lnt\Router $router
 * @var \Lnt\Auth $auth
 * @var \PDO $pdo
 * @var string $base
 * @var string $modulePath
 * @var string $moduleSlug
 * @var string $csrfToken
 * @var callable $validateCsrf
 */

// These variables are defined in bootstrap.php and available when this file is included
// Linter warnings about "unassigned variables" are false positives

$router->get('/' . $moduleSlug . '/admin/bookings', function () use ($auth, $pdo, $base, $modulePath, $moduleSlug) {
    if (!$auth->isLoggedIn() || !$auth->hasPermission($moduleSlug . '.approve')) {
        http_response_code(403);
        exit;
    }

    $stmt = $pdo->query("
        SELECT b.*, s.slot_date, s.start_time, s.end_time, u.display_name, u.email
        FROM lnt_appointment_bookings b
        JOIN lnt_appointment_slots s ON b.slot_id = s.id
        JOIN users u ON b.user_id = u.id
        ORDER BY s.slot_date DESC, s.start_time DESC
        LIMIT 100
    ");
    $bookings = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    ob_start();
    require $modulePath . '/views/bookings/admin-list.php';
    $content = ob_get_clean();
    require $base . '/core/views/layout-admin.php';
});

// Daily schedule view
$router->get('/' . $moduleSlug . '/admin/schedule', function () use ($auth, $pdo, $base, $modulePath, $moduleSlug) {
    if (!$auth->isLoggedIn() || !$auth->hasPermission($moduleSlug . '.view_schedule')) {
        http_response_code(403);
        exit;
    }

    $date = $_GET['date'] ?? date('Y-m-d');

    $stmt = $pdo->prepare("
        SELECT s.*, 
               (SELECT COUNT(*) FROM lnt_appointment_bookings b 
                WHERE b.slot_id = s.id AND b.status = 'approved') as approved_count,
               (SELECT COUNT(*) FROM lnt_appointment_bookings b 
                WHERE b.slot_id = s.id AND b.status = 'pending') as pending_count
        FROM lnt_appointment_slots s
        WHERE s.slot_date = ?
        ORDER BY s.start_time
    ");
    $stmt->execute([$date]);
    $slots = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    ob_start();
    require $modulePath . '/views/schedule.php';
    $content = ob_get_clean();
    require $base . '/core/views/layout-admin.php';
});

// Approve booking
$router->post('/' . $moduleSlug . '/admin/bookings/(\d+)/approve', function ($bookingId) use ($auth, $pdo, $moduleSlug, $validateCsrf) {
    if (!$auth->isLoggedIn() || !$auth->hasPermission($moduleSlug . '.approve')) {
        http_response_code(403);
        exit;
    }

    $validateCsrf();

    $stmt = $pdo->prepare("
        UPDATE lnt_appointment_bookings 
        SET status = 'approved', approved_by_user_id = ?, approved_at = NOW(), updated_at = NOW()
        WHERE id = ? AND status = 'pending'
    ");
    $stmt->execute([$auth->user()['id'], $bookingId]);

    header('Location: /' . $moduleSlug . '/admin/bookings?success=' . urlencode('Booking approved'));
    exit;
});

// Reject booking
$router->post('/' . $moduleSlug . '/admin/bookings/(\d+)/reject', function ($bookingId) use ($auth, $pdo, $moduleSlug, $validateCsrf) {
    if (!$auth->isLoggedIn() || !$auth->hasPermission($moduleSlug . '.approve')) {
        http_response_code(403);
        exit;
    }

    $validateCsrf();

    $stmt = $pdo->prepare("
        UPDATE lnt_appointment_bookings 
        SET status = 'rejected', approved_by_user_id = ?, approved_at = NOW(), updated_at = NOW()
        WHERE id = ? AND status = 'pending'
    ");
    $stmt->execute([$auth->user()['id'], $bookingId]);

    header('Location: /' . $moduleSlug . '/admin/bookings?success=' . urlencode('Booking rejected'));
    exit;
});

// Mark booking as completed
$router->post('/' . $moduleSlug . '/admin/bookings/(\d+)/complete', function ($bookingId) use ($auth, $pdo, $moduleSlug, $validateCsrf) {
    if (!$auth->isLoggedIn() || !$auth->hasPermission($moduleSlug . '.mark_completed')) {
        http_response_code(403);
        exit;
    }

    $validateCsrf();

    $stmt = $pdo->prepare("
        UPDATE lnt_appointment_bookings 
        SET status = 'completed', completed_at = NOW(), updated_at = NOW()
        WHERE id = ? AND status = 'approved'
    ");
    $stmt->execute([$bookingId]);

    header('Location: /' . $moduleSlug . '/admin/bookings?success=' . urlencode('Booking marked as completed'));
    exit;
});

// Cancel booking (admin)
$router->post('/' . $moduleSlug . '/admin/bookings/(\d+)/cancel', function ($bookingId) use ($auth, $pdo, $moduleSlug, $validateCsrf) {
    if (!$auth->isLoggedIn() || !$auth->hasPermission($moduleSlug . '.approve')) {
        http_response_code(403);
        exit;
    }

    $validateCsrf();

    $stmt = $pdo->prepare("
        UPDATE lnt_appointment_bookings 
        SET status = 'cancelled', updated_at = NOW()
        WHERE id = ?
    ");
    $stmt->execute([$bookingId]);

    header('Location: /' . $moduleSlug . '/admin/bookings?success=' . urlencode('Booking cancelled'));
    exit;
});