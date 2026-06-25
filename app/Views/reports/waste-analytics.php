<?php
$pageTitle = 'Waste Analytics';
$loadCharts = true;
use App\Helpers\Url;

$labels = array_map(fn($r) => $r['period_key'], $analytics['over_time']);
$costs = array_map(fn($r) => (float)$r['total_cost'], $analytics['over_time']);
$catLabels = array_map(fn($r) => $r['category'], $analytics['by_category']);
$catCosts = array_map(fn($r) => (float)$r['total_cost'], $analytics['by_category']);
$topLabels = array_map(fn($r) => $r['item_name'], $analytics['top_items']);
$topCosts = array_map(fn($r) => (float)$r['total_cost'], $analytics['top_items']);
?>
<div class="page-header reveal">
    <div>
        <h1>Waste Analytics</h1>
        <p class="page-subtitle">Track monetary loss from expired and wasted goods</p>
    </div>
    <form method="GET" action="<?= Url::to('waste') ?>" class="inline-form">
        <select name="period" class="form-control" onchange="this.form.submit()">
            <option value="month" <?= $period === 'month' ? 'selected' : '' ?>>Monthly</option>
            <option value="week" <?= $period === 'week' ? 'selected' : '' ?>>Weekly</option>
        </select>
    </form>
</div>

<div class="stats-grid reveal">
    <div class="stat-card">
        <span class="stat-label">Total Waste Cost This Month</span>
        <span class="stat-value">₱<?= number_format($analytics['month_total'], 2) ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Most Wasted Item</span>
        <span class="stat-value stat-value-sm"><?= htmlspecialchars($analytics['most_wasted_item']) ?></span>
        <span class="stat-sub">₱<?= number_format((float)$analytics['most_wasted_cost'], 2) ?> total</span>
    </div>
</div>

<div class="charts-grid reveal">
    <div class="card chart-card">
        <h3>Waste Cost Over Time</h3>
        <canvas id="wasteOverTimeChart"></canvas>
    </div>
    <div class="card chart-card">
        <h3>Waste by Category</h3>
        <canvas id="wasteCategoryChart"></canvas>
    </div>
    <div class="card chart-card chart-wide">
        <h3>Top 5 Most Wasted Items</h3>
        <canvas id="wasteTopItemsChart"></canvas>
    </div>
</div>

<div class="card reveal">
    <h3>Recent Waste Records</h3>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Qty Wasted</th>
                    <th>Unit Cost</th>
                    <th>Total Lost</th>
                    <th>Recorded</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($records)): ?>
                    <tr><td colspan="6" class="empty-cell">No waste records yet.</td></tr>
                <?php endif; ?>
                <?php foreach (array_slice($records, 0, 20) as $rec): ?>
                <tr>
                    <td><?= htmlspecialchars($rec['item_name']) ?></td>
                    <td><?= htmlspecialchars($rec['category']) ?></td>
                    <td><?= number_format((float)$rec['quantity_wasted'], 2) ?> <?= htmlspecialchars($rec['unit']) ?></td>
                    <td>₱<?= number_format((float)$rec['unit_cost'], 2) ?></td>
                    <td>₱<?= number_format((float)$rec['total_cost_lost'], 2) ?></td>
                    <td><?= date('M j, Y', strtotime($rec['recorded_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const chartDefaults = { responsive: true, maintainAspectRatio: true };

    new Chart(document.getElementById('wasteOverTimeChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Waste Cost (₱)',
                data: <?= json_encode($costs) ?>,
                backgroundColor: 'rgba(99, 102, 241, 0.7)',
                borderRadius: 6,
            }]
        },
        options: { ...chartDefaults, plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('wasteCategoryChart'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($catLabels) ?>,
            datasets: [{
                data: <?= json_encode($catCosts) ?>,
                backgroundColor: ['#6366f1','#f59e0b','#10b981','#ef4444','#8b5cf6','#06b6d4'],
            }]
        },
        options: chartDefaults
    });

    new Chart(document.getElementById('wasteTopItemsChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($topLabels) ?>,
            datasets: [{
                label: 'Total Cost Lost (₱)',
                data: <?= json_encode($topCosts) ?>,
                backgroundColor: 'rgba(239, 68, 68, 0.7)',
                borderRadius: 6,
            }]
        },
        options: {
            ...chartDefaults,
            indexAxis: 'y',
            plugins: { legend: { display: false } }
        }
    });
});
</script>
