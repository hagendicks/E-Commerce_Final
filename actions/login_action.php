<?php
/*
 * AI Contribution: 5%
 * Independent Contribution: 95%
 *
 * AI-assisted section: Reviewing authentication checks and the handling of failed login attempts.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/CustomerController.php';

$back = BASE_URL . 'views/login.php';
require_post($back);

$email = strtolower(clean($_POST['customer_email'] ?? ''));
$password = is_string($_POST['customer_pass'] ?? null) ? $_POST['customer_pass'] : '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    set_error('Enter your email and password.');
    redirect($back);
}

$result = (new CustomerController())->login($email, $password, get_ip());

if (!$result['success']) {
    set_error($result['error']);
    redirect($back);
}

start_user_session($result['customer']);
redirect(BASE_URL . 'index.php');
