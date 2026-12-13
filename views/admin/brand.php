<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing the admin CRUD form/list rendering and validation feedback.
 */
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/ProductController.php';

require_admin();
$controller = new ProductController();
$editing = isset($_GET['edit_id']) && is_positive_int($_GET['edit_id']) ? $controller->getBrandById((int) $_GET['edit_id']) : false;
$rows = $controller->getAllBrands();
$pageTitle = 'Breeds';
require ROOT_PATH . 'views/layout/header.php';
?>
<div class="admin-container">
<h1><?= $editing ? 'Edit Breed' : 'Add Breed' ?></h1>
<form class="panel" id="brand-form" method="post" action="<?= BASE_URL ?>actions/<?= $editing ? 'update' : 'add' ?>_brand_action.php">
    <?= csrf_field() ?>
    <?php if ($editing): ?>
        <input type="hidden" name="brand_id" value="<?= (int) $editing['brand_id'] ?>">
    <?php endif; ?>
    <label>Breed Name
        <input name="brand_name" maxlength="100" value="<?= e($editing['brand_name'] ?? '') ?>" required>
    </label>
    <button><?= $editing ? 'Update Breed' : 'Add Breed' ?></button>
    <?php if ($editing): ?>
        <a class="form-link" href="<?= BASE_URL ?>views/admin/brand.php">Cancel Edit</a>
    <?php endif; ?>
</form>
<h2>Existing Breeds</h2>
<div class="table-wrap">
    <table>
        <tr><th>ID</th><th>Name</th><th>Action</th></tr>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= (int) $row['brand_id'] ?></td>
                <td><?= e($row['brand_name']) ?></td>
                <td class="row-actions">
                    <a class="button light" href="<?= BASE_URL ?>views/admin/brand.php?edit_id=<?= (int) $row['brand_id'] ?>">Edit</a>
                    <form class="inline" method="post" action="<?= BASE_URL ?>actions/delete_brand_action.php" data-confirm="Delete this brand?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="brand_id" value="<?= (int) $row['brand_id'] ?>">
                        <button class="danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</div>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
