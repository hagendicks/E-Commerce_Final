<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing invoice data presentation and safe output formatting.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
?>
<p>Invoice No: <strong><?= (int) $order['invoice_no'] ?></strong> | Date: <?= e($order['order_date']) ?></p>
<p>Status: <strong><?= e(label($order['order_status'])) ?></strong> | Payment: <?= e(label($order['payment_method'])) ?><?= $order['payment_reference'] ? ' (Ref: ' . e($order['payment_reference']) . ')' : '' ?></p>
<p>Deliver to: <?= e($order['delivery_address']) ?></p>
<div class="table-wrap">
    <table>
        <tr><th>Product</th><th>Quantity</th><th>Unit Price</th><th>Subtotal</th></tr>
        <?php foreach ($order['items'] as $item): ?>
            <tr>
                <td><?= e($item['product_title']) ?></td>
                <td><?= (int) $item['qty'] ?></td>
                <td><?= e(money($item['unit_price'])) ?></td>
                <td><?= e(money($item['qty'] * $item['unit_price'])) ?></td>
            </tr>
        <?php endforeach; ?>
        <tr><th colspan="3">Total</th><th><?= e(money($order['total_amount'])) ?></th></tr>
    </table>
</div>
