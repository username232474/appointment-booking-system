<?php
/**
 * Status Badge Partial
 * Usage: require $modulePath . '/views/partials/status-badge.php';
 * Variables needed: $status (string)
 * 
 * Available statuses: pending, approved, rejected, completed, cancelled
 */

// Map status to display name and color
$statusMap = [
    'pending' => [
        'label' => 'Pending',
        'color' => 'warning',
        'icon' => '⏳'
    ],
    'approved' => [
        'label' => 'Approved',
        'color' => 'success',
        'icon' => '✓'
    ],
    'rejected' => [
        'label' => 'Rejected',
        'color' => 'error',
        'icon' => '✗'
    ],
    'completed' => [
        'label' => 'Completed',
        'color' => 'info',
        'icon' => '✔'
    ],
    'cancelled' => [
        'label' => 'Cancelled',
        'color' => 'secondary',
        'icon' => '✕'
    ]
];

// Get status info or use default
$statusInfo = $statusMap[$status] ?? [
    'label' => ucfirst($status),
    'color' => 'secondary',
    'icon' => '?'
];
?>

<span class="c2-badge c2-badge-<?= $statusInfo['color'] ?>">
    <?= $statusInfo['icon'] ?> <?= $statusInfo['label'] ?>
</span>