<?php
/*
 * AI Contribution: 25%
 * Independent Contribution: 75%
 *
 * AI-assisted section: Reviewing the reusable dynamic farm-record form/table rendering based on entity definitions.
 */
$controller = new FarmController();
$definition = $controller->getDefinition($entity);
$editId = isset($_GET['edit_id']) && is_positive_int($_GET['edit_id']) ? (int) $_GET['edit_id'] : 0;
$record = ($editId && $definition['actions']['edit']) ? $controller->getEntityById($entity, $editId) : false;
if (!$record) {
    $editId = 0;
}
$old = pull_old();
$values = $old ?: ($record ?: []);
$fields = $controller->getFormFields($entity, $editId > 0);
$rows = $controller->getEntityRows($entity);
$pageUrl = BASE_URL . 'views/admin/' . $page . '.php';
$pageTitle = $definition['title'];
require ROOT_PATH . 'views/layout/header.php';
?>
<div class="admin-container">
<h1><?= $editId ? 'Edit' : 'Add' ?> &mdash; <?= e($definition['title']) ?></h1>
<form class="panel" id="<?= e($entity) ?>-form" method="post" action="<?= BASE_URL ?>actions/save_<?= e($entity) ?>_action.php">
    <?= csrf_field() ?>
    <?php if ($editId): ?>
        <input type="hidden" name="record_id" value="<?= $editId ?>">
    <?php endif; ?>
    <?php foreach ($fields as $name => $field): ?>
        <?php $value = $values[$name] ?? ''; $required = !empty($field['required']) ? 'required' : ''; ?>
        <label><?= e($field['label']) ?>
            <?php if ($field['type'] === 'textarea'): ?>
                <textarea name="<?= e($name) ?>" <?= $required ?>><?= e($value) ?></textarea>
            <?php elseif ($field['type'] === 'select'): ?>
                <select name="<?= e($name) ?>" <?= $required ?>>
                    <?php if (!$value && count($field['options']) > 1): ?>
                        <option value="">Choose</option>
                    <?php endif; ?>
                    <?php foreach ($field['options'] as $key => $text): ?>
                        <option value="<?= e($key) ?>" <?= (string) $key === (string) $value ? 'selected' : '' ?>><?= e($text) ?></option>
                    <?php endforeach; ?>
                </select>
            <?php elseif ($field['type'] === 'integer'): ?>
                <input type="number" name="<?= e($name) ?>" min="<?= (int) ($field['min'] ?? 0) ?>" step="1" value="<?= e($value) ?>" <?= $required ?>>
            <?php elseif ($field['type'] === 'decimal'): ?>
                <input type="number" name="<?= e($name) ?>" min="0" step="0.01" value="<?= e($value) ?>" <?= $required ?>>
            <?php elseif ($field['type'] === 'date'): ?>
                <input type="date" name="<?= e($name) ?>" value="<?= e($value !== '' ? $value : ($required && $entity === 'movement' ? date('Y-m-d') : '')) ?>" <?= $required ?>>
            <?php else: ?>
                <input name="<?= e($name) ?>" maxlength="<?= (int) ($field['max'] ?? 255) ?>" value="<?= e($value) ?>" <?= $required ?>>
            <?php endif; ?>
        </label>
    <?php endforeach; ?>
    <button><?= $editId ? 'Save Changes' : 'Add Record' ?></button>
    <?php if ($editId): ?>
        <a class="form-link" href="<?= e($pageUrl) ?>">Cancel Edit</a>
    <?php endif; ?>
</form>
<h2>Existing Records</h2>
<div class="table-wrap">
    <table>
        <tr>
            <?php foreach ($definition['columns'] as $heading): ?>
                <th><?= e($heading) ?></th>
            <?php endforeach; ?>
            <?php if ($definition['actions']['edit'] || $definition['actions']['delete']): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>
        <?php foreach ($rows as $row): ?>
            <tr>
                <?php foreach (array_keys($definition['columns']) as $column): ?>
                    <td><?= e(in_array($column, $definition['labelled'], true) ? label($row[$column]) : $row[$column]) ?></td>
                <?php endforeach; ?>
                <?php if ($definition['actions']['edit'] || $definition['actions']['delete']): ?>
                    <td class="row-actions">
                        <?php if ($definition['actions']['edit']): ?>
                            <a class="button light" href="<?= e($pageUrl) ?>?edit_id=<?= (int) $row[$definition['pk']] ?>">Edit</a>
                        <?php endif; ?>
                        <?php if ($definition['actions']['delete']): ?>
                            <form class="inline" method="post" action="<?= BASE_URL ?>actions/delete_<?= e($entity) ?>_action.php" data-confirm="Delete this record?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="record_id" value="<?= (int) $row[$definition['pk']] ?>">
                                <button class="danger">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</div>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
