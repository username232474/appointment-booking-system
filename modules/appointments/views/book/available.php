<?php declare(strict_types=1); ?>
<link rel="stylesheet" href="/<?= e($moduleSlug) ?>/assets/css/appointments.css">

<div class="appt-page">

<div class="appt-page-header mb-4">
    <h1 class="appt-page-title">Available Appointment Slots</h1>
</div>

<?php if ($flash['error']): ?>
    <div class="c2-alert c2-alert-danger mb-3"><?= e($flash['error']) ?></div>
<?php endif; ?>
<?php if ($flash['success']): ?>
    <div class="c2-alert c2-alert-success mb-3"><?= e($flash['success']) ?></div>
<?php endif; ?>

<div class="c2-card">
    <div class="c2-card-body p-0">
        <?php if (empty($slots)): ?>
            <div class="appt-empty-state p-4">
                <p>No available appointment slots at this time. Please check back later.</p>
            </div>
        <?php else: ?>
        <table class="c2-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Availability</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($slots as $slot): ?>
                <tr>
                    <td><?= e($slot['slot_date']) ?></td>
                    <td><?= e(substr($slot['start_time'], 0, 5)) ?> – <?= e(substr($slot['end_time'], 0, 5)) ?></td>
                    <td>
                        <span class="appt-availability">
                            <?= e($slot['availability']) ?> / <?= e($slot['capacity']) ?> open
                        </span>
                    </td>
                    <td>
                        <a href="/<?= e($moduleSlug) ?>/book/<?= e($slot['id']) ?>"
                           class="c2-btn c2-btn-sm c2-btn-primary">Book</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

</div><!-- /.appt-page -->
