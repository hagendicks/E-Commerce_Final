<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing login form structure and error-message presentation.
 */
require_once __DIR__ . '/../core/core.php';

if (is_logged_in()) {
    redirect(BASE_URL . 'index.php');
}
$loginEmail = $_SESSION['login_email'] ?? '';
unset($_SESSION['login_email']);
$pageTitle = 'Login';
require ROOT_PATH . 'views/layout/header.php';
?>
<form class="panel auth" id="login-form" method="post" action="<?= BASE_URL ?>actions/login_action.php">
    <h1>Login</h1>
    <?= csrf_field() ?>
    <label>Email
        <input type="email" name="customer_email" value="<?= e($loginEmail) ?>" required>
    </label>
    <label>Password
        <input type="password" name="customer_pass" required>
    </label>
    <button>Login</button>
    <p>New here? <a href="<?= BASE_URL ?>views/register.php">Register</a></p>
</form>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
