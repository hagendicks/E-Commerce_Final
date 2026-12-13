<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing the page-to-reusable farm CRUD component integration and record display.
 */
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/FarmController.php';

require_admin();
$entity = 'animal';
$page = 'animals';
require __DIR__ . '/_farm_crud.php';
