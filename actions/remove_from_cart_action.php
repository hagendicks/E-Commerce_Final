<?php
/*
 * AI Contribution: 5%
 * Independent Contribution: 95%
 *
 * AI-assisted section: Reviewing cart updates, quantity validation, and stock-related checks.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/CartController.php';

$back = BASE_URL . 'views/cart.php';
require_post($back);

$controller = new CartController();
$removed = 0;
foreach ((array) ($_POST['remove'] ?? []) as $productId) {
    if (is_positive_int($productId)) {
        $controller->removeFromCart((int) $productId, get_ip());
        $removed++;
    }
}

if ($removed > 0) {
    set_success('Cart updated.');
} else {
    set_error('Select at least one item to remove.');
}
redirect($back);
