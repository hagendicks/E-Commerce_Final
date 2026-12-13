<?php
/*
 * AI Contribution: 5%
 * Independent Contribution: 95%
 *
 * AI-assisted section: Reviewing the entry-point redirect/access guard or logout session flow.
 */
require_once __DIR__ . '/core/core.php';
require_post(BASE_URL . 'index.php');
$_SESSION = [];
session_destroy();
redirect(BASE_URL . 'index.php');
