<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing cart updates, quantity validation, and stock-related checks.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/CartController.php';

$back = BASE_URL . 'views/cart.php';
require_post($back);

$quantities = (array) ($_POST['qty'] ?? []);
$products = (array) ($_POST['update'] ?? []);
$controller = new CartController();
$failed = false;

foreach ($products as $index => $productId) {
    $qty = $quantities[$index] ?? '';
    if (!is_positive_int($productId) || !is_positive_int($qty) || (int) $qty > 999) {
        $failed = true;
        continue;
    }
    $result = $controller->updateQty((int) $productId, (int) $qty, get_ip());
    $failed = $failed || !$result['success'];
}

if ($failed) {
    set_error('Some quantities were not valid and were not changed.');
} else {
    set_success('Quantities updated.');
}
redirect($back);
