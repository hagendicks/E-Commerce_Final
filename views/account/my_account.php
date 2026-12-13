<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing account information retrieval and profile presentation.
 */
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/CustomerController.php';
require_once __DIR__ . '/../../controllers/OrderController.php';

require_login();
$customer = (new CustomerController())->getCustomerById(current_user_id());
$orders = (new OrderController())->getOrdersByCustomer(current_user_id());
$pageTitle = 'My Account';
require ROOT_PATH . 'views/layout/header.php';
?>
<h1>My Account</h1>
<div class="panel wide">
    <?php if ($customer['customer_image']): ?>
        <img class="avatar" src="<?= BASE_URL ?>images/customers/<?= e($customer['customer_image']) ?>" alt="">
    <?php endif; ?>
    <p><strong><?= e($customer['customer_name']) ?></strong></p>
    <p><?= e($customer['customer_email']) ?> | <?= e($customer['customer_contact']) ?></p>
    <p><?= e($customer['customer_address']) ?>, <?= e($customer['customer_city']) ?>, <?= e($customer['customer_country']) ?></p>
    <div class="button-row">
        <a class="button" href="<?= BASE_URL ?>views/account/edit_account.php">Edit Account</a>
        <a class="button light" href="<?= BASE_URL ?>views/account/change_pass.php">Change Password</a>
        <a class="button danger" href="<?= BASE_URL ?>views/account/delete_account.php">Delete Account</a>
    </div>
</div>
<h2>My Orders</h2>
<?php if (!$orders): ?>
    <p>You have not placed any orders yet.</p>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <tr><th>Order</th><th>Date</th><th>Total</th><th>Status</th><th>Payment</th></tr>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><a href="<?= BASE_URL ?>views/payment_success.php?order_id=<?= (int) $order['order_id'] ?>">#<?= (int) $order['order_id'] ?></a></td>
                    <td><?= e($order['order_date']) ?></td>
                    <td><?= e(money($order['total_amount'])) ?></td>
                    <td><?= e(label($order['order_status'])) ?></td>
                    <td><?= e(label($order['payment_method'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
