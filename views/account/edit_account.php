<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing account-edit form population and safe field rendering.
 */
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/CustomerController.php';

require_login();
$customer = (new CustomerController())->getCustomerById(current_user_id());
$pageTitle = 'Edit Account';
require ROOT_PATH . 'views/layout/header.php';
?>
<h1>Edit Account</h1>
<form class="panel" id="edit-account-form" method="post" enctype="multipart/form-data" action="<?= BASE_URL ?>actions/update_account_action.php">
    <?= csrf_field() ?>
    <label>Full Name
        <input name="customer_name" maxlength="100" value="<?= e($customer['customer_name']) ?>" required>
    </label>
    <label>Email (cannot be changed)
        <input value="<?= e($customer['customer_email']) ?>" disabled>
    </label>
    <label>Country
        <select name="customer_country" required>
            <?php foreach (countries() as $country): ?>
                <option value="<?= e($country) ?>" <?= $customer['customer_country'] === $country ? 'selected' : '' ?>><?= e($country) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>City
        <input name="customer_city" maxlength="50" value="<?= e($customer['customer_city']) ?>" required>
    </label>
    <label>Contact Number
        <input type="tel" name="customer_contact" maxlength="15" value="<?= e($customer['customer_contact']) ?>" required>
    </label>
    <label>Address
        <input name="customer_address" maxlength="255" value="<?= e($customer['customer_address']) ?>" required>
    </label>
    <label>Profile Image (optional)
        <input type="file" name="customer_image" accept="image/jpeg,image/png,image/gif,image/webp">
    </label>
    <button>Save Changes</button>
    <a href="<?= BASE_URL ?>views/account/my_account.php">Cancel</a>
</form>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
