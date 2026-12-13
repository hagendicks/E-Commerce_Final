<?php
/*
 * AI Contribution: 5%
 * Independent Contribution: 95%
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/ProductController.php';

require_admin();
$back = BASE_URL . 'views/admin/product.php';
require_post($back);

$id = $_POST['product_id'] ?? '';
if (!is_positive_int($id)) {
    set_error('Invalid product.');
    redirect($back);
}

$controller = new ProductController();
$product = $controller->getProductById((int) $id);
$result = $controller->deleteProduct((int) $id);

if ($result['success'] && $product && $product['product_image']) {
    $file = ROOT_PATH . 'images/products/' . basename($product['product_image']);
    if (is_file($file)) {
        unlink($file);
    }
}

set_result($result, 'Product deleted.');
redirect($back);
