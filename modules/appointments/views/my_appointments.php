<?php declare(strict_types=1); ?>
<link rel="stylesheet" href="/<?= e($moduleSlug) ?>/assets/css/appointments.css">

<div class="appt-page">

<div class="appt-page-header mb-4">
    <h1 class="appt-page-title">My Appointments</h1>
    <a href="/<?= e($moduleSlug) ?>/book" class="c2-btn c2-btn-primary">+ Book New</a>
</div>

<?php if ($flash['error']): ?>
    <div class="c2-alert c2-alert-danger mb-3"><?= e($flash['error']) ?></div>
<?php endif; ?>
<?php if ($flash['success']): ?>
    <div class="c2-alert c2-alert-success mb-3"><?= e($flash['success']) ?></div>
<?php endif; ?>

<div class="c2-card">
    <div class="c2-card-body p-0">
        <?php if (empty($bookings)): ?>
            <div class="appt-empty-state p-4">
                <p>You have no appointments yet.</p>
                <a href="/<?= e($moduleSlug) ?>/book" class="c2-btn c2-btn-primary mt-2">Book Your First Appointment</a>
            </div>
        <?php else: ?>
        <table class="c2-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Note</th>
                    <th>Booked On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                <tr>
                    <td><?= e($b['slot_date']) ?></td>
                    <td><?= e(substr($b['start_time'], 0, 5)) ?> – <?= e(substr($b['end_time'], 0, 5)) ?></td>
                    <td><span class="appt-badge appt-badge-<?= e($b['status']) ?>"><?= e(ucfirst($b['status'])) ?></span></td>
                    <td><?= $b['note'] ? e($b['note']) : '<span class="appt-muted">—</span>' ?></td>
                    <td><?= e(substr($b['created_at'], 0, 10)) ?></td>
                    <td>
                        <?php if (in_array($b['status'], ['pending', 'approved'], true)): ?>
                        <form method="post"
                              action="/<?= e($moduleSlug) ?>/my-appointments/<?= e($b['id']) ?>/cancel"
                              class="appt-inline-form"
                              onsubmit="return confirm('Cancel this appointment?')">
                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken ?? '') ?>">
                            <button type="submit" class="c2-btn c2-btn-sm c2-btn-danger">Cancel</button>
                        </form>
                        <?php else: ?>
                            <span class="appt-muted">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="appt-pagination">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <?php if ($p === $page): ?>
                    <span class="appt-page-btn appt-page-btn-active"><?= e($p) ?></span>
                <?php else: ?>
                    <a href="?page=<?= e($p) ?>" class="appt-page-btn"><?= e($p) ?></a>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
        <?php endif; ?>

        <?php endif; ?>
    </div>
</div>

</div><!-- /.appt-page -->
