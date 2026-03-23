<div class="c2-card">
    <div class="c2-card-header flex justify-between items-center">
        <h2>Manage Time Slots</h2>
        <a href="/<?= $moduleSlug ?>/admin/slots/create" class="c2-btn c2-btn-primary">
            + New Slot
        </a>
    </div>
    
    <div class="c2-card-body">
        <?php if (isset($_GET['success'])): ?>
            <div class="c2-alert c2-alert-success mb-4">
                <?= htmlspecialchars($_GET['success'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['warning'])): ?>
            <div class="c2-alert c2-alert-warning mb-4">
                <?= htmlspecialchars($_GET['warning'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (empty($slots)): ?>
            <div class="c2-empty-state">
                <p>No slots created yet.</p>
                <a href="/<?= $moduleSlug ?>/admin/slots/create" class="c2-btn c2-btn-primary mt-4">
                    Create First Slot
                </a>
            </div>
        <?php else: ?>
            <div class="c2-grid" style="grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1rem;">
                <?php foreach ($slots as $slot): ?>
                    <?php 
                    $mode = 'admin';
                    require $modulePath . '/views/partials/slot-card.php';
                    ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>