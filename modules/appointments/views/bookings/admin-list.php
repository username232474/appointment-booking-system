<?php
// Display success message
if (isset($_GET['success'])): ?>
    <div style="background: #d1fae5; color: #065f46; padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1rem;">
        ✓ <?= htmlspecialchars($_GET['success']) ?>
    </div>
<?php endif; ?>

<?php
// Display error message
if (isset($_GET['error'])): ?>
    <div style="background: #fee2e2; color: #991b1b; padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1rem;">
        ⚠ <?= htmlspecialchars($_GET['error']) ?>
    </div>
<?php endif; ?>

<div class="card">
    <h2>Manage Bookings</h2>
    
    <!-- Filter Form -->
    <div style="background: #f9fafb; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
        <form method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
            <input type="hidden" name="module" value="appointments">
            <input type="hidden" name="page" value="admin_bookings">
            <input type="hidden" name="page_num" value="1">
            
            <div>
                <label style="display: block; margin-bottom: 0.25rem;">Filter by Status</label>
                <select name="status" style="padding: 0.5rem; border: 1px solid #ccc; border-radius: 0.25rem;">
                    <option value="">All Statuses</option>
                    <option value="pending" <?= ($_GET['status'] ?? '') == 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="approved" <?= ($_GET['status'] ?? '') == 'approved' ? 'selected' : '' ?>>Approved</option>
                    <option value="rejected" <?= ($_GET['status'] ?? '') == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    <option value="completed" <?= ($_GET['status'] ?? '') == 'completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="cancelled" <?= ($_GET['status'] ?? '') == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </div>
            
            <div>
                <label style="display: block; margin-bottom: 0.25rem;">Filter by Date</label>
                <input type="date" name="date" value="<?= htmlspecialchars($_GET['date'] ?? '') ?>" style="padding: 0.5rem; border: 1px solid #ccc; border-radius: 0.25rem;">
            </div>
            
            <div>
                <button type="submit" style="background: #3b82f6; color: white; padding: 0.5rem 1rem; border: none; border-radius: 0.25rem; cursor: pointer;">Filter</button>
                <a href="?module=appointments&page=admin_bookings" style="background: #6b7280; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 0.25rem; display: inline-block;">Clear</a>
            </div>
        </form>
    </div>
    
    <!-- Bookings Table -->
    <?php if (empty($bookings)): ?>
        <div style="text-align: center; padding: 2rem; background: #f9fafb; border-radius: 0.5rem;">
            <p>No bookings found.</p>
        </div>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                        <th style="padding: 0.75rem; text-align: left;">Date</th>
                        <th style="padding: 0.75rem; text-align: left;">Time</th>
                        <th style="padding: 0.75rem; text-align: left;">Customer</th>
                        <th style="padding: 0.75rem; text-align: left;">Slot Info</th>
                        <th style="padding: 0.75rem; text-align: left;">Status</th>
                        <th style="padding: 0.75rem; text-align: left;">Notes</th>
                        <th style="padding: 0.75rem; text-align: left;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <?php
                        $statusColors = [
                            'pending' => '#f59e0b',
                            'approved' => '#10b981',
                            'rejected' => '#ef4444',
                            'completed' => '#3b82f6',
                            'cancelled' => '#6b7280'
                        ];
                        $color = $statusColors[$booking['status']] ?? '#6b7280';
                        $isFull = ($booking['approved_count'] >= $booking['capacity']);
                        ?>
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 0.75rem;"><?= date('M j, Y', strtotime($booking['slot_date'])) ?></td>
                            <td style="padding: 0.75rem;"><?= substr($booking['start_time'], 0, 5) ?> - <?= substr($booking['end_time'], 0, 5) ?></td>
                            <td style="padding: 0.75rem;">
                                <strong><?= htmlspecialchars($booking['display_name'] ?? $booking['username']) ?></strong>
                                <br>
                                <small style="color: #6b7280;"><?= htmlspecialchars($booking['username']) ?></small>
                            </td>
                            <td style="padding: 0.75rem;">
                                Capacity: <?= htmlspecialchars($booking['capacity']) ?><br>
                                Approved: <?= htmlspecialchars($booking['approved_count']) ?>
                                <?php if ($isFull): ?>
                                    <span style="background: #ef4444; color: white; padding: 0.2rem 0.4rem; border-radius: 9999px; font-size: 0.7rem; display: inline-block; margin-top: 0.25rem;">Full</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 0.75rem;">
                                <span style="background: <?= $color ?>; color: white; padding: 0.25rem 0.5rem; border-radius: 9999px; font-size: 0.75rem;">
                                    <?= ucfirst($booking['status']) ?>
                                </span>
                            </td>
                            <td style="padding: 0.75rem;"><?= htmlspecialchars($booking['note'] ?? '-') ?></td>
                            <td style="padding: 0.75rem;">
                                <?php if ($booking['status'] === 'pending'): ?>
                                    <?php if ($isFull): ?>
                                        <span style="background: #9ca3af; color: white; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem;">Slot Full</span>
                                    <?php else: ?>
                                        <form method="POST" style="display: inline-block;">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                            <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                            <button type="submit" name="action" value="approve" 
                                                    style="background: #10b981; color: white; padding: 0.25rem 0.5rem; border: none; border-radius: 0.25rem; cursor: pointer; margin-right: 0.25rem;">
                                                Approve
                                            </button>
                                        </form>
                                        <form method="POST" style="display: inline-block;">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                            <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                            <button type="submit" name="action" value="reject" 
                                                    style="background: #ef4444; color: white; padding: 0.25rem 0.5rem; border: none; border-radius: 0.25rem; cursor: pointer;">
                                                Reject
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                <?php elseif ($booking['status'] === 'approved'): ?>
                                    <form method="POST" style="display: inline-block;">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                        <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                        <button type="submit" name="action" value="complete" 
                                                style="background: #3b82f6; color: white; padding: 0.25rem 0.5rem; border: none; border-radius: 0.25rem; cursor: pointer;">
                                            Complete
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
    
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div style="margin-top: 1.5rem; display: flex; justify-content: center; align-items: center; gap: 1rem;">
        <?php if ($page > 1): ?>
            <a href="?module=appointments&page=admin_bookings&status=<?= urlencode($statusFilter) ?>&date=<?= urlencode($dateFilter) ?>&page_num=<?= $page - 1 ?>" 
               style="background: #e5e7eb; color: #374151; padding: 0.5rem 1rem; text-decoration: none; border-radius: 0.375rem;">Previous</a>
        <?php endif; ?>
        
        <span style="color: #6b7280;">
            Page <?= $page ?> of <?= $totalPages ?> (<?= $totalBookings ?> total bookings)
        </span>
        
        <?php if ($page < $totalPages): ?>
            <a href="?module=appointments&page=admin_bookings&status=<?= urlencode($statusFilter) ?>&date=<?= urlencode($dateFilter) ?>&page_num=<?= $page + 1 ?>" 
               style="background: #e5e7eb; color: #374151; padding: 0.5rem 1rem; text-decoration: none; border-radius: 0.375rem;">Next</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    
    <div style="margin-top: 1.5rem;">
        <a href="?module=appointments&page=home" style="background: #6b7280; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 0.375rem; display: inline-block;">Back to Home</a>
    </div>
</div>