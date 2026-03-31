<div class="card" style="background: white; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
    <h2 style="margin-bottom: 1.5rem; color: #1f2937;">Edit Time Slot</h2>

    <!-- Edit Slot Form -->
    <div style="background: #f9fafb; padding: 1.5rem; border-radius: 0.5rem;">
        <h3 style="margin-bottom: 1rem; color: #374151;">Edit Slot Details</h3>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <input type="hidden" name="slot_id" value="<?= htmlspecialchars($editSlot['id']) ?>">
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #4b5563;">Date</label>
                    <input type="date" name="slot_date" value="<?= htmlspecialchars($editSlot['slot_date']) ?>" required
                           style="padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; font-size: 0.875rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #4b5563;">Start Time</label>
                    <input type="time" name="start_time" value="<?= htmlspecialchars($editSlot['start_time']) ?>" required
                           style="padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; font-size: 0.875rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #4b5563;">End Time</label>
                    <input type="time" name="end_time" value="<?= htmlspecialchars($editSlot['end_time']) ?>" required
                           style="padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; font-size: 0.875rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #4b5563;">Capacity</label>
                    <input type="number" name="capacity" value="<?= htmlspecialchars($editSlot['capacity']) ?>" min="1"
                           style="width: 80px; padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #4b5563;">
                        <input type="checkbox" name="is_active" value="1" <?= $editSlot['is_active'] ? 'checked' : '' ?>> Active
                    </label>
                </div>
                <button type="submit" name="update_slot"
                        style="background: #10b981; color: white; padding: 0.5rem 1rem; border: none; border-radius: 0.375rem; cursor: pointer; font-weight: 500;">
                    Update Slot
                </button>
                <a href="?module=appointments&page=admin_slots"
                   style="background: #6b7280; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 0.375rem; font-weight: 500; display: inline-block;">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>