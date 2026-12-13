<?php
/*
 * AI Contribution: 0%
 * Independent Contribution: 100%
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/ProductController.php';

require_admin();
$back = BASE_URL . 'views/admin/brand.php';
require_post($back);

$name = clean($_POST['brand_name'] ?? '');
$result = (new ProductController())->addBrand($name);

set_result($result, 'Breed added.');
redirect($back);
