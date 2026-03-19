<?php
declare(strict_types=1);

if (!isset($router, $menuItems, $config, $base, $auth, $pdo, $modulePath, $moduleSlug, $moduleName)) {
    return;
}

// CSRF helper polyfill
if (!isset($csrfToken)) {
    $csrfToken = '';
}
if (!isset($validateCsrf)) {
    $validateCsrf = static function (): void {
        $token  = $_POST['csrf_token'] ?? '';
        $stored = $_SESSION['csrf_token'] ?? '';
        if ($token === '' || !hash_equals((string)$stored, (string)$token)) {
            http_response_code(403);
            echo 'Invalid or missing CSRF token.';
            exit;
        }
    };
}

// Permission registration (safe)
if (class_exists('\Lnt\Core\PermissionRegistry') && method_exists('\Lnt\Core\PermissionRegistry', 'registerModulePermissions')) {
    \Lnt\Core\PermissionRegistry::registerModulePermissions($moduleSlug, [
        'appointments.view',
        'appointments.book',
        'appointments.cancel',
        'appointments.manage_slots',
        'appointments.approve',
        'appointments.mark_completed',
        'appointments.view_schedule',
        'appointments.manage_settings',
    ], $moduleName ?? 'Appointment Booking System');
}

// Menu registration
$menuItems[] = ['label'=>'Dashboard','url'=>'/'.$moduleSlug.'/dashboard','section'=>$moduleSlug];
$menuItems[] = ['label'=>'Book Appointment','url'=>'/'.$moduleSlug.'/book','section'=>$moduleSlug];
$menuItems[] = ['label'=>'My Appointments','url'=>'/'.$moduleSlug.'/my-appointments','section'=>$moduleSlug];
$menuItems[] = ['label'=>'Admin: Slots','url'=>'/'.$moduleSlug.'/admin/slots','section'=>$moduleSlug];
$menuItems[] = ['label'=>'Admin: Appointments','url'=>'/'.$moduleSlug.'/admin/appointments','section'=>$moduleSlug];
$menuItems[] = ['label'=>'Admin: Schedule','url'=>'/'.$moduleSlug.'/admin/schedule','section'=>$moduleSlug];

// Dashboard block
$GLOBALS['lnt_dashboard_blocks'] = $GLOBALS['lnt_dashboard_blocks'] ?? [];
$GLOBALS['lnt_dashboard_blocks'][] = [
    'slug'=>$moduleSlug,
    'permission'=>'appointments.view',
    'title'=>'Appointments',
    'callback'=>function() use ($pdo, $moduleSlug): array {
        try {
            $pending = (int)$pdo->query("SELECT COUNT(*) FROM lnt_appointment_bookings WHERE status='pending'")->fetchColumn();
            $today = date('Y-m-d');
            $todaySlots = (int)$pdo->query("SELECT COUNT(*) FROM lnt_appointment_slots WHERE slot_date=:today AND is_active=1", [':today'=>$today])->fetchColumn();
            $html = '<p><strong>'.$pending.'</strong> pending &nbsp;|&nbsp; <strong>'.$todaySlots.'</strong> today</p>';
            $html .= '<a href="/'.htmlspecialchars($moduleSlug,ENT_QUOTES,'UTF-8').'/dashboard" class="c2-btn c2-btn-sm">View</a>';
        } catch (\Throwable $e) {
            $html = '<p>Appointments module active.</p>';
        }
        return ['html'=>$html];
    },
];

// Migrations
$moduleJsonPath = $modulePath . DIRECTORY_SEPARATOR . 'module.json';
$moduleVersion = is_file($moduleJsonPath) ? (json_decode(file_get_contents($moduleJsonPath), true)['version'] ?? '1.0.0') : '1.0.0';
$migrationsSentinel = $modulePath . DIRECTORY_SEPARATOR . '.migrations_run';
$runMigrations = $pdo instanceof \PDO && (!is_file($migrationsSentinel) || trim((string)@file_get_contents($migrationsSentinel)) !== $moduleVersion);

if ($runMigrations && $pdo instanceof \PDO) {
    try {
        $runnerPath = $base . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'run_extension_migrations_runner.php';
        if (is_file($runnerPath)) {
            require_once $runnerPath;
            if (function_exists('run_extension_migrations')) {
                $result = run_extension_migrations($pdo, $modulePath);
                if (is_array($result) && !empty($result['ok'])) {
                    file_put_contents($migrationsSentinel, $moduleVersion);
                }
            }
        }
    } catch (\Throwable $e) {
        // no fatal
    }
}

// Assets
$router->get('/'.$moduleSlug.'/assets/css/appointments.css', function() use ($modulePath) {
    $file = $modulePath . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . 'appointments.css';
    if (!is_file($file)) { http_response_code(404); exit; }
    header('Content-Type: text/css; charset=utf-8'); readfile($file); exit;
});
$router->get('/'.$moduleSlug.'/assets/js/appointments.js', function() use ($modulePath) {
    $file = $modulePath . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'js' . DIRECTORY_SEPARATOR . 'appointments.js';
    if (!is_file($file)) { http_response_code(404); exit; }
    header('Content-Type: application/javascript; charset=utf-8'); readfile($file); exit;
});

// Load route files
$routesDir = $modulePath . DIRECTORY_SEPARATOR . 'routes';
if (is_dir($routesDir)) {
    foreach (glob($routesDir . DIRECTORY_SEPARATOR . '*.php') as $path) {
        require_once $path;
    }
}