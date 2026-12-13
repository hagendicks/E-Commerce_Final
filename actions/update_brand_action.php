<?php
/*
 * AI Contribution: 10%
 * Independent Contribution: 90%
 *
 * AI-assisted section: Reviewing required-field checks and safe handling of brand/category changes.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/ProductController.php';

require_admin();
$back = BASE_URL . 'views/admin/brand.php';
require_post($back);

$id = $_POST['brand_id'] ?? '';
$name = clean($_POST['brand_name'] ?? '');

if (!is_positive_int($id)) {
    set_error('Invalid breed.');
    redirect($back);
}

$result = (new ProductController())->updateBrand((int) $id, $name);

set_result($result, 'Breed updated.');
redirect($result['success'] ? $back : $back . '?edit_id=' . (int) $id);
