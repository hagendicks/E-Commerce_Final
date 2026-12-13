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

$name = clean($_POST['cat_name'] ?? '');
$result = (new ProductController())->addCategory($name);

set_result($result, 'Category added.');
redirect($back);
