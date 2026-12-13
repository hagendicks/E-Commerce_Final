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
$editing = isset($_GET['edit_id']) && is_positive_int($_GET['edit_id']) ? $controller->getCategoryById((int) $_GET['edit_id']) : false;
$rows = $controller->getAllCategories();
$pageTitle = 'Categorys';
require ROOT_PATH . 'views/layout/header.php';
?>
<div class="admin-container">
<h1><?= $editing ? 'Edit Category' : 'Add Category' ?></h1>
<form class="panel" id="category-form" method="post" action="<?= BASE_URL ?>actions/<?= $editing ? 'update' : 'add' ?>_category_action.php">
    <?= csrf_field() ?>
    <?php if ($editing): ?>
        <input type="hidden" name="cat_id" value="<?= (int) $editing['cat_id'] ?>">
    <?php endif; ?>
    <label>Category Name
        <input name="cat_name" maxlength="100" value="<?= e($editing['cat_name'] ?? '') ?>" required>
    </label>
    <button><?= $editing ? 'Update Category' : 'Add Category' ?></button>
    <?php if ($editing): ?>
        <a class="form-link" href="<?= BASE_URL ?>views/admin/category.php">Cancel Edit</a>
    <?php endif; ?>
</form>
<h2>Existing Categorys</h2>
<div class="table-wrap">
    <table>
        <tr><th>ID</th><th>Name</th><th>Action</th></tr>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= (int) $row['cat_id'] ?></td>
                <td><?= e($row['cat_name']) ?></td>
                <td class="row-actions">
                    <a class="button light" href="<?= BASE_URL ?>views/admin/category.php?edit_id=<?= (int) $row['cat_id'] ?>">Edit</a>
                    <form class="inline" method="post" action="<?= BASE_URL ?>actions/delete_category_action.php" data-confirm="Delete this category?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="cat_id" value="<?= (int) $row['cat_id'] ?>">
                        <button class="danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</div>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
