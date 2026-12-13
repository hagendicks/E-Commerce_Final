<?php
/*
 * AI Contribution: 5%
 * Independent Contribution: 95%
 *
 * AI-assisted section: Reviewing required-field checks and safe handling of brand/category changes.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/ProductController.php';

require_admin();
$back = BASE_URL . 'views/admin/category.php';
require_post($back);

$id = $_POST['cat_id'] ?? '';
$name = clean($_POST['cat_name'] ?? '');

if (!is_positive_int($id)) {
    set_error('Invalid category.');
    redirect($back);
}

$result = (new ProductController())->updateCategory((int) $id, $name);

set_result($result, 'Category updated.');
redirect($result['success'] ? $back : $back . '?edit_id=' . (int) $id);
