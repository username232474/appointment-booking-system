<?php declare(strict_types=1);
$isEdit = isset($slot['id']);
$title  = $isEdit ? 'Edit Slot' : 'Create Slot';
?>
<link rel="stylesheet" href="/<?= e($moduleSlug) ?>/assets/css/appointments.css">

<div class="appt-page">

<div class="appt-page-header mb-4">
    <h1 class="appt-page-title"><?= e($title) ?></h1>
    <a href="/<?= e($moduleSlug) ?>/admin/slots" class="c2-btn c2-btn-outline">← Back to Slots</a>
</div>

<?php if ($flash['error']): ?>
    <div class="c2-alert c2-alert-danger mb-3"><?= e($flash['error']) ?></div>
<?php endif; ?>

<div class="c2-card appt-form-card">
    <div class="c2-card-body">

        <?php if ($error): ?>
            <div class="c2-alert c2-alert-danger mb-3"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post"
              action="/<?= e($moduleSlug) ?>/admin/slots/<?= $isEdit ? e($slot['id']) . '/edit' : 'create' ?>">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken ?? '') ?>">

            <div class="appt-form-group">
                <label for="slot_date" class="appt-label">Date <span class="appt-required">*</span></label>
                <input type="date" id="slot_date" name="slot_date" class="c2-input"
                       value="<?= e($slot['slot_date'] ?? '') ?>" required>
            </div>

            <div class="appt-form-row">
                <div class="appt-form-group">
                    <label for="start_time" class="appt-label">Start Time <span class="appt-required">*</span></label>
                    <input type="time" id="start_time" name="start_time" class="c2-input"
                           value="<?= e($slot['start_time'] ?? '') ?>" required>
                </div>
                <div class="appt-form-group">
                    <label for="end_time" class="appt-label">End Time <span class="appt-required">*</span></label>
                    <input type="time" id="end_time" name="end_time" class="c2-input"
                           value="<?= e($slot['end_time'] ?? '') ?>" required>
                </div>
            </div>

            <div class="appt-form-group">
                <label for="capacity" class="appt-label">Capacity</label>
                <input type="number" id="capacity" name="capacity" class="c2-input appt-input-sm"
                       value="<?= e($slot['capacity'] ?? 1) ?>" min="1" max="100">
                <small class="appt-hint">Maximum number of bookings allowed for this slot.</small>
            </div>

            <div class="appt-form-group appt-checkbox-group">
                <label class="appt-checkbox-label">
                    <input type="checkbox" name="is_active" value="1"
                           <?= (isset($slot['is_active']) ? (int) $slot['is_active'] : 1) ? 'checked' : '' ?>>
                    Active (visible to users)
                </label>
            </div>

            <div class="appt-form-actions">
                <button type="submit" class="c2-btn c2-btn-primary">
                    <?= $isEdit ? 'Update Slot' : 'Create Slot' ?>
                </button>
                <a href="/<?= e($moduleSlug) ?>/admin/slots" class="c2-btn c2-btn-ghost">Cancel</a>
            </div>
        </form>

    </div>
</div>

</div><!-- /.appt-page -->
