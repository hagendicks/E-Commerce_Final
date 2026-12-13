<?php
/*
 * AI Contribution: 0%
 * Independent Contribution: 100%
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/CartController.php';

$back = safe_back(BASE_URL . 'index.php');
require_post($back);

$productId = $_POST['add_cart'] ?? '';
$qty = $_POST['qty'] ?? '1';

if (!is_positive_int($productId) || !is_positive_int($qty) || (int) $qty > 999) {
    set_error('Invalid product or quantity.');
    redirect($back);
}

$result = (new CartController())->addToCart((int) $productId, (int) $qty, get_ip(), is_logged_in() ? current_user_id() : null);

set_result($result, 'Added to your cart.');
redirect($back);
