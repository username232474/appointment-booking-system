<div class="c2-card">
    <div class="c2-card-header">
        <h2>Manage Bookings</h2>
    </div>
    
    <div class="c2-card-body">
        <?php if (isset($_GET['success'])): ?>
            <div class="c2-alert c2-alert-success mb-4">
                <?= htmlspecialchars($_GET['success'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (empty($bookings)): ?>
            <div class="c2-empty-state">No bookings found</div>
        <?php else: ?>
            <div class="c2-table-responsive">
                <table class="c2-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Customer</th>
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
                                    <strong><?= htmlspecialchars($booking['display_name'] ?? $booking['username'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <br>
                                    <small><?= htmlspecialchars($booking['email'], ENT_QUOTES, 'UTF-8') ?></small>
                                </td>
                                <td>
                                    <?php 
                                    $status = $booking['status'];
                                    require $modulePath . '/views/partials/status-badge.php';
                                    ?>
                                </td>
                                <td><?= htmlspecialchars($booking['note'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if ($booking['status'] == 'pending'): ?>
                                        <form method="POST" action="/<?= $moduleSlug ?>/admin/bookings/<?= $booking['id'] ?>/approve" class="d-inline">
                                            <input type="hidden" name="csrf_token" 
                                                   value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="c2-btn c2-btn-sm c2-btn-success">Approve</button>
                                        </form>
                                        
                                        <form method="POST" action="/<?= $moduleSlug ?>/admin/bookings/<?= $booking['id'] ?>/reject" class="d-inline">
                                            <input type="hidden" name="csrf_token" 
                                                   value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="c2-btn c2-btn-sm c2-btn-danger">Reject</button>
                                        </form>
                                    <?php elseif ($booking['status'] == 'approved'): ?>
                                        <form method="POST" action="/<?= $moduleSlug ?>/admin/bookings/<?= $booking['id'] ?>/complete" class="d-inline">
                                            <input type="hidden" name="csrf_token" 
                                                   value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="c2-btn c2-btn-sm c2-btn-info">Complete</button>
                                        </form>
                                        
                                        <form method="POST" action="/<?= $moduleSlug ?>/admin/bookings/<?= $booking['id'] ?>/cancel" class="d-inline">
                                            <input type="hidden" name="csrf_token" 
                                                   value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="c2-btn c2-btn-sm c2-btn-warning">Cancel</button>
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