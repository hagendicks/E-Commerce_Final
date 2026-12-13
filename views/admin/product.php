<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing the admin product form/list rendering and edit/delete controls.
 */
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/ProductController.php';

require_admin();
$controller = new ProductController();
$editing = isset($_GET['edit_id']) && is_positive_int($_GET['edit_id']) ? $controller->getProductById((int) $_GET['edit_id']) : false;
$old = pull_old();
$values = $old ?: ($editing ?: []);
$categories = $controller->getAllCategories();
$brands = $controller->getAllBrands();
$products = $controller->getAllProducts();
$pageTitle = 'Products';
require ROOT_PATH . 'views/layout/header.php';
?>
<div class="admin-container">
<h1><?= $editing ? 'Edit Product' : 'Add Product' ?></h1>
<form class="panel" id="product-form" method="post" enctype="multipart/form-data" action="<?= BASE_URL ?>actions/<?= $editing ? 'update' : 'add' ?>_product_action.php">
    <?= csrf_field() ?>
    <?php if ($editing): ?>
        <input type="hidden" name="product_id" value="<?= (int) $editing['product_id'] ?>">
    <?php endif; ?>
    <label>Product Title
        <input name="product_title" maxlength="200" value="<?= e($values['product_title'] ?? '') ?>" required>
    </label>
    <label>Category
        <select name="product_cat" required>
            <option value="">Choose a category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['cat_id'] ?>" <?= (int) ($values['product_cat'] ?? 0) === (int) $category['cat_id'] ? 'selected' : '' ?>><?= e($category['cat_name']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Breed
        <select name="product_brand" required>
            <option value="">Choose a breed</option>
            <?php foreach ($brands as $brand): ?>
                <option value="<?= (int) $brand['brand_id'] ?>" <?= (int) ($values['product_brand'] ?? 0) === (int) $brand['brand_id'] ? 'selected' : '' ?>><?= e($brand['brand_name']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Price (<?= e(CURRENCY) ?>)
        <input type="number" name="product_price" min="0.01" step="0.01" value="<?= e($values['product_price'] ?? '') ?>" required>
    </label>
    <label>Stock
        <input type="number" name="product_stock" min="0" step="1" value="<?= e($values['product_stock'] ?? '0') ?>" required>
    </label>
    <label>Description
        <textarea name="product_desc"><?= e($values['product_desc'] ?? '') ?></textarea>
    </label>
    <label>Keywords
        <input name="product_keywords" maxlength="255" value="<?= e($values['product_keywords'] ?? '') ?>">
    </label>
    <label>Image
        <input type="file" name="product_image" accept="image/jpeg,image/png,image/gif,image/webp">
    </label>
    <?php if ($editing && $editing['product_image']): ?>
        <img class="thumb" src="<?= BASE_URL ?>images/products/<?= e($editing['product_image']) ?>" alt="">
    <?php endif; ?>
    <label class="check">
        <input type="checkbox" name="is_active" value="1" <?= !$values || !empty($values['is_active']) ? 'checked' : '' ?>>
        Visible in the shop
    </label>
    <button><?= $editing ? 'Update Product' : 'Add Product' ?></button>
    <?php if ($editing): ?>
        <a class="form-link" href="<?= BASE_URL ?>views/admin/product.php">Cancel Edit</a>
    <?php endif; ?>
</form>
<h2>Existing Products</h2>
<div class="table-wrap">
    <table>
        <tr><th>Title</th><th>Category</th><th>Breed</th><th>Price</th><th>Stock</th><th>Visible</th><th>Action</th></tr>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= e($product['product_title']) ?></td>
                <td><?= e($product['cat_name']) ?></td>
                <td><?= e($product['brand_name']) ?></td>
                <td><?= e(money($product['product_price'])) ?></td>
                <td><?= (int) $product['product_stock'] ?></td>
                <td><?= $product['is_active'] ? 'Yes' : 'No' ?></td>
                <td class="row-actions">
                    <a class="button light" href="<?= BASE_URL ?>views/admin/product.php?edit_id=<?= (int) $product['product_id'] ?>">Edit</a>
                    <form class="inline" method="post" action="<?= BASE_URL ?>actions/delete_product_action.php" data-confirm="Delete this product?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= (int) $product['product_id'] ?>">
                        <button class="danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</div>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
