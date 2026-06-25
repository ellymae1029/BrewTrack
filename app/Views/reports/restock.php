<?php
$pageTitle = 'Restock Report';
use App\Helpers\Url;
?>
<div class="page-header reveal">
    <div>
        <h1>Restock Report</h1>
        <p class="page-subtitle">Items below minimum threshold</p>
    </div>
    <a href="<?= Url::to('reports/restock/pdf') ?>" class="btn">Download PDF Shopping List</a>
</div>

<div class="card reveal">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Current Qty</th>
                    <th>Min Threshold</th>
                    <th>Shortage</th>
                    <th>Unit</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr><td colspan="6" class="empty-cell">All items are above minimum threshold. 🎉</td></tr>
                <?php endif; ?>
                <?php foreach ($items as $item): ?>
                <?php $shortage = max(0, (float)$item['minimum_threshold'] - (float)$item['current_quantity']); ?>
                <tr class="row-low">
                    <td><strong><?= htmlspecialchars($item['name']) ?></strong></td>
                    <td><?= htmlspecialchars($item['category']) ?></td>
                    <td><?= number_format((float)$item['current_quantity'], 2) ?></td>
                    <td><?= number_format((float)$item['minimum_threshold'], 2) ?></td>
                    <td><strong><?= number_format($shortage, 2) ?></strong></td>
                    <td><?= htmlspecialchars($item['unit']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
