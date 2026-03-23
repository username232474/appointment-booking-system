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

// Booking form for specific slot
$router->get('/' . $moduleSlug . '/book/(\d+)', function ($slotId) use ($auth, $pdo, $base, $modulePath, $moduleSlug, $csrfToken) {
    if (!$auth->isLoggedIn()) {
        header('Location: /login');
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT s.*, 
               (SELECT COUNT(*) FROM lnt_appointment_bookings b 
                WHERE b.slot_id = s.id AND b.status = 'approved') as booked_count
        FROM lnt_appointment_slots s
        WHERE s.id = ? AND s.is_active = 1
    ");
    $stmt->execute([$slotId]);
    $slot = $stmt->fetch(\PDO::FETCH_ASSOC);

    if (!$slot) {
        http_response_code(404);
        exit('Slot not found');
    }

    $available = $slot['capacity'] - $slot['booked_count'];
    if ($available <= 0) {
        header('Location: /' . $moduleSlug . '/book?error=' . urlencode('This slot is fully booked'));
        exit;
    }

    ob_start();
    require $modulePath . '/views/bookings/book-form.php';
    $content = ob_get_clean();
    require $base . '/core/views/layout-admin.php';
});

// Submit booking
$router->post('/' . $moduleSlug . '/book/(\d+)', function ($slotId) use ($auth, $pdo, $moduleSlug, $validateCsrf) {
    if (!$auth->isLoggedIn()) {
        http_response_code(403);
        exit;
    }

    $validateCsrf();

    $stmt = $pdo->prepare("
        SELECT s.*, 
               (SELECT COUNT(*) FROM lnt_appointment_bookings b 
                WHERE b.slot_id = s.id AND b.status = 'approved') as booked_count
        FROM lnt_appointment_slots s
        WHERE s.id = ? AND s.is_active = 1
    ");
    $stmt->execute([$slotId]);
    $slot = $stmt->fetch(\PDO::FETCH_ASSOC);

    if (!$slot) {
        http_response_code(404);
        exit('Slot not found');
    }

    $available = $slot['capacity'] - $slot['booked_count'];
    if ($available <= 0) {
        header('Location: /' . $moduleSlug . '/book?error=' . urlencode('This slot is fully booked'));
        exit;
    }

    // Check if user already has a booking for this slot
    $stmt = $pdo->prepare("SELECT id FROM lnt_appointment_bookings WHERE slot_id = ? AND user_id = ?");
    $stmt->execute([$slotId, $auth->user()['id']]);
    if ($stmt->fetch()) {
        header('Location: /' . $moduleSlug . '/book?error=' . urlencode('You already have a booking for this slot'));
        exit;
    }

    $note = trim($_POST['note'] ?? '');

    $stmt = $pdo->prepare("
        INSERT INTO lnt_appointment_bookings (slot_id, user_id, status, note, created_at, updated_at)
        VALUES (?, ?, 'pending', ?, NOW(), NOW())
    ");
    $stmt->execute([$slotId, $auth->user()['id'], $note]);

    header('Location: /' . $moduleSlug . '/my-appointments?success=' . urlencode('Booking submitted successfully'));
    exit;
});

// Cancel booking
$router->post('/' . $moduleSlug . '/cancel/(\d+)', function ($bookingId) use ($auth, $pdo, $moduleSlug, $validateCsrf) {
    if (!$auth->isLoggedIn()) {
        http_response_code(403);
        exit;
    }

    $validateCsrf();

    $stmt = $pdo->prepare("
        SELECT b.* FROM lnt_appointment_bookings b
        WHERE b.id = ? AND b.user_id = ? AND b.status IN ('pending', 'approved')
    ");
    $stmt->execute([$bookingId, $auth->user()['id']]);
    $booking = $stmt->fetch(\PDO::FETCH_ASSOC);

    if (!$booking) {
        http_response_code(404);
        exit('Booking not found or cannot be cancelled');
    }

    $stmt = $pdo->prepare("UPDATE lnt_appointment_bookings SET status = 'cancelled', updated_at = NOW() WHERE id = ?");
    $stmt->execute([$bookingId]);

    header('Location: /' . $moduleSlug . '/my-appointments?success=' . urlencode('Booking cancelled successfully'));
    exit;
});