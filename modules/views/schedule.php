<?php
$prevDate = date('Y-m-d', strtotime($date . ' -1 day'));
$nextDate = date('Y-m-d', strtotime($date . ' +1 day'));
?>

<div class="c2-card">
    <div class="c2-card-header">
        <div class="flex justify-between items-center">
            <h2>Daily Schedule: <?= date('l, F j, Y', strtotime($date)) ?></h2>
            <div class="flex gap-2">
                <a href="/<?= $moduleSlug ?>/admin/schedule?date=<?= $prevDate ?>" 
                   class="c2-btn c2-btn-sm">&larr; Previous</a>
                <a href="/<?= $moduleSlug ?>/admin/schedule?date=<?= date('Y-m-d') ?>" 
                   class="c2-btn c2-btn-sm">Today</a>
                <a href="/<?= $moduleSlug ?>/admin/schedule?date=<?= $nextDate ?>" 
                   class="c2-btn c2-btn-sm">Next &rarr;</a>
            </div>
        </div>
    </div>
    
    <div class="c2-card-body">
        <?php if (empty($slots)): ?>
            <div class="c2-empty-state">
                <p>No slots scheduled for this date.</p>
                <a href="/<?= $moduleSlug ?>/admin/slots/create" class="c2-btn c2-btn-primary mt-4">
                    Create Slots
                </a>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($slots as $slot): ?>
                    <div class="c2-card">
                        <div class="c2-card-header">
                            <div class="flex justify-between items-center">
                                <h3>
                                    <?= substr($slot['start_time'], 0, 5) ?> - 
                                    <?= substr($slot['end_time'], 0, 5) ?>
                                </h3>
                                <span class="c2-badge c2-badge-<?= $slot['is_active'] ? 'success' : 'secondary' ?>">
                                    <?= $slot['is_active'] ? 'Active' : 'Inactive' ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="c2-card-body">
                            <div class="flex gap-4 mb-3">
                                <span class="c2-badge c2-badge-info">
                                    Capacity: <?= $slot['capacity'] ?>
                                </span>
                                <span class="c2-badge c2-badge-success">
                                    Approved: <?= $slot['approved_count'] ?? 0 ?>
                                </span>
                                <span class="c2-badge c2-badge-warning">
                                    Pending: <?= $slot['pending_count'] ?? 0 ?>
                                </span>
                            </div>
                            
                            <?php if (!empty($slot['booking_details'])): ?>
                                <div class="bg-gray-50 p-3 rounded">
                                    <strong>Bookings:</strong>
                                    <pre class="mt-2 text-sm whitespace-pre-wrap"><?= htmlspecialchars($slot['booking_details'], ENT_QUOTES, 'UTF-8') ?></pre>
                                </div>
                            <?php else: ?>
                                <p class="c2-text-muted">No bookings for this slot</p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>