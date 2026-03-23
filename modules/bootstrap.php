<?php
/**
 * APPOINTMENT BOOKING SYSTEM - BOOTSTRAP
 * 
 * This file is loaded when the module is enabled.
 * It sets up permissions, menu items, migrations, assets, and routes.
 * 
 * Variables passed from core:
 * @var \Lnt\Router $router          - For creating routes
 * @var array $menuItems              - Sidebar menu (passed by reference)
 * @var array $config                 - App configuration
 * @var string $base                   - Project root path
 * @var \Lnt\Auth $auth                 - Authentication object
 * @var \PDO $pdo                        - Database connection
 * @var string $modulePath                - Full path to this module
 * @var string $moduleSlug = 'appointments' - Module identifier
 * @var string $moduleName                 - Display name
 * @var string $csrfToken                  - CSRF token for forms
 * @var callable $validateCsrf             - Function to validate CSRF
 */

// ============================================
// 1. REGISTER PERMISSIONS
// ============================================
// This tells the system what permissions your module has
\Lnt\Core\PermissionRegistry::registerModulePermissions(
    $moduleSlug,  // 'appointments'
    [
        // User permissions (regular users)
        'appointments.view',        // View own bookings and slots
        'appointments.book',         // Book appointments
        'appointments.cancel',        // Cancel own bookings
        
        // Admin permissions
        'appointments.manage_slots',    // Create/edit time slots
        'appointments.approve',          // Approve/reject bookings
        'appointments.mark_completed',    // Mark appointments as completed
        'appointments.view_schedule',      // View daily schedule
    ],
    $moduleName  // 'Appointment Booking System'
);

// ============================================
// 2. ADD MENU ITEMS TO SIDEBAR
// ============================================
// These appear in the left sidebar based on user permissions

// User Menu (for regular users)
$menuItems[] = [
    'label' => '📅 Book Appointment',
    'url' => '/' . $moduleSlug . '/book',
    'section' => 'appointments',
    'permission' => $moduleSlug . '.book',
    'order' => 10
];

$menuItems[] = [
    'label' => '📋 My Appointments',
    'url' => '/' . $moduleSlug . '/my-appointments',
    'section' => 'appointments',
    'permission' => $moduleSlug . '.view',
    'order' => 20
];

// Admin Menu (only visible to users with admin permissions)
$menuItems[] = [
    'label' => '⚙️ Manage Slots',
    'url' => '/' . $moduleSlug . '/admin/slots',
    'section' => 'appointments_admin',
    'permission' => $moduleSlug . '.manage_slots',
    'order' => 100
];

$menuItems[] = [
    'label' => '✅ Manage Bookings',
    'url' => '/' . $moduleSlug . '/admin/bookings',
    'section' => 'appointments_admin',
    'permission' => $moduleSlug . '.approve',
    'order' => 110
];

$menuItems[] = [
    'label' => '📆 Daily Schedule',
    'url' => '/' . $moduleSlug . '/admin/schedule',
    'section' => 'appointments_admin',
    'permission' => $moduleSlug . '.view_schedule',
    'order' => 120
];

// ============================================
// 3. RUN MIGRATIONS (Auto-create database tables)
// ============================================
// This runs when:
// - Module is first enabled (no tables yet)
// - Module version changes (need to update tables)

// Get current module version from module.json
$moduleJsonPath = $modulePath . DIRECTORY_SEPARATOR . 'module.json';
$moduleVersion = '1.0.0';  // Default fallback

if (is_file($moduleJsonPath)) {
    $data = json_decode(file_get_contents($moduleJsonPath), true);
    if (is_array($data) && isset($data['version'])) {
        $moduleVersion = $data['version'];  // Use actual version from file
    }
}

// Check if migrations need to run
$migrationsSentinel = $modulePath . DIRECTORY_SEPARATOR . '.migrations_run';
$runMigrations = $pdo instanceof \PDO && (
    !is_file($migrationsSentinel) ||  // First install (no sentinel)
    trim((string) @file_get_contents($migrationsSentinel)) !== (string) $moduleVersion  // Version changed
);

// Run migrations if needed
if ($runMigrations && $pdo instanceof \PDO) {
    try {
        $runnerPath = $base . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'run_extension_migrations_runner.php';
        
        if (is_file($runnerPath)) {
            require_once $runnerPath;
            $result = run_extension_migrations($pdo, $modulePath);
            
            if ($result['ok']) {
                @file_put_contents($migrationsSentinel, $moduleVersion);
            }
        }
    } catch (\Throwable $e) {
        error_log("Appointment module migration error: " . $e->getMessage());
    }
}

// ============================================
// 4. SERVE ASSETS (CSS and JavaScript)
// ============================================
// These routes make your module's CSS/JS files publicly accessible

// Serve CSS file
$router->get('/' . $moduleSlug . '/assets/css/appointments.css', function () use ($modulePath) {
    $file = $modulePath . '/assets/css/appointments.css';
    
    if (!is_file($file)) {
        header('HTTP/1.0 404 Not Found');
        exit;
    }
    
    header('Content-Type: text/css; charset=utf-8');
    header('Cache-Control: public, max-age=86400');
    readfile($file);
    exit;
});

// Serve JavaScript file
$router->get('/' . $moduleSlug . '/assets/js/appointments.js', function () use ($modulePath) {
    $file = $modulePath . '/assets/js/appointments.js';
    
    if (!is_file($file)) {
        header('HTTP/1.0 404 Not Found');
        exit;
    }
    
    header('Content-Type: application/javascript; charset=utf-8');
    header('Cache-Control: public, max-age=86400');
    readfile($file);
    exit;
});

// ============================================
// 5. LOAD ROUTE FILES
// ============================================
// Each route file handles different parts of the application

$routesDir = __DIR__ . DIRECTORY_SEPARATOR . 'routes';

$routeFiles = [
    'index.php',      // Landing page and redirects
    'slots.php',      // Time slot management
    'bookings.php',   // User booking flow
    'admin.php'       // Admin functions (approvals, schedule)
];

foreach ($routeFiles as $file) {
    $path = $routesDir . DIRECTORY_SEPARATOR . $file;
    if (is_file($path)) {
        require $path;
    }
}

// ============================================
// BOOTSTRAP COMPLETE - MODULE IS READY
// ============================================