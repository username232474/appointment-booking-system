<?php declare(strict_types=1); ?>
<link rel="stylesheet" href="/<?= e($moduleSlug) ?>/assets/css/appointments.css">

<div class="appt-page">

<div class="appt-page-header mb-4">
    <h1 class="appt-page-title">Manage Bookings</h1>
</div>

<?php if ($flash['error']): ?>
    <div class="c2-alert c2-alert-danger mb-3"><?= e($flash['error']) ?></div>
<?php endif; ?>
<?php if ($flash['success']): ?>
    <div class="c2-alert c2-alert-success mb-3"><?= e($flash['success']) ?></div>
<?php endif; ?>

<!-- Filters -->
<div class="c2-card mb-4">
    <div class="c2-card-body">
        <form method="get" action="/<?= e($moduleSlug) ?>/admin/appointments" class="appt-filter-form">
            <label for="date" class="appt-filter-label">Date:</label>
            <input type="date" id="date" name="date" class="c2-input"
                   value="<?= e($filterDate) ?>">

            <label for="status" class="appt-filter-label">Status:</label>
            <select id="status" name="status" class="c2-input appt-select">
                <option value="">All</option>
                <?php foreach ($validStatuses as $s): ?>
                <option value="<?= e($s) ?>" <?= $filterStatus === $s ? 'selected' : '' ?>>
                    <?= e(ucfirst($s)) ?>
                </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="c2-btn c2-btn-outline">Filter</button>
            <?php if ($filterDate !== '' || $filterStatus !== ''): ?>
                <a href="/<?= e($moduleSlug) ?>/admin/appointments" class="c2-btn c2-btn-ghost">Clear</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="c2-card">
    <div class="c2-card-body p-0">
        <?php if (empty($bookings)): ?>
            <div class="appt-empty-state p-4">
                <p>No bookings found<?= ($filterDate || $filterStatus) ? ' for the selected filters' : '' ?>.</p>
            </div>
        <?php else: ?>
        <table class="c2-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Note</th>
                    <th>Approved By</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                <tr>
                    <td>
                        <div><?= e($b['user_name']) ?></div>
                        <small class="appt-muted"><?= e($b['user_email']) ?></small>
                    </td>
                    <td><?= e($b['slot_date']) ?></td>
                    <td><?= e(substr($b['start_time'], 0, 5)) ?> – <?= e(substr($b['end_time'], 0, 5)) ?></td>
                    <td><span class="appt-badge appt-badge-<?= e($b['status']) ?>"><?= e(ucfirst($b['status'])) ?></span></td>
                    <td><?= $b['note'] ? e($b['note']) : '<span class="appt-muted">—</span>' ?></td>
                    <td><?= $b['approver_name'] ? e($b['approver_name']) : '<span class="appt-muted">—</span>' ?></td>
                    <td class="appt-actions">
                        <?php if ($b['status'] === 'pending'): ?>
                            <?php if ($auth->isSuperAdmin() || $auth->hasPermission('appointments.approve')): ?>
                            <form method="post" action="/<?= e($moduleSlug) ?>/admin/appointments/<?= e($b['id']) ?>/approve" class="appt-inline-form">
                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken ?? '') ?>">
                                <button type="submit" class="c2-btn c2-btn-sm c2-btn-success">Approve</button>
                            </form>
                            <form method="post" action="/<?= e($moduleSlug) ?>/admin/appointments/<?= e($b['id']) ?>/reject" class="appt-inline-form"
                                  onsubmit="return confirm('Reject this booking?')">
                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken ?? '') ?>">
                                <button type="submit" class="c2-btn c2-btn-sm c2-btn-danger">Reject</button>
                            </form>
                            <form method="post" action="/<?= e($moduleSlug) ?>/admin/appointments/<?= e($b['id']) ?>/cancel" class="appt-inline-form"
                                  onsubmit="return confirm('Cancel this booking?')">
                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken ?? '') ?>">
                                <button type="submit" class="c2-btn c2-btn-sm c2-btn-outline">Cancel</button>
                            </form>
                            <?php endif; ?>

                        <?php elseif ($b['status'] === 'approved'): ?>
                            <?php if ($auth->isSuperAdmin() || $auth->hasPermission('appointments.mark_completed')): ?>
                            <form method="post" action="/<?= e($moduleSlug) ?>/admin/appointments/<?= e($b['id']) ?>/complete" class="appt-inline-form">
                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken ?? '') ?>">
                                <button type="submit" class="c2-btn c2-btn-sm c2-btn-primary">Complete</button>
                            </form>
                            <?php endif; ?>
                            <?php if ($auth->isSuperAdmin() || $auth->hasPermission('appointments.approve')): ?>
                            <form method="post" action="/<?= e($moduleSlug) ?>/admin/appointments/<?= e($b['id']) ?>/cancel" class="appt-inline-form"
                                  onsubmit="return confirm('Cancel this booking?')">
                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken ?? '') ?>">
                                <button type="submit" class="c2-btn c2-btn-sm c2-btn-outline">Cancel</button>
                            </form>
                            <?php endif; ?>

                        <?php else: ?>
                            <span class="appt-muted">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="appt-pagination">
            <?php
            $qs = http_build_query(array_filter(['date' => $filterDate, 'status' => $filterStatus]));
            $qs = $qs ? '&' . $qs : '';
            for ($p = 1; $p <= $totalPages; $p++):
            ?>
                <?php if ($p === $page): ?>
                    <span class="appt-page-btn appt-page-btn-active"><?= e($p) ?></span>
                <?php else: ?>
                    <a href="?page=<?= e($p) ?><?= $qs ?>" class="appt-page-btn"><?= e($p) ?></a>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
        <?php endif; ?>

        <?php endif; ?>
    </div>
</div>

</div><!-- /.appt-page -->
