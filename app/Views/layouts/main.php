<?php
use App\Helpers\Url;

$cssVer = filemtime(__DIR__ . '/../../../public/css/style.css');
$jsVer = filemtime(__DIR__ . '/../../../public/js/app.js');
$role = $_SESSION['user_role'] ?? null;
$base = Url::basePath();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrewTrack<?= isset($pageTitle) ? ' — ' . htmlspecialchars($pageTitle) : '' ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= Url::asset('css/style.css') ?>?v=<?= $cssVer ?>">
    <?php if (!empty($loadCharts)): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <?php endif; ?>
</head>
<body>
    <nav>
        <a href="<?= Url::to('dashboard') ?>" class="logo">☕ BrewTrack</a>
        <div class="nav-links">
            <?php if ($role): ?>
                <a href="<?= Url::to('dashboard') ?>">Dashboard</a>
                <a href="<?= Url::to('inventory') ?>">Inventory</a>
                <?php if (in_array($role, ['admin', 'manager'], true)): ?>
                    <a href="<?= Url::to('waste') ?>">Waste Analytics</a>
                    <a href="<?= Url::to('reports/restock') ?>">Restock Report</a>
                <?php endif; ?>
                <?php if ($role === 'admin'): ?>
                    <a href="<?= Url::to('users') ?>">Users</a>
                    <a href="<?= Url::to('audit-logs') ?>">Audit Logs</a>
                <?php endif; ?>
                <span class="nav-user"><?= htmlspecialchars($_SESSION['user_name'] ?? '') ?> <em>(<?= htmlspecialchars($role) ?>)</em></span>
                <a href="<?= Url::to('logout') ?>" class="nav-logout">Logout</a>
            <?php else: ?>
                <a href="<?= Url::to('login') ?>">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <main>
            <?= $content ?>
        </main>
        <footer>
            <p>&copy; <?= date('Y') ?> BrewTrack — Back-of-House Inventory &amp; Waste Analytics</p>
        </footer>
    </div>

    <div id="toast-container"></div>

    <div id="deleteModal" class="modal-overlay" hidden>
        <div class="modal-content">
            <h3>Confirm deletion</h3>
            <p id="deleteModalText">This action cannot be undone.</p>
            <form id="deleteForm" method="POST">
                <input type="hidden" name="_method" value="DELETE">
                <div class="modal-btns">
                    <button type="button" id="cancelDelete" class="btn btn-secondary">Cancel</button>
                    <button type="submit" id="confirmDelete" class="btn btn-danger">Confirm</button>
                </div>
            </form>
        </div>
    </div>

    <script src="<?= Url::asset('js/app.js') ?>?v=<?= $jsVer ?>"></script>
    <?php if (!empty($_SESSION['flash'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast(<?= json_encode($_SESSION['flash']) ?>, <?= json_encode($_SESSION['flash_type'] ?? 'success') ?>);
            });
        </script>
        <?php unset($_SESSION['flash'], $_SESSION['flash_type']); ?>
    <?php endif; ?>
</body>
</html>
