<?php
// Start output buffering to allow redirects from route files
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Booking System</title>
    <link rel="stylesheet" href="/modules/appointments/assets/css/appointments.css">
    <style>
        /* All CSS styles (same as before) */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f3f4f6; }
        .navbar { background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
        .logo { font-size: 1.25rem; font-weight: bold; color: #3b82f6; }
        .nav-links a { margin-left: 1rem; text-decoration: none; color: #4b5563; }
        .nav-links a:hover { color: #3b82f6; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: #d1fae5; border-radius: 0.5rem; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
        .card h1 { margin-bottom: 0.5rem; color: #1f2937; }
        .card h2 { margin-bottom: 1rem; color: #1f2937; font-size: 1.25rem; }
        .btn { display: inline-block; padding: 0.5rem 1rem; background: #3b82f6; color: white; text-decoration: none; border-radius: 0.375rem; margin-right: 0.5rem; margin-top: 0.5rem; border: none; cursor: pointer; font-size: 0.875rem; }
        .btn-secondary { background: #6b7280; }
        .btn-success { background: #10b981; }
        .btn-danger { background: #ef4444; }
        .btn-sm { padding: 0.25rem 0.5rem; font-size: 0.75rem; }
        .alert-success { background: #76d1a2; color: #000a07; padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1rem; border-left: 4px solid #10b981; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1rem; border-left: 4px solid #ef4444; }
        .alert-warning { background: #fef3c7; color: #92400e; padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1rem; border-left: 4px solid #f59e0b; }
        .no-slots { text-align: center; padding: 2rem; background: #f9fafb; border-radius: 0.5rem; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.25rem; font-weight: 500; font-size: 0.875rem; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 0.5rem; border: 1px solid #e5e7eb; border-radius: 0.375rem; }
        .flex { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem; }
        .text-center { text-align: center; }
        .mt-4 { margin-top: 1rem; }
        .w-full { width: 100%; }
        .login-form, .register-form { max-width: 500px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 0.75rem; border-bottom: 1px solid #e5e7eb; }
        th { background: #f9fafb; font-weight: 600; }
        .table-responsive { overflow-x: auto; }
        .status-badge { display: inline-block; padding: 0.25rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; }
        .status-pending { background: #fef3c7; color: #d97706; }
        .status-approved { background: #d1fae5; color: #059669; }
        .status-rejected { background: #fee2e2; color: #dc2626; }
        .status-completed { background: #dbeafe; color: #2563eb; }
        .status-cancelled { background: #f3f4f6; color: #6b7280; }
        .slot-card { border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 1rem; transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .slot-card:hover { transform: translateY(-4px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); }
        .slot-card h3 { margin-bottom: 0.5rem; font-size: 1rem; }
        @media (max-width: 640px) {
            .table-responsive table { font-size: 0.75rem; }
            th, td { padding: 0.5rem; }
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">📅 Appointment Booking System</div>
        <div class="nav-links">
            <a href="?module=appointments&page=home">Home</a>
            <?php if ($isLoggedIn): ?>
                <a href="?module=appointments&page=book">Book Appointment</a>
                <a href="?module=appointments&page=my_appointments">My Appointments</a>
                <?php if ($isAdmin): ?>
                    <a href="?module=appointments&page=admin_slots">Manage Slots</a>
                    <a href="?module=appointments&page=admin_bookings">Manage Bookings</a>
                    <a href="?module=appointments&page=admin_schedule">Daily Schedule</a>
                <?php endif; ?>
                <a href="?module=appointments&page=logout">Logout (<?= htmlspecialchars($_SESSION['username'] ?? 'User') ?>)</a>
            <?php else: ?>
                <a href="?module=appointments&page=register">Register</a>
                <a href="?module=appointments&page=login">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <?php
        // Route to the appropriate page handler
        $routeFile = $modulePath . '/routes/' . $page . '.php';
        
        if (file_exists($routeFile)) {
            require $routeFile;
        } else {
            ?>
            <div class="card">
                <h2>Page Not Found</h2>
                <p>The page you're looking for doesn't exist.</p>
                <a href="?module=appointments&page=home" class="btn">Go Home</a>
            </div>
            <?php
        }
        ?>
    </div>
    
    <script src="/modules/appointments/assets/js/appointments.js"></script>
</body>
</html>
<?php
// End output buffering - this will send the output if no redirect happened
ob_end_flush();
?>