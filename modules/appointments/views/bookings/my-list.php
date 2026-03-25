<div class="card">
    <h2>My Appointments</h2>
    <?php if (isset($_GET['success'])): ?>
        <div class="alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
    <?php endif; ?>
    <?php if (empty($bookings)): ?>
        <p>You haven't booked any appointments yet.</p>
        <a href="?module=appointments&page=book" class="btn">Book an Appointment</a>
    <?php else: ?>
        <div class="table-responsive">
            <table style="width: 100%;">
                <thead>
                    <tr><th>Date</th><th>Time</th><th>Status</th><th>Notes</th><th></th>                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?= date('M j, Y', strtotime($booking['slot_date'])) ?>                      
                        <td><?= substr($booking['start_time'], 0, 5) ?> - <?= substr($booking['end_time'], 0, 5) ?>                      
                        <td><span class="status-badge status-<?= $booking['status'] ?>"><?= ucfirst($booking['status']) ?></span>                      
                        <td><?= htmlspecialchars($booking['note'] ?? '-') ?>                      
                        <td>
                            <?php if (in_array($booking['status'], ['pending', 'approved'])): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                    <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                    <button type="submit" name="cancel_booking" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this appointment?')">Cancel</button>
                                </form>
                            <?php endif; ?>
                        
                    <?php endforeach; ?>
                </tbody>
        </div>
    <?php endif; ?>
    <div class="mt-4"><a href="?module=appointments&page=home" class="btn btn-secondary">Back to Home</a></div>
</div>