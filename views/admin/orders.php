<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing order-list/detail rendering and status-action presentation.
 */
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/OrderController.php';

require_admin();
$orders = (new OrderController())->getAllOrders();
$pageTitle = 'Customer Orders';
require ROOT_PATH . 'views/layout/header.php';
?>
<div class="admin-container">
<h1>Customer Orders</h1>
<div class="table-wrap">
    <table>
        <tr><th>Order</th><th>Invoice</th><th>Customer</th><th>Phone</th><th>Date</th><th>Total</th><th>Status</th><th>Payment</th></tr>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><a href="<?= BASE_URL ?>views/admin/order_view.php?order_id=<?= (int) $order['order_id'] ?>">#<?= (int) $order['order_id'] ?></a></td>
                <td><?= (int) $order['invoice_no'] ?></td>
                <td><?= e($order['customer_name'] ?? 'Deleted account') ?></td>
                <td><?= e($order['customer_contact'] ?? '') ?></td>
                <td><?= e($order['order_date']) ?></td>
                <td><?= e(money($order['total_amount'])) ?></td>
                <td><?= e(label($order['order_status'])) ?></td>
                <td><?= e(label($order['payment_method'])) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</div>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
