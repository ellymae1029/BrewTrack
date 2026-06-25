<?php
$pageTitle = 'Dashboard';
use App\Helpers\Url;

function statusBadge(string $status): string {
    $class = match ($status) {
        'LOW' => 'badge-low',
        'EXPIRED' => 'badge-expired',
        default => 'badge-ok',
    };
    return '<span class="badge ' . $class . '">' . htmlspecialchars($status) . '</span>';
}

function expiryClass(?int $days): string {
    if ($days === null) return '';
    if ($days <= 3) return 'expiry-critical';
    if ($days <= 7) return 'expiry-warning';
    return '';
}
?>
<div class="page-header reveal">
    <h1>Dashboard</h1>
    <p class="page-subtitle">Welcome back, <?= htmlspecialchars($user['name']) ?></p>
</div>

<?php if (!empty($lowStock)): ?>
<div class="alert alert-warning reveal">
    <strong><?= count($lowStock) ?> item(s) below minimum threshold</strong>
    <?php if (in_array($user['role'], ['admin', 'manager'], true)): ?>
        — <a href="<?= Url::to('reports/restock') ?>">View restock report</a>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php if ($wasteAnalytics): ?>
<div class="stats-grid reveal">
    <div class="stat-card">
        <span class="stat-label">Waste Cost This Month</span>
        <span class="stat-value">₱<?= number_format($wasteAnalytics['month_total'], 2) ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Most Wasted Item</span>
        <span class="stat-value stat-value-sm"><?= htmlspecialchars($wasteAnalytics['most_wasted_item']) ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Low Stock Items</span>
        <span class="stat-value"><?= count($lowStock) ?></span>
    </div>
</div>
<?php endif; ?>

<div class="card reveal">
    <div class="card-header">
        <h2>Current Stock</h2>
        <a href="<?= Url::to('inventory') ?>" class="btn btn-sm">View All</a>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Qty</th>
                    <th>Min</th>
                    <th>Expiry</th>
                    <th>Status</th>
                    <?php if ($user['role'] === 'staff' || $user['role'] === 'admin'): ?>
                    <th>Quick Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach (array_slice($items, 0, 10) as $item): ?>
                <tr class="<?= $item['is_low'] ? 'row-low' : '' ?>">
                    <td><strong><?= htmlspecialchars($item['name']) ?></strong></td>
                    <td><?= htmlspecialchars($item['category']) ?></td>
                    <td><?= number_format((float)$item['current_quantity'], 2) ?> <?= htmlspecialchars($item['unit']) ?></td>
                    <td><?= number_format((float)$item['minimum_threshold'], 2) ?></td>
                    <td class="<?= expiryClass($item['days_until_expiry']) ?>">
                        <?php if ($item['days_until_expiry'] !== null): ?>
                            <?= $item['days_until_expiry'] ?> days
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td><?= statusBadge($item['status']) ?></td>
                    <?php if ($user['role'] === 'staff' || $user['role'] === 'admin'): ?>
                    <td class="actions-cell">
                        <button type="button" class="btn btn-sm btn-secondary btn-deduct"
                                data-id="<?= $item['id'] ?>"
                                data-name="<?= htmlspecialchars($item['name']) ?>"
                                data-unit="<?= htmlspecialchars($item['unit']) ?>"
                                data-qty="<?= $item['current_quantity'] ?>">Deduct</button>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/partials/deduction-modal.php'; ?>
