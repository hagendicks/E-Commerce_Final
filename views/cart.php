<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing cart item display, quantity controls, and total presentation.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/CartController.php';

$controller = new CartController();
$items = $controller->getCartItems(get_ip());
$total = $controller->getCartTotal(get_ip());
$count = count($items);
$pageTitle = 'Your Cart';
require ROOT_PATH . 'views/layout/header.php';
?>
<h1>Your Cart <span class="cart-heading-count" id="cart-heading-count"><?= $count ? '(' . $count . ($count === 1 ? ' item)' : ' items)') : '' ?></span></h1>
<?php if (!$items): ?>
    <div class="cart-empty">
        <div class="cart-empty-icon">&#128722;</div>
        <h2>Your cart is empty</h2>
        <p>Browse our chickens, guinea fowls, rabbits and fresh eggs and add something you like.</p>
        <a class="button" href="<?= BASE_URL ?>views/all_products.php">Start Shopping</a>
    </div>
<?php else: ?>
    <div class="cart-layout" id="cart-layout">
        <section class="cart-items" id="cart-items" aria-label="Items in your cart">
            <?php foreach ($items as $item): ?>
                <article class="cart-item" data-product-id="<?= (int) $item['p_id'] ?>">
                    <a class="cart-item-image" href="<?= BASE_URL ?>views/single_product.php?pro_id=<?= (int) $item['p_id'] ?>">
                        <?php if ($item['product_image']): ?>
                            <img src="<?= BASE_URL ?>images/products/<?= e($item['product_image']) ?>" alt="<?= e($item['product_title']) ?>">
                        <?php else: ?>
                            <span class="no-image">No image</span>
                        <?php endif; ?>
                    </a>
                    <div class="cart-item-info">
                        <a class="cart-item-title" href="<?= BASE_URL ?>views/single_product.php?pro_id=<?= (int) $item['p_id'] ?>"><?= e($item['product_title']) ?></a>
                        <span class="cart-item-price"><?= e(money($item['product_price'])) ?> each</span>
                        <span class="cart-item-stock"><?= (int) $item['product_stock'] ?> in stock</span>
                    </div>
                    <div class="qty-stepper">
                        <button type="button" class="stepper-btn" data-step="-1" aria-label="Decrease quantity">&minus;</button>
                        <input type="hidden" form="update-form" name="update[]" value="<?= (int) $item['p_id'] ?>">
                        <input class="qty-input" type="number" form="update-form" name="qty[]" value="<?= (int) $item['qty'] ?>"  data-last="<?= (int) $item['qty'] ?>" min="1" max="<?= (int) $item['product_stock'] ?>" aria-label="Quantity">
                        <button type="button" class="stepper-btn" data-step="1" aria-label="Increase quantity">+</button>
                    </div>
                    <div class="cart-item-total" data-line-total><?= e(money($item['line_total'])) ?></div>
                    <form class="remove-form" method="post" action="<?= BASE_URL ?>actions/remove_from_cart_action.php" data-confirm="Remove <?= e($item['product_title']) ?> from your cart?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="remove[]" value="<?= (int) $item['p_id'] ?>">
                        <button class="remove-btn" aria-label="Remove <?= e($item['product_title']) ?>" title="Remove">&times;</button>
                    </form>
                </article>
            <?php endforeach; ?>
            <form id="update-form" class="no-js-only" method="post" action="<?= BASE_URL ?>actions/update_qty_action.php">
                <?= csrf_field() ?>
                <button>Update Quantity</button>
            </form>
        </section>
        <aside class="cart-summary">
            <h2>Order Summary</h2>
            <div class="summary-row"><span>Items</span><strong data-summary-count><?= $count ?> <?= $count === 1 ? 'item' : 'items' ?></strong></div>
            <div class="summary-row"><span>Delivery</span><span>Arranged at checkout</span></div>
            <div class="summary-row summary-total"><span>Total</span><strong data-summary-total><?= e(money($total)) ?></strong></div>
            <a class="button checkout-btn" href="<?= BASE_URL ?>views/checkout.php">Proceed to Checkout</a>
            <a class="form-link" href="<?= BASE_URL ?>views/all_products.php">&larr; Continue Shopping</a>
        </aside>
    </div>
    <template id="empty-cart-template">
        <div class="cart-empty">
            <div class="cart-empty-icon">&#128722;</div>
            <h2>Your cart is empty</h2>
            <p>Browse our chickens, guinea fowls, rabbits and fresh eggs and add something you like.</p>
            <a class="button" href="<?= BASE_URL ?>views/all_products.php">Start Shopping</a>
        </div>
    </template>
<?php endif; ?>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
