<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing checkout/payment processing, order creation, and payment-result handling.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/CartController.php';

require_login();
$back = BASE_URL . 'views/checkout.php';
require_post($back);

$address = clean($_POST['delivery_address'] ?? '');
$method = clean($_POST['payment_method'] ?? '');

if ($address === '' || mb_strlen($address) > 255) {
    set_error('Delivery address is required and must be at most 255 characters.');
    redirect($back);
}
if (!in_array($method, ['paystack', 'cash_on_delivery'], true)) {
    set_error('Choose a payment method.');
    redirect($back);
}

$controller = new CartController();
if ($controller->getCartCount(get_ip()) === 0) {
    set_error('Your cart is empty.');
    redirect(BASE_URL . 'views/cart.php');
}

if ($method === 'paystack') {
    $_SESSION['checkout_address'] = $address;
    redirect(BASE_URL . 'views/payment.php');
}

$result = $controller->processPayment(current_user_id(), get_ip(), null, $address, 'cash_on_delivery');
if (!$result['success']) {
    set_error($result['error']);
    redirect($back);
}

set_success('Order placed. Pay on delivery.');
redirect(BASE_URL . 'views/payment_success.php?order_id=' . $result['order_id']);
