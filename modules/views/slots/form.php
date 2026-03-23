<?php
$isEdit = isset($slot) && $slot;
$title = $isEdit ? 'Edit Slot' : 'Create New Slot';
$action = $isEdit 
    ? '/' . $moduleSlug . '/admin/slots/edit/' . $slot['id']
    : '/' . $moduleSlug . '/admin/slots/create';
?>

<div class="c2-card">
    <div class="c2-card-header">
        <h2><?= $title ?></h2>
    </div>
    
    <div class="c2-card-body">
        <?php if (!empty($errors)): ?>
            <div class="c2-alert c2-alert-error mb-4">
                <ul class="list-disc pl-4">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= $action ?>">
            <input type="hidden" name="csrf_token" 
                   value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <div class="mb-4">
                <label class="block mb-2 font-medium">Date</label>
                <input type="date" name="slot_date" 
                       value="<?= htmlspecialchars($slot['slot_date'] ?? $_POST['slot_date'] ?? date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>" 
                       class="c2-input w-full" required>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block mb-2 font-medium">Start Time</label>
                    <input type="time" name="start_time" 
                           value="<?= htmlspecialchars($slot['start_time'] ?? $_POST['start_time'] ?? '', ENT_QUOTES, 'UTF-8') ?>" 
                           class="c2-input w-full" required>
                </div>
                <div>
                    <label class="block mb-2 font-medium">End Time</label>
                    <input type="time" name="end_time" 
                           value="<?= htmlspecialchars($slot['end_time'] ?? $_POST['end_time'] ?? '', ENT_QUOTES, 'UTF-8') ?>" 
                           class="c2-input w-full" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-medium">Capacity (max bookings per slot)</label>
                <input type="number" name="capacity" min="1" 
                       value="<?= htmlspecialchars($slot['capacity'] ?? $_POST['capacity'] ?? 1, ENT_QUOTES, 'UTF-8') ?>" 
                       class="c2-input w-full" required>
            </div>

            <?php if ($isEdit): ?>
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" 
                               <?= ($slot['is_active'] ?? 1) ? 'checked' : '' ?> class="mr-2">
                        <span>Active (visible to users)</span>
                    </label>
                </div>
            <?php endif; ?>

            <div class="flex gap-2">
                <button type="submit" class="c2-btn c2-btn-primary">
                    <?= $isEdit ? 'Update Slot' : 'Create Slot' ?>
                </button>
                <a href="/<?= $moduleSlug ?>/admin/slots" class="c2-btn c2-btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>