<div class="card">
    <h2>Confirm Booking</h2>
    <p><strong>Date:</strong> <?= date('l, F j, Y', strtotime($slot['slot_date'])) ?></p>
    <p><strong>Time:</strong> <?= substr($slot['start_time'], 0, 5) ?> - <?= substr($slot['end_time'], 0, 5) ?></p>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        <div class="form-group">
            <label>Additional Notes (Optional)</label>
            <textarea name="note" rows="3" placeholder="Any special requests..."></textarea>
        </div>
        <div class="flex">
            <button type="submit" class="btn btn-success">Confirm Booking</button>
            <a href="?module=appointments&page=book" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>