<div class="c2-card">
    <div class="c2-card-header">
        <h2>Available Appointment Slots</h2>
        <p class="c2-text-muted">Select a time slot to book your appointment</p>
    </div>
    
    <div class="c2-card-body">
        <?php if (isset($_GET['error'])): ?>
            <div class="c2-alert c2-alert-error mb-4">
                <?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (empty($slots)): ?>
            <div class="c2-empty-state">
                <p>No available slots found.</p>
                <p class="c2-text-muted mt-2">Please check back later.</p>
            </div>
        <?php else: ?>
            <div class="c2-grid" style="grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1rem;">
                <?php foreach ($slots as $slot): ?>
                    <?php 
                    $mode = 'user';
                    require $modulePath . '/views/partials/slot-card.php';
                    ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<link rel="stylesheet" href="/<?= $moduleSlug ?>/assets/css/appointments.css">