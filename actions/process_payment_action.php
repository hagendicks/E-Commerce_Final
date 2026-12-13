<?php
/*
 * AI Contribution: 10%
 * Independent Contribution: 90%
 *
 * AI-assisted section: Reviewing checkout/payment processing, order creation, and payment-result handling.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/CartController.php';

require_login();

$reference = clean($_GET['ref'] ?? '');
$address = $_SESSION['checkout_address'] ?? '';

if (!preg_match('/^[A-Za-z0-9._=\-]{5,100}$/', $reference)) {
    set_error('Invalid payment reference.');
    redirect(BASE_URL . 'views/payment_failed.php');
}
if ($address === '') {
    set_error('Please confirm your delivery address first.');
    redirect(BASE_URL . 'views/checkout.php');
}

$result = (new CartController())->payWithPaystack(current_user_id(), get_ip(), $reference, $address);

if (!$result['success']) {
    set_error($result['error']);
    redirect(BASE_URL . 'views/payment_failed.php');
}

unset($_SESSION['checkout_address']);
set_success('Payment received. Thank you!');
redirect(BASE_URL . 'views/payment_success.php?order_id=' . $result['order_id']);
