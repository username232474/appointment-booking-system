<?php
$prevDate = date('Y-m-d', strtotime($date . ' -1 day'));
$nextDate = date('Y-m-d', strtotime($date . ' +1 day'));
?>

<div class="card">
    <div class="flex" style="justify-content: space-between; align-items: center;">
        <h2>Daily Schedule: <?= date('l, F j, Y', strtotime($date)) ?></h2>
        <div class="flex">
            <a href="?module=appointments&page=admin_schedule&date=<?= $prevDate ?>" class="btn btn-sm">&larr; Previous</a>
            <a href="?module=appointments&page=admin_schedule&date=<?= date('Y-m-d') ?>" class="btn btn-sm">Today</a>
            <a href="?module=appointments&page=admin_schedule&date=<?= $nextDate ?>" class="btn btn-sm">Next &rarr;</a>
        </div>
    </div>
    <?php if (empty($slots)): ?>
        <p>No slots scheduled for this date.</p>
    <?php else: ?>
        <?php foreach ($slots as $slot): ?>
            <div class="slot-card" style="margin-bottom: 1rem;">
                <h3><?= substr($slot['start_time'], 0, 5) ?> - <?= substr($slot['end_time'], 0, 5) ?></h3>
                <p>Capacity: <?= $slot['capacity'] ?> | Booked: <?= $slot['approved_count'] ?></p>
                <?php if (!empty($slot['bookings'])): ?>
                    <p><strong>Bookings:</strong> <?= htmlspecialchars($slot['bookings']) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    <div class="mt-4"><a href="?module=appointments&page=home" class="btn btn-secondary">Back to Home</a></div>
</div>