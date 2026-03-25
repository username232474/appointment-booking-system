<div class="slot-card">
    <h3><?= date('l, F j, Y', strtotime($slot['slot_date'])) ?></h3>
    <p><strong><?= substr($slot['start_time'], 0, 5) ?> - <?= substr($slot['end_time'], 0, 5) ?></strong></p>
    <p>Capacity: <?= $slot['capacity'] ?> | Available: <?= $slot['capacity'] - $slot['booked_count'] ?></p>
    <?php if ($showBookButton ?? false): ?>
        <a href="?module=appointments&page=book_confirm&slot_id=<?= $slot['id'] ?>" class="btn btn-sm">Book Now</a>
    <?php endif; ?>
</div>