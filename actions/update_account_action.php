<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing account-update validation and secure password/account handling.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/CustomerController.php';

require_login();
$back = BASE_URL . 'views/account/edit_account.php';
require_post($back);

$data = [
    'name' => clean($_POST['customer_name'] ?? ''),
    'country' => clean($_POST['customer_country'] ?? ''),
    'city' => clean($_POST['customer_city'] ?? ''),
    'contact' => clean($_POST['customer_contact'] ?? ''),
    'address' => clean($_POST['customer_address'] ?? ''),
];

$errors = [];
if (mb_strlen($data['name']) < 2 || mb_strlen($data['name']) > 100) {
    $errors[] = 'Full name must be between 2 and 100 characters.';
}
if (!in_array($data['country'], countries(), true)) {
    $errors[] = 'Choose a country.';
}
if ($data['city'] === '' || mb_strlen($data['city']) > 50) {
    $errors[] = 'City is required and must be at most 50 characters.';
}
if (!preg_match('/^[0-9+\-\s]{7,15}$/', $data['contact'])) {
    $errors[] = 'Enter a valid contact number.';
}
if ($data['address'] === '' || mb_strlen($data['address']) > 255) {
    $errors[] = 'Address is required and must be at most 255 characters.';
}

$image = null;
if (!$errors && !empty($_FILES['customer_image']['name'])) {
    $upload = upload_image('customer_image', ROOT_PATH . 'images/customers/');
    if ($upload['success']) {
        $image = $upload['filename'];
    } else {
        $errors[] = $upload['error'];
    }
}

if ($errors) {
    set_error(implode(' ', $errors));
    redirect($back);
}

(new CustomerController())->updateAccount(current_user_id(), $data, $image);
$_SESSION['customer_name'] = $data['name'];
set_success('Account updated.');
redirect(BASE_URL . 'views/account/my_account.php');
