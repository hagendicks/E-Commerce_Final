<?php
/*
 * AI Contribution: 5%
 * Independent Contribution: 95%
 *
 * AI-assisted section: Reviewing account-update validation and secure password/account handling.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/CustomerController.php';

require_login();
$back = BASE_URL . 'views/account/delete_account.php';
require_post($back);

$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
$result = (new CustomerController())->deleteAccount(current_user_id(), $password);

if (!$result['success']) {
    set_error($result['error']);
    redirect($back);
}

$_SESSION = [];
session_destroy();
redirect(BASE_URL . 'index.php');
