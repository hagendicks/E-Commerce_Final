<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing the password-change form and password-rule feedback.
 */
require_once __DIR__ . '/../../core/core.php';

require_login();
$pageTitle = 'Change Password';
require ROOT_PATH . 'views/layout/header.php';
?>
<h1>Change Password</h1>
<form class="panel" id="change-pass-form" method="post" action="<?= BASE_URL ?>actions/change_pass_action.php">
    <?= csrf_field() ?>
    <label>Current Password
        <input type="password" name="current_pass" required>
    </label>
    <label>New Password
        <input type="password" id="new_pass" name="new_pass" minlength="12" autocomplete="new-password" required>
    </label>
    <label>Confirm New Password
        <input type="password" name="confirm_pass" minlength="12" autocomplete="new-password" required>
    </label>
    <?php require ROOT_PATH . 'views/layout/password_rules.php'; ?>
    <button>Change Password</button>
    <a href="<?= BASE_URL ?>views/account/my_account.php">Cancel</a>
</form>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
