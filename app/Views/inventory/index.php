<?php
$pageTitle = 'Inventory';
use App\Helpers\Url;

function invStatusBadge(string $status): string {
    $class = match ($status) {
        'LOW' => 'badge-low',
        'EXPIRED' => 'badge-expired',
        default => 'badge-ok',
    };
    return '<span class="badge ' . $class . '">' . htmlspecialchars($status) . '</span>';
}

function invExpiryClass(?int $days): string {
    if ($days === null) return '';
    if ($days <= 3) return 'expiry-critical';
    if ($days <= 7) return 'expiry-warning';
    return '';
}
?>
<div class="page-header reveal">
    <div>
        <h1>Inventory</h1>
        <p class="page-subtitle">Search, filter, and manage stock levels</p>
    </div>
    <button type="button" class="btn" id="openAddItem">+ Add Item</button>
</div>

<div class="card reveal">
    <form method="GET" action="<?= Url::to('inventory') ?>" class="filter-bar">
        <input type="text" name="q" class="form-control" placeholder="Search items..."
               value="<?= htmlspecialchars($filters['query'] ?? '') ?>">
        <select name="category" class="form-control">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= htmlspecialchars($cat) ?>" <?= ($filters['category'] ?? '') === $cat ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="status" class="form-control">
            <option value="">All Statuses</option>
            <option value="OK" <?= ($filters['status'] ?? '') === 'OK' ? 'selected' : '' ?>>OK</option>
            <option value="LOW" <?= ($filters['status'] ?? '') === 'LOW' ? 'selected' : '' ?>>LOW</option>
            <option value="EXPIRED" <?= ($filters['status'] ?? '') === 'EXPIRED' ? 'selected' : '' ?>>EXPIRED</option>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
    </form>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Unit</th>
                    <th>Current Qty</th>
                    <th>Min Threshold</th>
                    <th>Days Until Expiry</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr><td colspan="8" class="empty-cell">No inventory items found.</td></tr>
                <?php endif; ?>
                <?php foreach ($items as $item): ?>
                <tr class="<?= $item['is_low'] ? 'row-low' : '' ?>" data-item-id="<?= $item['id'] ?>">
                    <td><strong><?= htmlspecialchars($item['name']) ?></strong></td>
                    <td><?= htmlspecialchars($item['category']) ?></td>
                    <td><?= htmlspecialchars($item['unit']) ?></td>
                    <td><?= number_format((float)$item['current_quantity'], 2) ?></td>
                    <td><?= number_format((float)$item['minimum_threshold'], 2) ?></td>
                    <td class="<?= invExpiryClass($item['days_until_expiry']) ?>">
                        <?php if ($item['days_until_expiry'] !== null): ?>
                            <?= $item['days_until_expiry'] ?> days
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td><?= invStatusBadge($item['status']) ?></td>
                    <td class="actions-cell">
                        <button type="button" class="btn btn-sm btn-shipment"
                                data-id="<?= $item['id'] ?>"
                                data-name="<?= htmlspecialchars($item['name']) ?>">Shipment</button>
                        <button type="button" class="btn btn-sm btn-secondary btn-deduct"
                                data-id="<?= $item['id'] ?>"
                                data-name="<?= htmlspecialchars($item['name']) ?>"
                                data-unit="<?= htmlspecialchars($item['unit']) ?>"
                                data-qty="<?= $item['current_quantity'] ?>">Deduct</button>
                        <button type="button" class="btn btn-sm btn-secondary btn-edit"
                                data-id="<?= $item['id'] ?>"
                                data-name="<?= htmlspecialchars($item['name']) ?>"
                                data-category="<?= htmlspecialchars($item['category']) ?>"
                                data-unit="<?= htmlspecialchars($item['unit']) ?>"
                                data-min="<?= $item['minimum_threshold'] ?>"
                                data-cost="<?= $item['unit_cost'] ?>"
                                data-update-url="<?= Url::to('inventory/' . $item['id'] . '/update') ?>">Edit</button>
                        <button type="button" class="btn btn-sm btn-danger btn-delete-item"
                                data-url="<?= Url::to('inventory/' . $item['id'] . '/delete') ?>"
                                data-name="<?= htmlspecialchars($item['name']) ?>">Delete</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include __DIR__ . '/../partials/shipment-modal.php';
include __DIR__ . '/../partials/deduction-modal.php';
include __DIR__ . '/../partials/inventory-modals.php';
?>

<script>
window.BREWTRACK_BASE = <?= json_encode(Url::to('')) ?>;
</script>
