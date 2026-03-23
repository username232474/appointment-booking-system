<?php declare(strict_types=1); ?>
<link rel="stylesheet" href="/<?= e($moduleSlug) ?>/assets/css/appointments.css">

<div class="appt-page">

<div class="appt-page-header mb-4">
    <h1 class="appt-page-title">Daily Schedule</h1>
</div>

<?php if ($flash['error']): ?>
    <div class="c2-alert c2-alert-danger mb-3"><?= e($flash['error']) ?></div>
<?php endif; ?>

<!-- Date picker -->
<div class="c2-card mb-4">
    <div class="c2-card-body">
        <form method="get" action="/<?= e($moduleSlug) ?>/admin/schedule" class="appt-filter-form">
            <label for="date" class="appt-filter-label">Schedule for:</label>
            <input type="date" id="date" name="date" class="c2-input"
                   value="<?= e($scheduleDate) ?>">
            <button type="submit" class="c2-btn c2-btn-outline">View</button>
        </form>
    </div>
</div>

<?php if (empty($schedule)): ?>
    <div class="c2-card">
        <div class="appt-empty-state p-4">
            <p>No slots scheduled for <strong><?= e($scheduleDate) ?></strong>.</p>
            <?php if ($auth->isSuperAdmin() || $auth->hasPermission('appointments.manage_slots')): ?>
            <a href="/<?= e($moduleSlug) ?>/admin/slots/create" class="c2-btn c2-btn-primary mt-2">Create a Slot</a>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>

    <?php foreach ($schedule as $entry): ?>
    <?php $slot = $entry['slot']; $bookings = $entry['bookings']; ?>
    <div class="c2-card mb-3 appt-schedule-card">
        <div class="c2-card-header appt-schedule-header">
            <div class="appt-schedule-time">
                <?= e(substr($slot['start_time'], 0, 5)) ?> – <?= e(substr($slot['end_time'], 0, 5)) ?>
            </div>
            <div class="appt-schedule-meta">
                Capacity: <?= e($slot['capacity']) ?>
                &nbsp;|&nbsp;
                <?php
                $approvedCount = count(array_filter($bookings, fn($b) => $b['status'] === 'approved'));
                ?>
                Approved: <?= e($approvedCount) ?>
                &nbsp;|&nbsp;
                <?php if ((int) $slot['is_active']): ?>
                    <span class="appt-badge appt-badge-approved">Active</span>
                <?php else: ?>
                    <span class="appt-badge appt-badge-cancelled">Inactive</span>
                <?php endif; ?>
            </div>
        </div>
        <div class="c2-card-body p-0">
            <?php if (empty($bookings)): ?>
                <p class="appt-empty-state p-3">No bookings for this slot.</p>
            <?php else: ?>
            <table class="c2-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Note</th>
                        <th>Booked At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><?= e($b['user_name']) ?></td>
                        <td><?= e($b['user_email']) ?></td>
                        <td><span class="appt-badge appt-badge-<?= e($b['status']) ?>"><?= e(ucfirst($b['status'])) ?></span></td>
                        <td><?= $b['note'] ? e($b['note']) : '<span class="appt-muted">—</span>' ?></td>
                        <td><?= e(substr($b['created_at'], 0, 16)) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>

<?php endif; ?>

</div><!-- /.appt-page -->
