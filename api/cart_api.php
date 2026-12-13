<?php
/*
 * AI Contribution: 25%
 * Independent Contribution: 75%
 *
 * AI-assisted section: Reviewing the JSON cart API flow, request validation, and consistent response handling.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/CartController.php';

set_exception_handler(function ($exception) {
    log_error($exception->getMessage() . ' in ' . $exception->getFile() . ':' . $exception->getLine());
    json_response(['success' => false, 'error' => 'The server could not process your request. Please refresh the page and try again.'], 500);
});

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    json_response(['success' => false, 'error' => 'POST request required.'], 405);
}
if (!csrf_valid()) {
    json_response(['success' => false, 'error' => 'Your session expired. Please refresh the page.'], 419);
}

$action = clean($_POST['action'] ?? '');
$productId = $_POST['product_id'] ?? '';
$qty = $_POST['qty'] ?? '1';

if (!in_array($action, ['add', 'update', 'remove'], true) || !is_positive_int($productId)) {
    json_response(['success' => false, 'error' => 'Invalid request.'], 422);
}
if ($action !== 'remove' && (!is_positive_int($qty) || (int) $qty > 999)) {
    json_response(['success' => false, 'error' => 'Enter a quantity between 1 and 999.'], 422);
}

$controller = new CartController();
$ip = get_ip();
$productId = (int) $productId;
$qty = (int) $qty;

if ($action === 'add') {
    $result = $controller->addToCart($productId, $qty, $ip, is_logged_in() ? current_user_id() : null);
} elseif ($action === 'update') {
    $result = $controller->updateQty($productId, $qty, $ip);
} else {
    $result = $controller->removeFromCart($productId, $ip);
}

if (!$result['success']) {
    json_response(['success' => false, 'error' => $result['error']], 422);
}

$items = [];
$message = $action === 'add' ? 'Added to your cart.' : ($action === 'remove' ? 'Item removed.' : 'Cart updated.');
foreach ($controller->getCartItems($ip) as $item) {
    $items[] = [
        'product_id' => (int) $item['p_id'],
        'qty' => (int) $item['qty'],
        'line_total' => money($item['line_total']),
    ];
    if ($action === 'update' && (int) $item['p_id'] === $productId && (int) $item['qty'] < $qty) {
        $message = 'Only ' . (int) $item['qty'] . ' available in stock.';
    }
}

json_response([
    'success' => true,
    'message' => $message,
    'count' => $controller->getCartCount($ip),
    'total' => money($controller->getCartTotal($ip)),
    'items' => $items,
]);
