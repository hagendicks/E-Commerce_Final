<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing shared navigation, session-aware links, and page-wide layout structure.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../../core/core.php';
require_once __DIR__ . '/../../controllers/CartController.php';

$cartSummary = new CartController();
$cartCount = $cartSummary->getCartCount(get_ip());
$cartTotal = $cartSummary->getCartTotal(get_ip());
$pageTitle = $pageTitle ?? SITE_NAME;
$cssFile = ROOT_PATH . 'css/style.css';
$cssVersion = file_exists($cssFile) ? filemtime($cssFile) : time();
$jsFile = ROOT_PATH . 'js/app.js';
$jsVersion = file_exists($jsFile) ? filemtime($jsFile) : time();
$flashError = $_SESSION['error'] ?? null;
$flashSuccess = $_SESSION['success'] ?? null;
unset($_SESSION['error'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>
    <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>images/brand/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= BASE_URL ?>images/brand/favicon-32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= BASE_URL ?>images/brand/favicon-192.png">
    <link rel="apple-touch-icon" href="<?= BASE_URL ?>images/brand/apple-touch-icon.png">
    <script nonce="<?= e(csp_nonce()) ?>">try { if (localStorage.getItem('sidebarCollapsed') === '1') { document.documentElement.classList.add('sidebar-collapsed'); } } catch (error) {}</script>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css?v=<?= $cssVersion ?>">
    <script src="<?= BASE_URL ?>js/app.js?v=<?= $jsVersion ?>" defer></script>
</head>
<body data-cart-api="<?= BASE_URL ?>api/cart_api.php">
<header class="site-header">
    <div class="container nav-container">
        <a class="logo-link" href="<?= BASE_URL ?>index.php"><img class="logo-mark" src="<?= BASE_URL ?>images/brand/favicon-32.png" alt="" width="28" height="28"><?= e(SITE_NAME) ?></a>
        <form class="header-search" method="get" action="<?= BASE_URL ?>views/search_results.php">
            <input type="search" name="user_query" placeholder="Search products..." value="<?= e($_GET['user_query'] ?? '') ?>" aria-label="Search products" autocomplete="off" required>
            <button>Search</button>
        </form>
        <nav>
            <a href="<?= BASE_URL ?>index.php">Home</a>
            <a href="<?= BASE_URL ?>views/all_products.php">All Products</a>
            <a href="<?= BASE_URL ?>views/about.php">About</a>
            <?php if (is_logged_in()): ?>
                <span class="welcome">Welcome <?= e($_SESSION['customer_name']) ?></span>
                <a href="<?= BASE_URL ?>views/account/my_account.php">My Account</a>
                <form method="post" action="<?= BASE_URL ?>logout.php">
                    <?= csrf_field() ?>
                    <button class="link">Logout</button>
                </form>
            <?php else: ?>
                <a href="<?= BASE_URL ?>views/register.php">Register</a>
                <a href="<?= BASE_URL ?>views/login.php">Login</a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>views/cart.php" class="cart-icon" aria-label="Shopping cart" title="Go to cart">
                <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="20" r="1.4"></circle>
                    <circle cx="18" cy="20" r="1.4"></circle>
                    <path d="M2 3h3l2.6 12.2a1.6 1.6 0 0 0 1.6 1.3h8.6a1.6 1.6 0 0 0 1.6-1.2L21 8H6"></path>
                </svg>
                <span class="cart-badge" data-cart-count><?= (int) $cartCount ?></span>
            </a>
        </nav>
    </div>
</header>
<?php require ROOT_PATH . 'views/layout/sidebar.php'; ?>
<main>
    <div class="toast-root" id="toastRoot" aria-live="polite"></div>
    <?php if ($flashSuccess): ?>
        <p class="flash success"><?= e($flashSuccess) ?></p>
    <?php endif; ?>
    <?php if ($flashError): ?>
        <p class="flash error"><?= e($flashError) ?></p>
    <?php endif; ?>
