<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing order-status validation and the controller call.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/OrderController.php';

require_admin();
$back = BASE_URL . 'views/admin/orders.php';
require_post($back);

$orderId = $_POST['order_id'] ?? '';
$status = clean($_POST['order_status'] ?? '');

if (!is_positive_int($orderId)) {
    set_error('Invalid order.');
    redirect($back);
}

$result = (new OrderController())->updateOrderStatus((int) $orderId, $status);

set_result($result, 'Order updated.');
redirect(BASE_URL . 'views/admin/order_view.php?order_id=' . (int) $orderId);
