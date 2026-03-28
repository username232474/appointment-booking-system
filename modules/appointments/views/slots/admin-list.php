<?php
// ============================================
// DISPLAY MESSAGES (Success, Error, Warning)
// ============================================

// Success message - Slot created
if (isset($_GET['created'])): ?>
    <div class="alert-success" style="background: #d1fae5; color: #065f46; padding: 1rem 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border-left: 4px solid #10b981;">
        <strong>✓ Success!</strong> Slot created successfully!
    </div>
<?php endif; ?>

// Success message - Slot updated
<?php if (isset($_GET['updated'])): ?>
    <div class="alert-success" style="background: #d1fae5; color: #065f46; padding: 1rem 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border-left: 4px solid #10b981;">
        <strong>✓ Success!</strong> Slot updated successfully!
    </div>
<?php endif; ?>

// Success message - Slot deleted
<?php if (isset($_GET['deleted'])): ?>
    <div class="alert-success" style="background: #d1fae5; color: #065f46; padding: 1rem 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border-left: 4px solid #10b981;">
        <strong>✓ Success!</strong> Slot deleted successfully!
    </div>
<?php endif; ?>

// ERROR MESSAGE - This is what you need for duplicate slots
<?php if (isset($_GET['error'])): ?>
    <div class="alert-error" style="background: #fee2e2; color: #991b1b; padding: 1rem 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border-left: 4px solid #ef4444;">
        <strong>⚠ Cannot Create Slot</strong><br>
        <?= htmlspecialchars($_GET['error']) ?>
    </div>
<?php endif; ?>

// Warning message - Slot deactivated
<?php if (isset($_GET['warning'])): ?>
    <div class="alert-warning" style="background: #fef3c7; color: #92400e; padding: 1rem 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border-left: 4px solid #f59e0b;">
        <strong>⚠ Warning</strong><br>
        <?= htmlspecialchars($_GET['warning']) ?>
    </div>
<?php endif; ?>

<div class="card" style="background: white; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
    <h2 style="margin-bottom: 1.5rem; color: #1f2937;">Manage Time Slots</h2>
    
    <!-- Create New Slot Form -->
    <div style="background: #f9fafb; padding: 1.5rem; border-radius: 0.5rem; margin-bottom: 2rem;">
        <h3 style="margin-bottom: 1rem; color: #374151;">Create New Slot</h3>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #4b5563;">Date</label>
                    <input type="date" name="slot_date" required 
                           style="padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; font-size: 0.875rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #4b5563;">Start Time</label>
                    <input type="time" name="start_time" required 
                           style="padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; font-size: 0.875rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #4b5563;">End Time</label>
                    <input type="time" name="end_time" required 
                           style="padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; font-size: 0.875rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #4b5563;">Capacity</label>
                    <input type="number" name="capacity" value="1" min="1" 
                           style="width: 80px; padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
                </div>
                <button type="submit" name="create_slot" 
                        style="background: #10b981; color: white; padding: 0.5rem 1rem; border: none; border-radius: 0.375rem; cursor: pointer; font-weight: 500;">
                    Create Slot
                </button>
            </div>
        </form>
    </div>
    
    <!-- Slots List -->
    <?php if (empty($slots)): ?>
        <div style="text-align: center; padding: 2rem; color: #6b7280;">
            <p>No slots created yet. Create your first slot above!</p>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1rem;">
            <?php foreach ($slots as $slot): ?>
                <div style="border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 1rem; background: white; transition: box-shadow 0.2s;">
                    <h3 style="margin-bottom: 0.5rem; font-size: 1rem; font-weight: 600; color: #1f2937;">
                        <?= date('l, F j, Y', strtotime($slot['slot_date'])) ?>
                    </h3>
                    <p style="margin-bottom: 0.5rem; font-size: 1.125rem; font-weight: 500; color: #3b82f6;">
                        <?= substr($slot['start_time'], 0, 5) ?> - <?= substr($slot['end_time'], 0, 5) ?>
                    </p>
                    <p style="margin-bottom: 0.25rem; color: #6b7280;">Capacity: <?= $slot['capacity'] ?> person(s)</p>
                    <p style="margin-bottom: 0.75rem;">
                        Status: 
                        <?php if ($slot['is_active']): ?>
                            <span style="background: #d1fae5; color: #065f46; padding: 0.25rem 0.5rem; border-radius: 9999px; font-size: 0.75rem;">Active</span>
                        <?php else: ?>
                            <span style="background: #f3f4f6; color: #6b7280; padding: 0.25rem 0.5rem; border-radius: 9999px; font-size: 0.75rem;">Inactive</span>
                        <?php endif; ?>
                    </p>
                    
                    <div style="display: flex; gap: 0.5rem; margin-top: 0.75rem;">
                        <a href="?module=appointments&page=admin_slots&edit=<?= $slot['id'] ?>" 
                           style="background: #3b82f6; color: white; padding: 0.5rem 0.75rem; text-decoration: none; border-radius: 0.375rem; text-align: center; flex: 1; font-size: 0.875rem;">
                            Edit
                        </a>
                        <form method="POST" style="flex: 1;">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                            <input type="hidden" name="slot_id" value="<?= $slot['id'] ?>">
                            <button type="submit" name="delete_slot" 
                                    style="background: #ef4444; color: white; padding: 0.5rem 0.75rem; border: none; border-radius: 0.375rem; cursor: pointer; width: 100%; font-size: 0.875rem;"
                                    onclick="return confirm('Delete this slot? All associated bookings will also be deleted.')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <div style="margin-top: 1.5rem;">
        <a href="?module=appointments&page=home" 
           style="background: #6b7280; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 0.375rem; display: inline-block; font-size: 0.875rem;">
            ← Back to Home
        </a>
    </div>
</div>