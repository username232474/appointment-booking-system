<?php if (isset($_GET['msg'])): ?>
    <div style="background: #fef3c7; color: #92400e; padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1rem; border: 1px solid #fcd34d;">
        🔍 Debug: <?= htmlspecialchars($_GET['msg']) ?>
    </div>
<?php endif; ?>

<div class="card">
    <h2>Manage Time Slots</h2>
    
    <?php if (isset($_GET['created'])): ?>
        <div style="background: #d1fae5; color: #065f46; padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1rem;">
            ✓ Slot created successfully!
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['deleted'])): ?>
        <div style="background: #d1fae5; color: #065f46; padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1rem;">
            ✓ Slot deleted successfully!
        </div>
    <?php endif; ?>
    
    <!-- TEST MESSAGE - If you see this, the page loaded -->
    <div style="background: #e0f2fe; padding: 0.5rem; margin-bottom: 1rem; border-radius: 0.25rem;">
         Admin Slots Page Loaded at <?= date('H:i:s') ?>
    </div>
    
    <!-- Create New Slot Form -->
    <div style="background: #f9fafb; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
        <h3>Create New Slot</h3>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
                <div>
                    <label>Date</label>
                    <input type="date" name="slot_date" required style="padding: 0.5rem; border: 1px solid #ccc; border-radius: 0.25rem;">
                </div>
                <div>
                    <label>Start Time</label>
                    <input type="time" name="start_time" required style="padding: 0.5rem; border: 1px solid #ccc; border-radius: 0.25rem;">
                </div>
                <div>
                    <label>End Time</label>
                    <input type="time" name="end_time" required style="padding: 0.5rem; border: 1px solid #ccc; border-radius: 0.25rem;">
                </div>
                <div>
                    <label>Capacity</label>
                    <input type="number" name="capacity" value="1" min="1" style="width: 80px; padding: 0.5rem; border: 1px solid #ccc; border-radius: 0.25rem;">
                </div>
                <button type="submit" name="create_slot" style="background: #10b981; color: white; padding: 0.5rem 1rem; border: none; border-radius: 0.25rem; cursor: pointer;">Create Slot</button>
            </div>
        </form>
    </div>
    
    <!-- Slots List -->
    <?php if (empty($slots)): ?>
        <p>No slots created yet. Create your first slot above!</p>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem;">
            <?php foreach ($slots as $slot): ?>
                <div style="border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 1rem; background: white;">
                    <h3><?= date('l, F j, Y', strtotime($slot['slot_date'])) ?></h3>
                    <p><strong><?= substr($slot['start_time'], 0, 5) ?> - <?= substr($slot['end_time'], 0, 5) ?></strong></p>
                    <p>Capacity: <?= $slot['capacity'] ?> person(s)</p>
                    <p>Status: <?= $slot['is_active'] ? 'Active' : 'Inactive' ?></p>
                    
                    <!-- DELETE FORM -->
                    <form method="POST" style="margin-top: 1rem;">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        <input type="hidden" name="slot_id" value="<?= $slot['id'] ?>">
                        <button type="submit" name="delete_slot" 
                                style="background: #ef4444; color: white; padding: 0.5rem 1rem; border: none; border-radius: 0.375rem; cursor: pointer; width: 100%;"
                                onclick="return confirm('Delete this slot?')">
                            Delete Slot
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <div style="margin-top: 1.5rem;">
        <a href="?module=appointments&page=home" style="background: #6b7280; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 0.375rem;">Back to Home</a>
    </div>
</div>