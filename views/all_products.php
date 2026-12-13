<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing product-result rendering and empty/search-result states.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/ProductController.php';

$products = (new ProductController())->getActiveProducts();
$pageTitle = 'All Products';
require ROOT_PATH . 'views/layout/header.php';
?>
        <h1>All Products</h1>
        <?php require ROOT_PATH . 'views/layout/product_grid.php'; ?>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
