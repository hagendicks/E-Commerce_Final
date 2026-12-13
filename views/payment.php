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
if (empty($_SESSION['checkout_address'])) {
    redirect(BASE_URL . 'views/checkout.php');
}
$cart = new CartController();
$items = $cart->getCartItems(get_ip());
if (!$items) {
    redirect(BASE_URL . 'views/cart.php');
}
$total = $cart->getCartTotal(get_ip());
$pageTitle = 'Payment';
require ROOT_PATH . 'views/layout/header.php';
?>
<h1>Payment</h1>
<div class="panel">
    <ul>
        <?php foreach ($items as $item): ?>
            <li><?= (int) $item['qty'] ?> x <?= e($item['product_title']) ?> @ <?= e(money($item['product_price'])) ?></li>
        <?php endforeach; ?>
    </ul>
    <p><strong>Total: <?= e(money($total)) ?></strong></p>
    <p>Deliver to: <?= e($_SESSION['checkout_address']) ?></p>
    <button type="button" id="pay-button">Pay <?= e(money($total)) ?></button>
</div>
<script src="https://js.paystack.co/v1/inline.js"></script>
<script nonce="<?= e(csp_nonce()) ?>">
document.getElementById('pay-button').addEventListener('click', function () {
    var handler = PaystackPop.setup({
        key: <?= json_encode(PAYSTACK_PUBLIC_KEY, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        email: <?= json_encode($_SESSION['customer_email'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        amount: <?= (int) round($total * 100) ?>,
        currency: <?= json_encode(CURRENCY, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        callback: function (response) {
            window.location = <?= json_encode(BASE_URL . 'actions/process_payment_action.php?ref=', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?> + encodeURIComponent(response.reference);
        },
        onClose: function () {
            alert('Payment cancelled.');
        }
    });
    handler.openIframe();
});
</script>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
