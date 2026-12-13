<?php
/*
 * AI Contribution: 10%
 * Independent Contribution: 90%
 *
 * AI-assisted section: Reviewing the page-to-reusable farm CRUD component integration and record display.
 */
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/FarmController.php';

require_admin();
$entity = 'movement';
$page = 'movements';
require __DIR__ . '/_farm_crud.php';
