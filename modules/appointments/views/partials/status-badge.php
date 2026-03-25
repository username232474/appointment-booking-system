<?php
$statusMap = [
    'pending' => ['label' => 'Pending', 'color' => 'warning'],
    'approved' => ['label' => 'Approved', 'color' => 'success'],
    'rejected' => ['label' => 'Rejected', 'color' => 'error'],
    'completed' => ['label' => 'Completed', 'color' => 'info'],
    'cancelled' => ['label' => 'Cancelled', 'color' => 'secondary']
];
$info = $statusMap[$status] ?? ['label' => ucfirst($status), 'color' => 'secondary'];
?>
<span class="status-badge status-<?= $info['color'] ?>"><?= $info['label'] ?></span>