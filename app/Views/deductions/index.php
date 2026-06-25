<?php
$pageTitle = 'Deduction History';
use App\Helpers\Url;
?>
<div class="page-header reveal">
    <h1>Deduction History</h1>
    <p class="page-subtitle"><a href="<?= Url::to('inventory') ?>">&larr; Back to inventory</a></p>
</div>

<div class="card reveal">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty Deducted</th>
                    <th>Reason</th>
                    <th>Deducted By</th>
                    <th>Date</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deductions as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d['item_name']) ?></td>
                    <td><?= number_format((float)$d['quantity_deducted'], 2) ?> <?= htmlspecialchars($d['unit']) ?></td>
                    <td><span class="badge badge-role"><?= htmlspecialchars($d['reason']) ?></span></td>
                    <td><?= htmlspecialchars($d['deducted_by_name'] ?? '—') ?></td>
                    <td><?= date('M j, Y g:i A', strtotime($d['deducted_at'])) ?></td>
                    <td><?= htmlspecialchars($d['notes'] ?? '') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
