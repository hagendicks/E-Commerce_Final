<?php
/*
 * AI Contribution: 10%
 * Independent Contribution: 90%
 *
 * AI-assisted section: Reviewing reusable product-grid composition.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
?>
<?php if (!$products): ?>
    <div class="empty-state">No products found.</div>
<?php else: ?>
    <div class="grid <?= e($gridClass ?? '') ?>">
        <?php foreach ($products as $product): ?>
            <?php require __DIR__ . '/product_card.php'; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
