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
$back = BASE_URL . 'views/admin/brand.php';
require_post($back);

$id = $_POST['brand_id'] ?? '';
if (!is_positive_int($id)) {
    set_error('Invalid breed.');
    redirect($back);
}

$result = (new ProductController())->deleteBrand((int) $id);

set_result($result, 'Breed deleted.');
redirect($back);
