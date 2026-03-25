<?php $isEdit = isset($slot) && $slot; ?>
<div class="c2-card">
    <div class="c2-card-header"><h2><?= $isEdit ? 'Edit Slot' : 'Create New Slot' ?></h2></div>
    <div class="c2-card-body">
        <form method="POST" action="<?= $isEdit ? '/' . $moduleSlug . '/admin/slots/edit/' . $slot['id'] : '/' . $moduleSlug . '/admin/slots/create' ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <div class="form-group mb-4"><label>Date</label><input type="date" name="slot_date" value="<?= htmlspecialchars($slot['slot_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="c2-input w-full" required></div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div><label>Start Time</label><input type="time" name="start_time" value="<?= htmlspecialchars($slot['start_time'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="c2-input w-full" required></div>
                <div><label>End Time</label><input type="time" name="end_time" value="<?= htmlspecialchars($slot['end_time'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="c2-input w-full" required></div>
            </div>
            <div class="mb-4"><label>Capacity</label><input type="number" name="capacity" min="1" value="<?= htmlspecialchars($slot['capacity'] ?? 1, ENT_QUOTES, 'UTF-8') ?>" class="c2-input w-full" required></div>
            <?php if ($isEdit): ?>
                <div class="mb-4"><label><input type="checkbox" name="is_active" value="1" <?= ($slot['is_active'] ?? 1) ? 'checked' : '' ?>> Active</label></div>
            <?php endif; ?>
            <div class="flex gap-2"><button type="submit" class="c2-btn c2-btn-primary"><?= $isEdit ? 'Update Slot' : 'Create Slot' ?></button><a href="/<?= $moduleSlug ?>/admin/slots" class="c2-btn c2-btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>