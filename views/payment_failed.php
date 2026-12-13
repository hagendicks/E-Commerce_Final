<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing payment option and payment-status presentation.
 */
require_once __DIR__ . '/../core/core.php';

require_login();
$pageTitle = 'Payment Failed';
require ROOT_PATH . 'views/layout/header.php';
?>
<h1>Payment Failed</h1>
<p>We could not complete your payment. Your cart has not been cleared.</p>
<a class="button" href="<?= BASE_URL ?>views/checkout.php">Try Again</a>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
