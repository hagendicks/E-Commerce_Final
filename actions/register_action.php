<?php
/*
 * AI Contribution: 10%
 * Independent Contribution: 90%
 *
 * AI-assisted section: Reviewing the registration flow, input validation, password hashing, duplicate-email checks, and account creation.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/CustomerController.php';

$back = BASE_URL . 'views/register.php';
require_post($back);

$data = [
    'name' => clean($_POST['customer_name'] ?? ''),
    'email' => strtolower(clean($_POST['customer_email'] ?? '')),
    'password' => is_string($_POST['customer_pass'] ?? null) ? $_POST['customer_pass'] : '',
    'country' => clean($_POST['customer_country'] ?? ''),
    'city' => clean($_POST['customer_city'] ?? ''),
    'contact' => clean($_POST['customer_contact'] ?? ''),
    'address' => clean($_POST['customer_address'] ?? ''),
];

$confirm = is_string($_POST['confirm_pass'] ?? null) ? $_POST['confirm_pass'] : '';

$errors = [];
if (mb_strlen($data['name']) < 2 || mb_strlen($data['name']) > 100) {
    $errors[] = 'Full name must be between 2 and 100 characters.';
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 100) {
    $errors[] = 'Enter a valid email address of at most 100 characters.';
}
$controller = new CustomerController();
foreach ($controller->passwordProblems($data['password'], [$data['name'], $data['email']]) as $problem) {
    $errors[] = $problem;
}
if ($data['password'] !== $confirm) {
    $errors[] = 'The passwords do not match.';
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

if ($errors) {
    remember_input($_POST);
    set_error(implode(' ', $errors));
    redirect($back);
}

$result = $controller->register($data);

if (!$result['success']) {
    remember_input($_POST);
    set_error($result['error']);
    redirect($back);
}

$_SESSION['login_email'] = $data['email'];
set_success('Account created successfully. Please log in.');
redirect(BASE_URL . 'views/login.php');
