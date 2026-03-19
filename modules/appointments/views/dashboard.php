<?php declare(strict_types=1); ?>
<link rel="stylesheet" href="/<?= e($moduleSlug) ?>/assets/css/appointments.css">

<div class="appt-page">

<?php if ($flash['error']): ?>
    <div class="c2-alert c2-alert-danger mb-3"><?= e($flash['error']) ?></div>
<?php endif; ?>
<?php if ($flash['success']): ?>
    <div class="c2-alert c2-alert-success mb-3"><?= e($flash['success']) ?></div>
<?php endif; ?>

<div class="appt-page-header mb-4">
    <h1 class="appt-page-title">Appointments Dashboard</h1>
</div>

<!-- Stats row -->
<div class="appt-stats-grid mb-4">
    <div class="c2-card appt-stat-card">
        <div class="appt-stat-value"><?= e($todaySlots) ?></div>
        <div class="appt-stat-label">Slots Today</div>
    </div>
    <div class="c2-card appt-stat-card appt-stat-pending">
        <div class="appt-stat-value"><?= e($pendingCount) ?></div>
        <div class="appt-stat-label">Pending Bookings</div>
    </div>
    <div class="c2-card appt-stat-card appt-stat-approved">
        <div class="appt-stat-value"><?= e($approvedCount) ?></div>
        <div class="appt-stat-label">Approved Bookings</div>
    </div>
    <div class="c2-card appt-stat-card appt-stat-completed">
        <div class="appt-stat-value"><?= e($completedCount) ?></div>
        <div class="appt-stat-label">Completed</div>
    </div>
</div>

<div class="appt-dashboard-grid">

    <!-- My upcoming appointments -->
    <div class="c2-card">
        <div class="c2-card-header">
            <h2 class="c2-card-title">My Upcoming Appointments</h2>
            <a href="/<?= e($moduleSlug) ?>/my-appointments" class="c2-btn c2-btn-sm c2-btn-outline">View All</a>
        </div>
        <div class="c2-card-body">
            <?php if (empty($myUpcoming)): ?>
                <p class="appt-empty-state">You have no upcoming appointments.
                    <a href="/<?= e($moduleSlug) ?>/book">Book one now</a>.
                </p>
            <?php else: ?>
                <table class="c2-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($myUpcoming as $b): ?>
                        <tr>
                            <td><?= e($b['slot_date']) ?></td>
                            <td><?= e(substr($b['start_time'], 0, 5)) ?> – <?= e(substr($b['end_time'], 0, 5)) ?></td>
                            <td><span class="appt-badge appt-badge-<?= e($b['status']) ?>"><?= e(ucfirst($b['status'])) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Quick links -->
    <div class="c2-card">
        <div class="c2-card-header">
            <h2 class="c2-card-title">Quick Actions</h2>
        </div>
        <div class="c2-card-body appt-quick-links">
            <?php if ($auth->isSuperAdmin() || $auth->hasPermission('appointments.book')): ?>
            <a href="/<?= e($moduleSlug) ?>/book" class="c2-btn c2-btn-primary">Book Appointment</a>
            <?php endif; ?>
            <a href="/<?= e($moduleSlug) ?>/my-appointments" class="c2-btn c2-btn-outline">My Appointments</a>
            <?php if ($auth->isSuperAdmin() || $auth->hasPermission('appointments.manage_slots')): ?>
            <a href="/<?= e($moduleSlug) ?>/admin/slots" class="c2-btn c2-btn-outline">Manage Slots</a>
            <?php endif; ?>
            <?php if ($auth->isSuperAdmin() || $auth->hasPermission('appointments.approve')): ?>
            <a href="/<?= e($moduleSlug) ?>/admin/appointments" class="c2-btn c2-btn-outline">Manage Bookings</a>
            <?php endif; ?>
            <?php if ($auth->isSuperAdmin() || $auth->hasPermission('appointments.view_schedule')): ?>
            <a href="/<?= e($moduleSlug) ?>/admin/schedule" class="c2-btn c2-btn-outline">Daily Schedule</a>
            <?php endif; ?>
        </div>
    </div>

</div><!-- /.appt-dashboard-grid -->
</div><!-- /.appt-page -->
