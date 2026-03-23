<div class="c2-card">
    <div class="c2-card-header">
        <h2>Select a Time Slot</h2>
        <p class="c2-text-muted">Choose from available slots below</p>
    </div>
    
    <div class="c2-card-body">
        <?php if (isset($_GET['error'])): ?>
            <div class="c2-alert c2-alert-error mb-4">
                <?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (empty($slots)): ?>
            <div class="c2-empty-state">
                <p>No available slots for the next 30 days.</p>
                <p class="c2-text-muted mt-2">Please check back later.</p>
            </div>
        <?php else: ?>
            <div class="c2-grid" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem;">
                <?php foreach ($slots as $slot): 
                    $available = $slot['capacity'] - $slot['booked_count'];
                ?>
                    <div class="c2-card">
                        <div class="c2-card-header">
                            <h3><?= date('l, F j, Y', strtotime($slot['slot_date'])) ?></h3>
                        </div>
                        <div class="c2-card-body">
                            <div class="text-xl font-bold mb-2">
                                <?= substr($slot['start_time'], 0, 5) ?> - 
                                <?= substr($slot['end_time'], 0, 5) ?>
                            </div>
                            
                            <div class="flex justify-between items-center mb-4">
                                <span class="c2-text-muted">
                                    Capacity: <?= $slot['capacity'] ?>
                                </span>
                                <span class="c2-badge c2-badge-<?= $available > 0 ? 'success' : 'secondary' ?>">
                                    <?= $available ?> left
                                </span>
                            </div>

                            <?php if ($available > 0): ?>
                                <a href="/<?= $moduleSlug ?>/book/<?= $slot['id'] ?>" 
                                   class="c2-btn c2-btn-primary w-full">
                                    Select This Slot
                                </a>
                            <?php else: ?>
                                <button class="c2-btn c2-btn-secondary w-full" disabled>
                                    Fully Booked
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>