<?php
/*
 * AI Contribution: 0%
 * Independent Contribution: 100%
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/CustomerController.php';

require_login();
$back = BASE_URL . 'views/account/change_pass.php';
require_post($back);

$current = is_string($_POST['current_pass'] ?? null) ? $_POST['current_pass'] : '';
$new = is_string($_POST['new_pass'] ?? null) ? $_POST['new_pass'] : '';
$confirm = is_string($_POST['confirm_pass'] ?? null) ? $_POST['confirm_pass'] : '';

if ($new !== $confirm) {
    set_error('The new passwords do not match.');
    redirect($back);
}

$controller = new CustomerController();
$account = $controller->getCustomerById(current_user_id());
$problems = $controller->passwordProblems($new, [$account['customer_name'], $account['customer_email']]);
if ($problems) {
    set_error(implode(' ', $problems));
    redirect($back);
}

$result = $controller->changePassword(current_user_id(), $current, $new);
set_result($result, 'Password changed.');
redirect($result['success'] ? BASE_URL . 'views/account/my_account.php' : $back);
