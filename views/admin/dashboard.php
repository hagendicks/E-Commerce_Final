<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing the presentation of farm summary metrics and dashboard data.
 */
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/FarmController.php';
require_once __DIR__ . '/../../controllers/OrderController.php';
require_once __DIR__ . '/../../controllers/ProductController.php';

require_admin();
$farm = (new FarmController())->getDashboard();
$orders = new OrderController();
$lowStock = (new ProductController())->getLowStock();
$paidSales = (float) $orders->getPaidSales();
$stats = [
    ['Animals in stock', (int) $farm['animals'], 'views/admin/animals.php', 'animals', 0, ''],
    ['Open sick cases', (int) $farm['open_sick'], 'views/admin/sick.php', 'sick', 0, ''],
    ['Pending orders', (int) $orders->getPendingCount(), 'views/admin/orders.php', 'orders', 0, ''],
    ['Paid sales', $paidSales, 'views/admin/orders.php', 'sales', 2, CURRENCY . ' '],
];
$shortcuts = [
    ['Add product', 'views/admin/product.php'],
    ['Record vaccination', 'views/admin/vaccinations.php'],
    ['Log sick case', 'views/admin/sick.php'],
    ['Add task', 'views/admin/tasks.php'],
    ['View orders', 'views/admin/orders.php'],
];
$hour = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
$pageTitle = 'Farm Dashboard';
require ROOT_PATH . 'views/layout/header.php';
?>
<div class="admin-container">
<div class="dash-head">
    <div>
        <h1><?= e($greeting) ?>, <?= e(explode(' ', (string) ($_SESSION['customer_name'] ?? 'Admin'))[0]) ?></h1>
        <p class="muted"><?= e(date('l, j F Y')) ?></p>
    </div>
    <div class="shortcuts">
        <?php foreach ($shortcuts as $shortcut): ?>
            <a class="chip" href="<?= BASE_URL . e($shortcut[1]) ?>"><?= e($shortcut[0]) ?></a>
        <?php endforeach; ?>
    </div>
</div>
<div class="stat-grid">
    <?php foreach ($stats as $stat): ?>
        <a class="stat-card stat-<?= e($stat[3]) ?>" href="<?= BASE_URL . e($stat[2]) ?>">
            <span class="stat-label"><?= e($stat[0]) ?></span>
            <strong class="stat-value" data-count="<?= e($stat[1]) ?>" data-decimals="<?= (int) $stat[4] ?>" data-prefix="<?= e($stat[5]) ?>"><?= e($stat[5] . number_format($stat[1], $stat[4])) ?></strong>
            <span class="stat-link">Open &rarr;</span>
        </a>
    <?php endforeach; ?>
</div>
<div class="dash-panels">
    <details class="dash-panel" open>
        <summary>Vaccinations due <span class="count-pill"><?= count($farm['vaccinations']) ?></span></summary>
        <ul>
            <?php foreach ($farm['vaccinations'] as $item): ?>
                <li><span class="date-tag"><?= e($item['scheduled_date']) ?></span> <?= e($item['vaccine_name']) ?> <em><?= e($item['tag_code']) ?></em></li>
            <?php endforeach; ?>
            <?php if (!$farm['vaccinations']): ?><li class="none">Nothing due in the next 7 days.</li><?php endif; ?>
        </ul>
        <a class="panel-link" href="<?= BASE_URL ?>views/admin/vaccinations.php">Manage vaccinations</a>
    </details>
    <details class="dash-panel" open>
        <summary>Tasks due or overdue <span class="count-pill"><?= count($farm['tasks']) ?></span></summary>
        <ul>
            <?php foreach ($farm['tasks'] as $task): ?>
                <li><span class="date-tag"><?= e($task['due_date']) ?></span> <?= e($task['title']) ?><?= $task['assigned_to'] ? ' <em>' . e($task['assigned_to']) . '</em>' : '' ?></li>
            <?php endforeach; ?>
            <?php if (!$farm['tasks']): ?><li class="none">All caught up.</li><?php endif; ?>
        </ul>
        <a class="panel-link" href="<?= BASE_URL ?>views/admin/tasks.php">Manage tasks</a>
    </details>
    <details class="dash-panel" open>
        <summary>Low product stock <span class="count-pill"><?= count($lowStock) ?></span></summary>
        <ul>
            <?php foreach ($lowStock as $product): ?>
                <li><?= e($product['product_title']) ?> <span class="stock-tag"><?= (int) $product['product_stock'] ?> left</span></li>
            <?php endforeach; ?>
            <?php if (!$lowStock): ?><li class="none">Stock levels look healthy.</li><?php endif; ?>
        </ul>
        <a class="panel-link" href="<?= BASE_URL ?>views/admin/product.php">Manage products</a>
    </details>
</div>
</div>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
