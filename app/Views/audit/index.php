<?php
$pageTitle = 'Audit Logs';
use App\Helpers\Url;
?>
<div class="page-header reveal">
    <h1>Audit Logs</h1>
    <p class="page-subtitle">Full trail of system activity</p>
</div>

<div class="card reveal">
    <form method="GET" action="<?= Url::to('audit-logs') ?>" class="filter-bar">
        <select name="user_id" class="form-control">
            <option value="">All Users</option>
            <?php foreach ($users as $u): ?>
                <option value="<?= $u['id'] ?>" <?= ($filters['user_id'] ?? '') == $u['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($u['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="action" class="form-control">
            <option value="">All Actions</option>
            <?php foreach (['created', 'updated', 'deleted', 'logged_shipment', 'deducted'] as $act): ?>
                <option value="<?= $act ?>" <?= ($filters['action'] ?? '') === $act ? 'selected' : '' ?>>
                    <?= htmlspecialchars($act) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($filters['date_from'] ?? '') ?>">
        <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($filters['date_to'] ?? '') ?>">
        <button type="submit" class="btn btn-secondary">Filter</button>
    </form>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Action</th>
                    <th>Target</th>
                    <th>Details</th>
                    <th>Timestamp</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr><td colspan="5" class="empty-cell">No audit logs found.</td></tr>
                <?php endif; ?>
                <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= htmlspecialchars($log['user_name'] ?? 'System') ?></td>
                    <td><span class="badge badge-role"><?= htmlspecialchars($log['action']) ?></span></td>
                    <td><?= htmlspecialchars($log['target_table']) ?> #<?= (int)$log['target_id'] ?></td>
                    <td class="text-muted"><?= htmlspecialchars($log['details'] ?? '') ?></td>
                    <td><?= date('M j, Y g:i A', strtotime($log['timestamp'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
