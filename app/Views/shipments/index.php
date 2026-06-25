<?php
$pageTitle = 'Shipment History';
use App\Helpers\Url;
?>
<div class="page-header reveal">
    <h1>Shipment History</h1>
    <p class="page-subtitle"><a href="<?= Url::to('inventory') ?>">&larr; Back to inventory</a></p>
</div>

<div class="card reveal">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty Added</th>
                    <th>Expiration</th>
                    <th>Logged By</th>
                    <th>Date</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($shipments as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['item_name']) ?></td>
                    <td><?= number_format((float)$s['quantity_added'], 2) ?> <?= htmlspecialchars($s['unit']) ?></td>
                    <td><?= date('M j, Y', strtotime($s['expiration_date'])) ?></td>
                    <td><?= htmlspecialchars($s['logged_by_name'] ?? '—') ?></td>
                    <td><?= date('M j, Y g:i A', strtotime($s['logged_at'])) ?></td>
                    <td><?= htmlspecialchars($s['notes'] ?? '') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
