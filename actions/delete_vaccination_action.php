<?php
/*
 * AI Contribution: 0%
 * Independent Contribution: 100%
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/FarmController.php';

require_admin();
$back = BASE_URL . 'views/admin/vaccinations.php';
require_post($back);

$id = $_POST['record_id'] ?? '';
if (!is_positive_int($id)) {
    set_error('Invalid record.');
    redirect($back);
}

$result = (new FarmController())->deleteEntity('vaccination', (int) $id);

set_result($result, 'Record deleted.');
redirect($back);
