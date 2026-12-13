<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing the account-deletion confirmation and secure POST form.
 */
require_once __DIR__ . '/../../core/core.php';

require_login();
$pageTitle = 'Delete Account';
require ROOT_PATH . 'views/layout/header.php';
?>
<h1>Delete Account</h1>
<form class="panel" id="delete-account-form" method="post" action="<?= BASE_URL ?>actions/delete_account_action.php" data-confirm="This permanently deletes your account. Continue?">
    <?= csrf_field() ?>
    <p>This permanently deletes your account. Your past orders are kept for the farm's records.</p>
    <label>Enter your password to confirm
        <input type="password" name="password" required>
    </label>
    <button class="danger">Delete My Account</button>
    <a href="<?= BASE_URL ?>views/account/my_account.php">Cancel</a>
</form>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
