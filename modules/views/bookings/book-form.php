<div class="c2-card" style="max-width: 500px; margin: 0 auto;">
    <div class="c2-card-header">
        <h2>Confirm Booking</h2>
    </div>
    
    <div class="c2-card-body">
        <div class="mb-4 p-4 bg-gray-50 rounded">
            <p><strong>Date:</strong> <?= date('l, F j, Y', strtotime($slot['slot_date'])) ?></p>
            <p><strong>Time:</strong> <?= substr($slot['start_time'], 0, 5) ?> - <?= substr($slot['end_time'], 0, 5) ?></p>
            <p><strong>Available spots:</strong> <?= $slot['capacity'] - $slot['booked_count'] ?> of <?= $slot['capacity'] ?></p>
        </div>

        <form method="POST">
            <input type="hidden" name="csrf_token" 
                   value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <div class="mb-4">
                <label class="block mb-2 font-medium">Additional Notes (Optional)</label>
                <textarea name="note" rows="3" 
                          class="c2-input w-full" 
                          placeholder="Any special requests or information..."></textarea>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="c2-btn c2-btn-primary flex-1">
                    Confirm Booking
                </button>
                <a href="/<?= $moduleSlug ?>/book" class="c2-btn c2-btn-secondary">
                    Back
                </a>
            </div>
        </form>
    </div>
</div>