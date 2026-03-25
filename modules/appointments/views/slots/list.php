<div class="card">
    <h2>Available Appointment Slots</h2>
    <?php if (empty($slots)): ?>
        <p>No available slots found. Please check back later.</p>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($slots as $slot): 
                $available = $slot['capacity'] - $slot['booked_count'];
            ?>
                <div class="slot-card">
                    <h3><?= date('l, F j, Y', strtotime($slot['slot_date'])) ?></h3>
                    <p><strong><?= substr($slot['start_time'], 0, 5) ?> - <?= substr($slot['end_time'], 0, 5) ?></strong></p>
                    <p>Capacity: <?= $slot['capacity'] ?> | Available: <?= $available ?></p>
                    <a href="?module=appointments&page=book_confirm&slot_id=<?= $slot['id'] ?>" class="btn btn-sm">Book Now</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="mt-4"><a href="?module=appointments&page=home" class="btn btn-secondary">Back to Home</a></div>
</div>