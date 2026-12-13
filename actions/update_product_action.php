<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing product input validation and the controller call for create/update/delete operations.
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
$id = (int) $id;

$controller = new ProductController();
$existing = $controller->getProductById($id);
if (!$existing) {
    set_error('Product not found.');
    redirect($back);
}

$data = [
    'cat' => (int) ($_POST['product_cat'] ?? 0),
    'brand' => (int) ($_POST['product_brand'] ?? 0),
    'title' => clean($_POST['product_title'] ?? ''),
    'price' => clean($_POST['product_price'] ?? ''),
    'desc' => clean($_POST['product_desc'] ?? ''),
    'keywords' => clean($_POST['product_keywords'] ?? ''),
    'stock' => clean($_POST['product_stock'] ?? ''),
    'active' => isset($_POST['is_active']) && $_POST['is_active'] === '1' ? 1 : 0,
    'image' => $existing['product_image'],
];

if (!empty($_FILES['product_image']['name'])) {
    $upload = upload_image('product_image', ROOT_PATH . 'images/products/');
    if (!$upload['success']) {
        set_error($upload['error']);
        redirect($back . '?edit_id=' . $id);
    }
    $data['image'] = $upload['filename'];
}

$result = $controller->updateProduct($id, $data);

set_result($result, 'Product updated.');
redirect($result['success'] ? $back : $back . '?edit_id=' . $id);
