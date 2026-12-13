<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing role-aware admin navigation and active-page presentation.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
$currentPage = basename($_SERVER['PHP_SELF']);
$inAdmin = strpos(str_replace('\\', '/', $_SERVER['PHP_SELF']), '/views/admin/') !== false;
$shopPages = ['index.php', 'all_products.php', 'single_product.php', 'search_results.php', 'about.php'];

if (!$inAdmin && !in_array($currentPage, $shopPages, true)) {
    return;
}

$adminLinks = [
    'Overview' => ['dashboard.php' => 'Dashboard', 'orders.php' => 'Orders'],
    'Shop' => ['product.php' => 'Products', 'category.php' => 'Categories', 'brand.php' => 'Breeds'],
    'Farm' => ['animals.php' => 'Inventory', 'movements.php' => 'Movements', 'health.php' => 'Health Records', 'sick.php' => 'Sick Animals', 'treatments.php' => 'Treatments', 'vaccinations.php' => 'Vaccinations', 'tasks.php' => 'Daily Tasks'],
];
?>
<button type="button" class="sidebar-toggle" id="sidebarToggle" aria-controls="siteSidebar" aria-expanded="true" aria-label="Collapse the sidebar" title="Collapse or open the sidebar">
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"></path></svg>
</button>
<aside class="sidebar" id="siteSidebar">
<?php if ($inAdmin): ?>
    <?php foreach ($adminLinks as $group => $links): ?>
        <h3><?= e($group) ?></h3>
        <ul>
            <?php foreach ($links as $file => $text): ?>
                <li><a class="<?= $currentPage === $file || ($file === 'orders.php' && $currentPage === 'order_view.php') ? 'active' : '' ?>" href="<?= BASE_URL ?>views/admin/<?= e($file) ?>"><?= e($text) ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endforeach; ?>
    <h3>Store</h3>
    <ul>
        <li><a href="<?= BASE_URL ?>index.php">View Shop</a></li>
    </ul>
<?php else: ?>
    <?php
    require_once __DIR__ . '/../../controllers/ProductController.php';
    $sidebarController = new ProductController();
    $activeCat = isset($_GET['cat']) && is_positive_int($_GET['cat']) ? (int) $_GET['cat'] : 0;
    $activeBrand = isset($_GET['brand']) && is_positive_int($_GET['brand']) ? (int) $_GET['brand'] : 0;
    ?>
    <h3>Shop</h3>
    <ul>
        <li><a class="<?= $currentPage === 'index.php' && !$activeCat && !$activeBrand ? 'active' : '' ?>" href="<?= BASE_URL ?>index.php">Home</a></li>
        <li><a class="<?= $currentPage === 'all_products.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>views/all_products.php">All Products</a></li>
        <li><a class="<?= $currentPage === 'about.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>views/about.php">About Us</a></li>
    </ul>
    <h3>Categories</h3>
    <ul>
        <?php foreach ($sidebarController->getAllCategories() as $category): ?>
            <li><a class="<?= (int) $category['cat_id'] === $activeCat ? 'active' : '' ?>" href="<?= BASE_URL ?>index.php?cat=<?= (int) $category['cat_id'] ?>"><?= e($category['cat_name']) ?></a></li>
        <?php endforeach; ?>
    </ul>
    <h3>Breeds</h3>
    <ul>
        <?php foreach ($sidebarController->getAllBrands() as $brand): ?>
            <li><a class="<?= (int) $brand['brand_id'] === $activeBrand ? 'active' : '' ?>" href="<?= BASE_URL ?>index.php?brand=<?= (int) $brand['brand_id'] ?>"><?= e($brand['brand_name']) ?></a></li>
        <?php endforeach; ?>
    </ul>
    <?php if (is_admin()): ?>
        <h3>Admin</h3>
        <ul>
            <li><a href="<?= BASE_URL ?>views/admin/dashboard.php">Admin Dashboard</a></li>
        </ul>
    <?php endif; ?>
<?php endif; ?>
</aside>
