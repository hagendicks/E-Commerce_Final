<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing payment option and payment-status presentation.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/CartController.php';

require_login();
$orderId = $_GET['order_id'] ?? '';
if (!is_positive_int($orderId)) {
    redirect(BASE_URL . 'index.php');
}
$order = (new CartController())->getOrderById((int) $orderId, is_admin() ? null : current_user_id());
if (!$order) {
    set_error('Order not found.');
    redirect(BASE_URL . 'index.php');
}
$pageTitle = 'Order Confirmation';
require ROOT_PATH . 'views/layout/header.php';
?>
<h1>Thank you for your order</h1>
<div class="panel wide">
    <h2>Order #<?= (int) $order['order_id'] ?></h2>
    <?php require ROOT_PATH . 'views/layout/invoice.php'; ?>
    <a class="button" href="<?= BASE_URL ?>index.php">Continue Shopping</a>
</div>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
