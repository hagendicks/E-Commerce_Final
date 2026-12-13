<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing order-list/detail rendering and status-action presentation.
 */
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/CartController.php';

require_admin();
$orderId = $_GET['order_id'] ?? '';
if (!is_positive_int($orderId)) {
    redirect(BASE_URL . 'views/admin/orders.php');
}
$order = (new CartController())->getOrderById((int) $orderId);
if (!$order) {
    set_error('Order not found.');
    redirect(BASE_URL . 'views/admin/orders.php');
}
$pageTitle = 'Order #' . $order['order_id'];
require ROOT_PATH . 'views/layout/header.php';
?>
<div class="admin-container">
<h1>Order #<?= (int) $order['order_id'] ?></h1>
<p>Customer: <?= e($order['customer_name'] ?? 'Deleted account') ?> (<?= e($order['customer_contact'] ?? '') ?>)</p>
<div class="panel wide">
    <?php require ROOT_PATH . 'views/layout/invoice.php'; ?>
</div>
<?php if ($order['order_status'] !== 'cancelled'): ?>
    <form class="panel" id="order-status-form" method="post" action="<?= BASE_URL ?>actions/update_order_action.php">
        <?= csrf_field() ?>
        <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
        <label>Order Status
            <select name="order_status">
                <?php foreach (['pending', 'paid', 'delivered', 'cancelled'] as $status): ?>
                    <option value="<?= $status ?>" <?= $order['order_status'] === $status ? 'selected' : '' ?>><?= e(label($status)) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button>Update Order</button>
    </form>
<?php endif; ?>
<a class="form-link" href="<?= BASE_URL ?>views/admin/orders.php">Back to orders</a>
</div>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
