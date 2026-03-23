<?php
/**
 * Slot Card Partial
 * Usage: require $modulePath . '/views/partials/slot-card.php';
 * Variables needed: 
 *   - $slot (array with slot data)
 *   - $mode (string: 'user' or 'admin')
 */

$available = ($slot['capacity'] - ($slot['booked_count'] ?? 0));
$isAvailable = $available > 0 && $slot['is_active'];
$slotDate = date('l, F j, Y', strtotime($slot['slot_date']));
$startTime = substr($slot['start_time'], 0, 5);
$endTime = substr($slot['end_time'], 0, 5);
?>

<div class="c2-card slot-card">
    <div class="c2-card-header">
        <div class="flex justify-between items-center">
            <h3><?= $slotDate ?></h3>
            <?php if (!$slot['is_active']): ?>
                <span class="c2-badge c2-badge-secondary">Inactive</span>
            <?php endif; ?>
        </div>
        <p class="c2-text-muted"><?= $startTime ?> - <?= $endTime ?></p>
    </div>
    
    <div class="c2-card-body">
        <div class="flex justify-between items-center mb-4">
            <span class="c2-text-muted">
                Capacity: <?= $slot['capacity'] ?>
            </span>
            <span class="c2-badge c2-badge-<?= $isAvailable ? 'success' : 'secondary' ?>">
                <?= $available ?> spot<?= $available != 1 ? 's' : '' ?> left
            </span>
        </div>
        
        <?php if ($mode === 'admin'): ?>
            <!-- Admin Actions -->
            <div class="flex gap-2 mt-4">
                <a href="/<?= $moduleSlug ?>/admin/slots/edit/<?= $slot['id'] ?>" 
                   class="c2-btn c2-btn-sm c2-btn-secondary flex-1 text-center">
                    Edit
                </a>
                <form method="POST" 
                      action="/<?= $moduleSlug ?>/admin/slots/delete/<?= $slot['id'] ?>" 
                      class="flex-1">
                    <input type="hidden" name="csrf_token" 
                           value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="c2-btn c2-btn-sm c2-btn-danger w-full" 
                            onclick="return confirm('Delete this slot? This cannot be undone.')">
                        Delete
                    </button>
                </form>
            </div>
        <?php elseif ($mode === 'user'): ?>
            <!-- User Actions -->
            <?php if ($isAvailable): ?>
                <a href="/<?= $moduleSlug ?>/book/<?= $slot['id'] ?>" 
                   class="c2-btn c2-btn-primary w-full mt-4">
                    Book Now
                </a>
            <?php else: ?>
                <button class="c2-btn c2-btn-secondary w-full mt-4" disabled>
                    Fully Booked
                </button>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>