<?php
/*
 * AI Contribution: 5%
 * Independent Contribution: 95%
 *
 * AI-assisted section: Reviewing reusable password requirement display.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
?>
<div class="password-requirements">
    <strong>Password requirements</strong>
    <ul>
        <li>At least 12 characters, ideally random (a password manager can generate one)</li>
        <li>Lowercase (a-z), uppercase (A-Z), numbers (0-9) and symbols (!@#$%^&amp;*)</li>
        <li>No predictable patterns such as a capitalised word followed by 123!</li>
        <li>No sequences (abcd, 1234, qwerty), repeats (aaa) or your name or email</li>
    </ul>
</div>
