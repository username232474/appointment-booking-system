<div class="card">
    <h2>Available Appointment Slots</h2>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="alert-error">
            ⚠ <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>
    
    <?php if (empty($slots)): ?>
        <div class="no-slots">
            <p>No available slots found.</p>
            <p style="color: #6b7280;">Please check back later or contact support.</p>
        </div>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($slots as $slot): 
                $available = $slot['capacity'] - $slot['booked_count'];
            ?>
                <div class="slot-card">
                    <h3 style="margin-bottom: 0.5rem;"><?= date('l, F j, Y', strtotime($slot['slot_date'])) ?></h3>
                    <p style="font-size: 1.25rem; font-weight: bold; margin-bottom: 0.5rem;">
                        <?= substr($slot['start_time'], 0, 5) ?> - <?= substr($slot['end_time'], 0, 5) ?>
                    </p>
                    <p style="margin-bottom: 0.5rem;">Capacity: <?= $slot['capacity'] ?> person(s)</p>
                    <p style="margin-bottom: 1rem;">
                        Available: 
                        <strong style="color: <?= $available > 0 ? '#10b981' : '#ef4444' ?>">
                            <?= $available ?> spot<?= $available != 1 ? 's' : '' ?>
                        </strong>
                    </p>
                    <a href="?module=appointments&page=book_confirm&slot_id=<?= $slot['id'] ?>" class="btn">
                        Book Now
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <div class="mt-4">
        <a href="?module=appointments&page=home" class="btn btn-secondary">Back to Home</a>
    </div>
</div>