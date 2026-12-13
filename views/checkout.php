<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing checkout form fields and order/delivery summary presentation.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/CartController.php';
require_once __DIR__ . '/../controllers/CustomerController.php';

require_login();
$cart = new CartController();
$items = $cart->getCartItems(get_ip());
if (!$items) {
    set_error('Your cart is empty.');
    redirect(BASE_URL . 'views/cart.php');
}
$total = $cart->getCartTotal(get_ip());
$customer = (new CustomerController())->getCustomerById(current_user_id());
$pageTitle = 'Checkout';
require ROOT_PATH . 'views/layout/header.php';
?>
<h1>Checkout</h1>
<div class="panel">
    <ul>
        <?php foreach ($items as $item): ?>
            <li><?= (int) $item['qty'] ?> x <?= e($item['product_title']) ?>: <?= e(money($item['line_total'])) ?></li>
        <?php endforeach; ?>
    </ul>
    <p><strong>Total: <?= e(money($total)) ?></strong></p>
    <form id="checkout-form" method="post" action="<?= BASE_URL ?>actions/checkout_action.php">
        <?= csrf_field() ?>
        <label>Delivery Address
            <input name="delivery_address" maxlength="255" value="<?= e($customer['customer_address'] ?? '') ?>" required>
        </label>
        <label>Payment Method
            <select name="payment_method" required>
                <option value="paystack">Pay online (Paystack)</option>
                <option value="cash_on_delivery">Cash on Delivery</option>
            </select>
        </label>
        <button>Continue</button>
    </form>
</div>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
