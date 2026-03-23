<?php
/**
 * APPOINTMENT BOOKING SYSTEM - BOOTSTRAP
 * 
 * This file is loaded when the module is enabled.
 * It sets up permissions, menu items, migrations, assets, and routes.
 * 
 * Variables passed from core:
 * @var \Lnt\Router $router         
 * @var array $menuItems              
 * @var array $config                
 * @var string $base                   
 * @var \Lnt\Auth $auth                
 * @var \PDO $pdo                       
 * @var string $modulePath               
 * @var string $moduleSlug = 'appointments' 
 * @var string $moduleName               
 * @var string $csrfToken                  
 * @var callable $validateCsrf             
 */


// Permission registration (safe to call even if class doesn't exist)
$permissionClass = '\Lnt\Core\PermissionRegistry';
if (class_exists($permissionClass) && method_exists($permissionClass, 'registerModulePermissions')) {
    call_user_func([$permissionClass, 'registerModulePermissions'],
        $moduleSlug,  // 'appointments'
        [
            'appointments.view',        
            'appointments.book',         
            'appointments.cancel',        
            
            
            'appointments.manage_slots',    
            'appointments.approve',         
            'appointments.mark_completed',  
            'appointments.view_schedule',   
        ],
        $moduleName  
    );
}


$menuItems[] = [
    'label' => ' Book Appointment',
    'url' => '/' . $moduleSlug . '/book',
    'section' => 'appointments',
    'permission' => $moduleSlug . '.book',
    'order' => 10
];

$menuItems[] = [
    'label' => ' My Appointments',
    'url' => '/' . $moduleSlug . '/my-appointments',
    'section' => 'appointments',
    'permission' => $moduleSlug . '.view',
    'order' => 20
];


$menuItems[] = [
    'label' => ' Manage Slots',
    'url' => '/' . $moduleSlug . '/admin/slots',
    'section' => 'appointments_admin',
    'permission' => $moduleSlug . '.manage_slots',
    'order' => 100
];

$menuItems[] = [
    'label' => ' Manage Bookings',
    'url' => '/' . $moduleSlug . '/admin/bookings',
    'section' => 'appointments_admin',
    'permission' => $moduleSlug . '.approve',
    'order' => 110
];

$menuItems[] = [
    'label' => ' Daily Schedule',
    'url' => '/' . $moduleSlug . '/admin/schedule',
    'section' => 'appointments_admin',
    'permission' => $moduleSlug . '.view_schedule',
    'order' => 120
];

$moduleJsonPath = $modulePath . DIRECTORY_SEPARATOR . 'module.json';
$moduleVersion = '1.0.0';  

if (is_file($moduleJsonPath)) {
    $data = json_decode(file_get_contents($moduleJsonPath), true);
    if (is_array($data) && isset($data['version'])) {
        $moduleVersion = $data['version'];  
    }
}

$migrationsSentinel = $modulePath . DIRECTORY_SEPARATOR . '.migrations_run';
$runMigrations = $pdo instanceof \PDO && (
    !is_file($migrationsSentinel) ||  
    trim((string) @file_get_contents($migrationsSentinel)) !== (string) $moduleVersion  // Version changed
);

// Run migrations if needed
if ($runMigrations && $pdo instanceof \PDO) {
    try {
        $runnerPath = $base . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'run_extension_migrations_runner.php';
        
        if (is_file($runnerPath)) {
            require_once $runnerPath;
            if (function_exists('run_extension_migrations')) {
                $result = call_user_func('run_extension_migrations', $pdo, $modulePath);
                
                if ($result['ok']) {
                    @file_put_contents($migrationsSentinel, $moduleVersion);
                }
            }
        }
    } catch (\Throwable $e) {
        error_log("Appointment module migration error: " . $e->getMessage());
    }
}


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



$routesDir = __DIR__ . DIRECTORY_SEPARATOR . 'routes';

$routeFiles = [
    'index.php',     
    'slots.php',     
    'bookings.php',  
    'admin.php'       
];

foreach ($routeFiles as $file) {
    $path = $routesDir . DIRECTORY_SEPARATOR . $file;
    if (is_file($path)) {
        require $path;
    }
}

