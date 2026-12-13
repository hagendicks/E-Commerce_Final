<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing registration form fields and validation guidance.
 */
require_once __DIR__ . '/../core/core.php';

if (is_logged_in()) {
    redirect(BASE_URL . 'index.php');
}
$old = pull_old();
$pageTitle = 'Register';
require ROOT_PATH . 'views/layout/header.php';
?>
<form class="panel auth" id="register-form" method="post" action="<?= BASE_URL ?>actions/register_action.php">
    <h1>Create an Account</h1>
    <?= csrf_field() ?>
    <label>Full Name
        <input name="customer_name" maxlength="100" value="<?= e($old['customer_name'] ?? '') ?>" required>
    </label>
    <label>Email
        <input type="email" name="customer_email" maxlength="100" value="<?= e($old['customer_email'] ?? '') ?>" required>
    </label>
    <label>Password
        <input type="password" name="customer_pass" minlength="12" autocomplete="new-password" required>
    </label>
    <label>Confirm Password
        <input type="password" name="confirm_pass" minlength="12" autocomplete="new-password" required>
    </label>
    <?php require ROOT_PATH . 'views/layout/password_rules.php'; ?>
    <label>Country
        <select name="customer_country" required>
            <option value="">Choose a country</option>
            <?php foreach (countries() as $country): ?>
                <option value="<?= e($country) ?>" <?= ($old['customer_country'] ?? '') === $country ? 'selected' : '' ?>><?= e($country) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>City
        <input name="customer_city" maxlength="50" value="<?= e($old['customer_city'] ?? '') ?>" required>
    </label>
    <label>Contact Number
        <input type="tel" name="customer_contact" maxlength="15" value="<?= e($old['customer_contact'] ?? '') ?>" required>
    </label>
    <label>Address
        <input name="customer_address" maxlength="255" value="<?= e($old['customer_address'] ?? '') ?>" required>
    </label>
    <button>Register</button>
    <p>Already have an account? <a href="<?= BASE_URL ?>views/login.php">Login</a></p>
</form>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
