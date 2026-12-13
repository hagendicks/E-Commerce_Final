<?php
/*
 * AI Contribution: 10%
 * Independent Contribution: 90%
 *
 * AI-assisted section: Reviewing record-ID/input validation and the correct farm-controller operation.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/FarmController.php';

require_admin();
$back = BASE_URL . 'views/admin/animals.php';
require_post($back);

$controller = new FarmController();
$id = (int) ($_POST['record_id'] ?? 0);
$data = [];
foreach ($controller->getFieldNames('animal') as $name) {
    $data[$name] = clean($_POST[$name] ?? '');
}

$result = $controller->saveEntity('animal', $id, $data, current_user_id());

if (!$result['success']) {
    remember_input($_POST);
}
set_result($result, 'Record saved.');
redirect($result['success'] || $id === 0 ? $back : $back . '?edit_id=' . $id);
