<?php
/*
 * AI Contribution: 5%
 * Independent Contribution: 95%
 *
 * AI-assisted section: Reviewing record-ID/input validation and the correct farm-controller operation.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/FarmController.php';

require_admin();
$back = BASE_URL . 'views/admin/animals.php';
require_post($back);

$id = $_POST['record_id'] ?? '';
if (!is_positive_int($id)) {
    set_error('Invalid record.');
    redirect($back);
}

$result = (new FarmController())->deleteEntity('animal', (int) $id);

set_result($result, 'Record deleted.');
redirect($back);
