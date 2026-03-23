<div class="c2-card">
    <div class="c2-card-header">
        <h2>My Appointments</h2>
    </div>
    
    <div class="c2-card-body">
        <?php if (isset($_GET['success'])): ?>
            <div class="c2-alert c2-alert-success mb-4">
                <?= htmlspecialchars($_GET['success'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="c2-alert c2-alert-error mb-4">
                <?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (empty($bookings)): ?>
            <div class="c2-empty-state">
                <p>You haven't booked any appointments yet.</p>
                <a href="/<?= $moduleSlug ?>/book" class="c2-btn c2-btn-primary mt-4">
                    Book an Appointment
                </a>
            </div>
        <?php else: ?>
            <div class="c2-table-responsive">
                <table class="c2-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?= date('M j, Y', strtotime($booking['slot_date'])) ?></td>
                                <td>
                                    <?= substr($booking['start_time'], 0, 5) ?> - 
                                    <?= substr($booking['end_time'], 0, 5) ?>
                                </td>
                                <td>
                                    <?php 
                                    $status = $booking['status'];
                                    require $modulePath . '/views/partials/status-badge.php';
                                    ?>
                                </td>
                                <td><?= htmlspecialchars($booking['note'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if (in_array($booking['status'], ['pending', 'approved'])): ?>
                                        <form method="POST" 
                                              action="/<?= $moduleSlug ?>/cancel/<?= $booking['id'] ?>" 
                                              class="d-inline" 
                                              onsubmit="return confirm('Cancel this appointment?')">
                                            <input type="hidden" name="csrf_token" 
                                                   value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="c2-btn c2-btn-sm c2-btn-danger">
                                                Cancel
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>