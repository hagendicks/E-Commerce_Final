<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing shared footer markup and common script inclusion.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
?>
</main>
<?php
$miniCartHidden = ['cart.php', 'checkout.php', 'payment.php', 'payment_success.php', 'payment_failed.php'];
$showMiniCart = !in_array(basename($_SERVER['PHP_SELF']), $miniCartHidden, true) && strpos(str_replace('\\', '/', $_SERVER['PHP_SELF']), '/views/admin/') === false;
?>
<?php if ($showMiniCart): ?>
    <a class="mini-cart" href="<?= BASE_URL ?>views/cart.php" aria-label="View your cart">
        <span class="mini-cart-icon">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="20" r="1.4"></circle>
                <circle cx="18" cy="20" r="1.4"></circle>
                <path d="M2 3h3l2.6 12.2a1.6 1.6 0 0 0 1.6 1.3h8.6a1.6 1.6 0 0 0 1.6-1.2L21 8H6"></path>
            </svg>
            <span class="mini-cart-count" data-cart-count><?= (int) $cartCount ?></span>
        </span>
        <span class="mini-cart-text">
            <small>Your basket</small>
            <strong data-cart-total><?= e(money($cartTotal)) ?></strong>
        </span>
    </a>
<?php endif; ?>
<footer class="site-footer">
    <div class="footer-grid">
        <div>
            <h3><?= e(SITE_NAME) ?></h3>
            <p>Healthy chickens, guinea fowls, rabbits and farm-fresh eggs, raised with care in Dodowa, Ghana. Owned by Mr Ezekiel Dickson.</p>
        </div>
        <div>
            <h3>Shop</h3>
            <a href="<?= BASE_URL ?>views/all_products.php">All Products</a>
            <a href="<?= BASE_URL ?>views/about.php">About Us</a>
            <a href="<?= BASE_URL ?>views/cart.php">Your Cart</a>
        </div>
        <div>
            <h3>Account</h3>
            <?php if (is_logged_in()): ?>
                <a href="<?= BASE_URL ?>views/account/my_account.php">My Account</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>views/login.php">Login</a>
                <a href="<?= BASE_URL ?>views/register.php">Create an account</a>
            <?php endif; ?>
        </div>
        <div>
            <h3>Contact</h3>
            <a href="tel:0549504944">0549504944</a>
            <span>Dodowa, Ghana</span>
        </div>
    </div>
    <p class="footer-copy">&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</p>
</footer>
</body>
</html>
