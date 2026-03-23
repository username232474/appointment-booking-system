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

// ADMIN: Create slot form
$router->get('/' . $moduleSlug . '/admin/slots/create', function () use ($auth, $pdo, $base, $modulePath, $moduleSlug, $csrfToken) {
    if (!$auth->isLoggedIn() || !$auth->hasPermission($moduleSlug . '.manage_slots')) {
        http_response_code(403);
        exit;
    }

    ob_start();
    require $modulePath . '/views/slots/form.php';
    $content = ob_get_clean();
    require $base . '/core/views/layout-admin.php';
});

// ADMIN: Create slot
$router->post('/' . $moduleSlug . '/admin/slots/create', function () use ($auth, $pdo, $moduleSlug, $validateCsrf) {
    if (!$auth->isLoggedIn() || !$auth->hasPermission($moduleSlug . '.manage_slots')) {
        http_response_code(403);
        exit;
    }

    $validateCsrf();

    $slotDate = $_POST['slot_date'] ?? '';
    $startTime = $_POST['start_time'] ?? '';
    $endTime = $_POST['end_time'] ?? '';
    $capacity = (int)($_POST['capacity'] ?? 1);
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    if (empty($slotDate) || empty($startTime) || empty($endTime)) {
        header('Location: /' . $moduleSlug . '/admin/slots/create?error=' . urlencode('All fields are required'));
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO lnt_appointment_slots (slot_date, start_time, end_time, capacity, is_active, created_by_user_id, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
    ");
    $stmt->execute([$slotDate, $startTime, $endTime, $capacity, $isActive, $auth->user()['id']]);

    header('Location: /' . $moduleSlug . '/admin/slots?success=' . urlencode('Slot created successfully'));
    exit;
});

// ADMIN: Edit slot form
$router->get('/' . $moduleSlug . '/admin/slots/(\d+)/edit', function ($slotId) use ($auth, $pdo, $base, $modulePath, $moduleSlug, $csrfToken) {
    if (!$auth->isLoggedIn() || !$auth->hasPermission($moduleSlug . '.manage_slots')) {
        http_response_code(403);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM lnt_appointment_slots WHERE id = ?");
    $stmt->execute([$slotId]);
    $slot = $stmt->fetch(\PDO::FETCH_ASSOC);

    if (!$slot) {
        http_response_code(404);
        exit('Slot not found');
    }

    ob_start();
    require $modulePath . '/views/slots/form.php';
    $content = ob_get_clean();
    require $base . '/core/views/layout-admin.php';
});

// ADMIN: Update slot
$router->post('/' . $moduleSlug . '/admin/slots/(\d+)/edit', function ($slotId) use ($auth, $pdo, $moduleSlug, $validateCsrf) {
    if (!$auth->isLoggedIn() || !$auth->hasPermission($moduleSlug . '.manage_slots')) {
        http_response_code(403);
        exit;
    }

    $validateCsrf();

    $slotDate = $_POST['slot_date'] ?? '';
    $startTime = $_POST['start_time'] ?? '';
    $endTime = $_POST['end_time'] ?? '';
    $capacity = (int)($_POST['capacity'] ?? 1);
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    if (empty($slotDate) || empty($startTime) || empty($endTime)) {
        header('Location: /' . $moduleSlug . '/admin/slots/' . $slotId . '/edit?error=' . urlencode('All fields are required'));
        exit;
    }

    $stmt = $pdo->prepare("
        UPDATE lnt_appointment_slots 
        SET slot_date = ?, start_time = ?, end_time = ?, capacity = ?, is_active = ?, updated_at = NOW()
        WHERE id = ?
    ");
    $stmt->execute([$slotDate, $startTime, $endTime, $capacity, $isActive, $slotId]);

    header('Location: /' . $moduleSlug . '/admin/slots?success=' . urlencode('Slot updated successfully'));
    exit;
});

// ADMIN: Delete slot
$router->post('/' . $moduleSlug . '/admin/slots/(\d+)/delete', function ($slotId) use ($auth, $pdo, $moduleSlug, $validateCsrf) {
    if (!$auth->isLoggedIn() || !$auth->hasPermission($moduleSlug . '.manage_slots')) {
        http_response_code(403);
        exit;
    }

    $validateCsrf();

    // Check if slot has bookings
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM lnt_appointment_bookings WHERE slot_id = ?");
    $stmt->execute([$slotId]);
    $bookingCount = $stmt->fetchColumn();

    if ($bookingCount > 0) {
        header('Location: /' . $moduleSlug . '/admin/slots?error=' . urlencode('Cannot delete slot with existing bookings'));
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM lnt_appointment_slots WHERE id = ?");
    $stmt->execute([$slotId]);

    header('Location: /' . $moduleSlug . '/admin/slots?success=' . urlencode('Slot deleted successfully'));
    exit;
});