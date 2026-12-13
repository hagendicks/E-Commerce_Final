<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing product-result rendering and empty/search-result states.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/ProductController.php';

$query = mb_substr(clean($_GET['user_query'] ?? ''), 0, 100);
$products = $query === '' ? [] : (new ProductController())->searchProducts($query);
$pageTitle = 'Search Results';
require ROOT_PATH . 'views/layout/header.php';
?>
        <h1>Results for &ldquo;<?= e($query) ?>&rdquo;</h1>
        <?php require ROOT_PATH . 'views/layout/product_grid.php'; ?>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
