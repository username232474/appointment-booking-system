<?php declare(strict_types=1); ?>
<link rel="stylesheet" href="/<?= e($moduleSlug) ?>/assets/css/appointments.css">

<div class="appt-page">

<div class="appt-page-header mb-4">
    <h1 class="appt-page-title">Confirm Booking</h1>
    <a href="/<?= e($moduleSlug) ?>/book" class="c2-btn c2-btn-outline">← Back to Slots</a>
</div>

<?php if ($flash['error']): ?>
    <div class="c2-alert c2-alert-danger mb-3"><?= e($flash['error']) ?></div>
<?php endif; ?>

<div class="c2-card appt-form-card">
    <div class="c2-card-body">

        <!-- Slot summary -->
        <div class="appt-slot-summary mb-4">
            <div class="appt-slot-summary-row">
                <span class="appt-slot-summary-label">Date:</span>
                <span class="appt-slot-summary-value"><?= e($slot['slot_date']) ?></span>
            </div>
            <div class="appt-slot-summary-row">
                <span class="appt-slot-summary-label">Time:</span>
                <span class="appt-slot-summary-value">
                    <?= e(substr($slot['start_time'], 0, 5)) ?> – <?= e(substr($slot['end_time'], 0, 5)) ?>
                </span>
            </div>
            <div class="appt-slot-summary-row">
                <span class="appt-slot-summary-label">Availability:</span>
                <span class="appt-slot-summary-value"><?= e($availability) ?> spot(s) remaining</span>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="c2-alert c2-alert-danger mb-3"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="/<?= e($moduleSlug) ?>/book/<?= e($slot['id']) ?>">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken ?? '') ?>">

            <div class="appt-form-group">
                <label for="note" class="appt-label">Note (optional)</label>
                <textarea id="note" name="note" class="c2-input appt-textarea" rows="3"
                          placeholder="Any additional information for the administrator..."><?= e($_POST['note'] ?? '') ?></textarea>
            </div>

            <div class="appt-form-actions">
                <button type="submit" class="c2-btn c2-btn-primary">Confirm Booking</button>
                <a href="/<?= e($moduleSlug) ?>/book" class="c2-btn c2-btn-ghost">Cancel</a>
            </div>
        </form>

    </div>
</div>

</div><!-- /.appt-page -->
