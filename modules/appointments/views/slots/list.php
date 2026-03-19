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
    <h1 class="appt-page-title">Appointment Slots</h1>
    <a href="/<?= e($moduleSlug) ?>/admin/slots/create" class="c2-btn c2-btn-primary">+ New Slot</a>
</div>

<!-- Filter -->
<div class="c2-card mb-4">
    <div class="c2-card-body">
        <form method="get" action="/<?= e($moduleSlug) ?>/admin/slots" class="appt-filter-form">
            <label for="date" class="appt-filter-label">Filter by date:</label>
            <input type="date" id="date" name="date" class="c2-input"
                   value="<?= e($filterDate) ?>">
            <button type="submit" class="c2-btn c2-btn-outline">Filter</button>
            <?php if ($filterDate !== ''): ?>
                <a href="/<?= e($moduleSlug) ?>/admin/slots" class="c2-btn c2-btn-ghost">Clear</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="c2-card">
    <div class="c2-card-body p-0">
        <?php if (empty($slots)): ?>
            <div class="appt-empty-state p-4">
                <p>No slots found<?= $filterDate !== '' ? ' for ' . e($filterDate) : '' ?>.</p>
                <a href="/<?= e($moduleSlug) ?>/admin/slots/create" class="c2-btn c2-btn-primary mt-2">Create First Slot</a>
            </div>
        <?php else: ?>
        <table class="c2-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Capacity</th>
                    <th>Booked</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($slots as $slot): ?>
                <?php require __DIR__ . '/../partials/slot_row.php'; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

</div><!-- /.appt-page -->
