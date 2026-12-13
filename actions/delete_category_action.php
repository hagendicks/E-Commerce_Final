<?php
/*
 * AI Contribution: 0%
 * Independent Contribution: 100%
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/ProductController.php';

require_admin();
$back = BASE_URL . 'views/admin/category.php';
require_post($back);

$id = $_POST['cat_id'] ?? '';
if (!is_positive_int($id)) {
    set_error('Invalid category.');
    redirect($back);
}

$result = (new ProductController())->deleteCategory((int) $id);

set_result($result, 'Category deleted.');
redirect($back);
