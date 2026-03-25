<div class="card">
    <h2>Available Appointment Slots</h2>
    
    <?php if (isset($_GET['error'])): ?>
        <div style="background: #fee2e2; color: #991b1b; padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1rem;">
            ⚠ <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>
    
    <?php if (empty($slots)): ?>
        <div style="text-align: center; padding: 2rem; background: #f9fafb; border-radius: 0.5rem;">
            <p>No available slots found.</p>
            <p style="color: #6b7280;">Please check back later or contact support.</p>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem;">
            <?php foreach ($slots as $slot): 
                $available = $slot['capacity'] - $slot['booked_count'];
            ?>
                <div style="border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 1rem; background: white;">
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
                    <a href="?module=appointments&page=book_confirm&slot_id=<?= $slot['id'] ?>" 
                       style="display: block; background: #3b82f6; color: white; text-align: center; padding: 0.5rem; text-decoration: none; border-radius: 0.375rem;">
                        Book Now
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <div style="margin-top: 1rem;">
        <a href="?module=appointments&page=home" style="background: #6b7280; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 0.375rem; display: inline-block;">Back to Home</a>
    </div>
</div>