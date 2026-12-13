<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing reusable product-card data presentation and action links.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
?>
<?php $detailUrl = BASE_URL . 'views/single_product.php?pro_id=' . (int) $product['product_id']; ?>
<article class="card product-card tile">
    <a class="tile-media" href="<?= $detailUrl ?>" aria-label="<?= e($product['product_title']) ?>">
        <?php if ($product['product_image']): ?>
            <img src="<?= BASE_URL ?>images/products/<?= e($product['product_image']) ?>" alt="<?= e($product['product_title']) ?>">
        <?php else: ?>
            <span class="tile-placeholder"><?= e(mb_substr($product['product_title'], 0, 1)) ?></span>
        <?php endif; ?>
    </a>
    <span class="tile-tag"><?= e($product['cat_name']) ?></span>
    <?php if ($product['product_stock'] < 1): ?>
        <span class="tile-tag tile-out">Sold out</span>
    <?php endif; ?>
    <div class="tile-info">
        <small><?= e($product['brand_name']) ?></small>
        <h3><a href="<?= $detailUrl ?>"><?= e($product['product_title']) ?></a></h3>
        <div class="tile-row">
            <span class="tile-price"><?= e(money($product['product_price'])) ?></span>
            <?php if ($product['product_stock'] > 0): ?>
                <form class="inline" method="post" action="<?= BASE_URL ?>actions/add_to_cart_action.php">
                    <?= csrf_field() ?>
                    <input type="hidden" name="add_cart" value="<?= (int) $product['product_id'] ?>">
                    <input type="hidden" name="qty" value="1">
                    <button class="tile-add" aria-label="Add <?= e($product['product_title']) ?> to cart" title="Add to cart">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</article>
