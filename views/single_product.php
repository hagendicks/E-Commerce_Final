<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing product-detail presentation and add-to-cart controls.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/ProductController.php';

$productId = $_GET['pro_id'] ?? '';
if (!is_positive_int($productId)) {
    redirect(BASE_URL . 'index.php');
}
$product = (new ProductController())->getProductById((int) $productId, true);
if (!$product) {
    set_error('That product was not found.');
    redirect(BASE_URL . 'index.php');
}

$pageTitle = $product['product_title'];
require ROOT_PATH . 'views/layout/header.php';
?>
<div class="product-detail">
    <div>
        <?php if ($product['product_image']): ?>
            <img class="large" src="<?= BASE_URL ?>images/products/<?= e($product['product_image']) ?>" alt="<?= e($product['product_title']) ?>">
        <?php else: ?>
            <div class="no-image large">No image</div>
        <?php endif; ?>
    </div>
    <div>
        <h1><?= e($product['product_title']) ?></h1>
        <p>Category: <a href="<?= BASE_URL ?>index.php?cat=<?= (int) $product['product_cat'] ?>"><?= e($product['cat_name']) ?></a></p>
        <p>Breed: <a href="<?= BASE_URL ?>index.php?brand=<?= (int) $product['product_brand'] ?>"><?= e($product['brand_name']) ?></a></p>
        <p class="price"><?= e(money($product['product_price'])) ?></p>
        <p><?= nl2br(e($product['product_desc'])) ?></p>
        <p class="muted">Keywords: <?= e($product['product_keywords']) ?></p>
        <?php if ($product['product_stock'] > 0): ?>
            <p><?= (int) $product['product_stock'] ?> in stock</p>
            <form method="post" action="<?= BASE_URL ?>actions/add_to_cart_action.php">
                <?= csrf_field() ?>
                <input type="hidden" name="add_cart" value="<?= (int) $product['product_id'] ?>">
                <label>Quantity
                    <input type="number" name="qty" value="1" min="1" max="<?= (int) $product['product_stock'] ?>">
                </label>
                <button>Add to Cart</button>
            </form>
        <?php else: ?>
            <p class="muted">Out of stock</p>
        <?php endif; ?>
    </div>
</div>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
