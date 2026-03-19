<?php declare(strict_types=1); ?>
<tr>
    <td><?= e($slot['slot_date']) ?></td>
    <td><?= e(substr($slot['start_time'], 0, 5)) ?></td>
    <td><?= e(substr($slot['end_time'], 0, 5)) ?></td>
    <td><?= e($slot['capacity']) ?></td>
    <td><?= e($slot['approved_count'] ?? 0) ?></td>
    <td>
        <?php if ((int) $slot['is_active']): ?>
            <span class="appt-badge appt-badge-approved">Active</span>
        <?php else: ?>
            <span class="appt-badge appt-badge-cancelled">Inactive</span>
        <?php endif; ?>
    </td>
    <td class="appt-actions">
        <a href="/<?= e($moduleSlug) ?>/admin/slots/<?= e($slot['id']) ?>/edit"
           class="c2-btn c2-btn-sm c2-btn-outline">Edit</a>
        <?php if ((int) $slot['is_active']): ?>
        <form method="post"
              action="/<?= e($moduleSlug) ?>/admin/slots/<?= e($slot['id']) ?>/deactivate"
              class="appt-inline-form"
              onsubmit="return confirm('Deactivate this slot?')">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken ?? '') ?>">
            <button type="submit" class="c2-btn c2-btn-sm c2-btn-danger">Deactivate</button>
        </form>
        <?php endif; ?>
    </td>
</tr>
