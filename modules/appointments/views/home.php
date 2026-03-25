<div class="card">
    <h1> Appointment Booking System</h1>
    <p>Schedule and manage appointments easily.</p>
    <?php if (!$dbConnected): ?>
        <div class="alert-error">⚠ Database error: <?= htmlspecialchars($dbError) ?></div>
    <?php else: ?>
        <div class="alert-success">✓ Database connected successfully</div>
    <?php endif; ?>
</div>

<div class="card">
    <h2>Quick Actions</h2>
    <div class="flex">
        <?php if ($isLoggedIn): ?>
            <a href="?module=appointments&page=book" class="btn"> Book Appointment</a>
            <a href="?module=appointments&page=my_appointments" class="btn btn-secondary"> My Appointments</a>
            <?php if ($isAdmin): ?>
                <a href="?module=appointments&page=admin_slots" class="btn btn-secondary"> Manage Slots</a>
                <a href="?module=appointments&page=admin_bookings" class="btn btn-secondary"> Manage Bookings</a>
                <a href="?module=appointments&page=admin_schedule" class="btn btn-secondary"> Daily Schedule</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="?module=appointments&page=register" class="btn"> Register</a>
            <a href="?module=appointments&page=login" class="btn btn-secondary"> Login</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($dbConnected && $isLoggedIn): ?>
    <div class="card">
        <h2>System Status</h2>
        <?php
        try {
            $slotsCount = $pdo->query("SELECT COUNT(*) FROM lnt_appointment_slots")->fetchColumn();
            $bookingsCount = $pdo->query("SELECT COUNT(*) FROM lnt_appointment_bookings")->fetchColumn();
            $pendingCount = $pdo->query("SELECT COUNT(*) FROM lnt_appointment_bookings WHERE status = 'pending'")->fetchColumn();
            ?>
            <p> Total Slots: <?= $slotsCount ?></p>
            <p> Total Bookings: <?= $bookingsCount ?></p>
            <p> Pending Approvals: <?= $pendingCount ?></p>
        <?php } catch (Exception $e) { ?>
            <p>Enable module to see stats</p>
        <?php } ?>
    </div>
<?php endif; ?>