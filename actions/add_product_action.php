<?php
/*
 * AI Contribution: 0%
 * Independent Contribution: 100%
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/ProductController.php';

require_admin();
$back = BASE_URL . 'views/admin/product.php';
require_post($back);

$data = [
    'cat' => (int) ($_POST['product_cat'] ?? 0),
    'brand' => (int) ($_POST['product_brand'] ?? 0),
    'title' => clean($_POST['product_title'] ?? ''),
    'price' => clean($_POST['product_price'] ?? ''),
    'desc' => clean($_POST['product_desc'] ?? ''),
    'keywords' => clean($_POST['product_keywords'] ?? ''),
    'stock' => clean($_POST['product_stock'] ?? ''),
    'active' => isset($_POST['is_active']) && $_POST['is_active'] === '1' ? 1 : 0,
    'image' => null,
];

if (!empty($_FILES['product_image']['name'])) {
    $upload = upload_image('product_image', ROOT_PATH . 'images/products/');
    if (!$upload['success']) {
        remember_input($_POST);
        set_error($upload['error']);
        redirect($back);
    }
    $data['image'] = $upload['filename'];
}

$result = (new ProductController())->addProduct($data);

if (!$result['success']) {
    remember_input($_POST);
}
set_result($result, 'Product added.');
redirect($back);
