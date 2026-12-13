<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing controller access protection and request coordination.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../classes/CartClass.php';

class CartController
{
    private $cart;

    public function __construct()
    {
        $this->cart = new CartClass();
    }

    public function isInCart($productId, $ip)
    {
        return $this->cart->isInCart($productId, $ip);
    }

    public function addToCart($productId, $qty, $ip, $customerId = null)
    {
        $stock = $this->cart->getAvailableStock($productId);
        if ($stock === null) {
            return ['success' => false, 'error' => 'That product is not available.'];
        }
        if ($this->cart->isInCart($productId, $ip)) {
            return ['success' => false, 'error' => 'This item is already in your cart. Go to cart to update quantity.'];
        }
        if ($qty < 1 || $qty > $stock) {
            return ['success' => false, 'error' => 'Only ' . $stock . ' available in stock.'];
        }
        $this->cart->addToCart($productId, $qty, $ip, $customerId);
        return ['success' => true];
    }

    public function getCartItems($ip)
    {
        return $this->cart->getCartItems($ip);
    }

    public function getCartCount($ip)
    {
        return $this->cart->getCartCount($ip);
    }

    public function getCartTotal($ip)
    {
        return $this->cart->getCartTotal($ip);
    }

    public function removeFromCart($productId, $ip)
    {
        $this->cart->removeFromCart($productId, $ip);
        return ['success' => true];
    }

    public function updateQty($productId, $qty, $ip)
    {
        $stock = $this->cart->getAvailableStock($productId);
        if ($stock === null || $qty < 1) {
            return ['success' => false, 'error' => 'Invalid quantity.'];
        }
        $this->cart->updateQty($productId, min($qty, $stock), $ip);
        return ['success' => true];
    }

    public function processPayment($customerId, $ip, $reference, $address, $method)
    {
        try {
            $expected = $this->cart->getCartTotal($ip);
            $orderId = $this->cart->processPayment($customerId, $ip, $reference, $address, $method, $expected);
            return ['success' => true, 'order_id' => $orderId];
        } catch (RuleException $exception) {
            return ['success' => false, 'error' => $exception->getMessage()];
        }
    }

    public function payWithPaystack($customerId, $ip, $reference, $address)
    {
        if ($this->cart->referenceExists($reference)) {
            return ['success' => false, 'error' => 'This payment has already been used.'];
        }
        $total = $this->cart->getCartTotal($ip);
        if ($total <= 0) {
            return ['success' => false, 'error' => 'Your cart is empty.'];
        }
        $verified = $this->verifyPaystack($reference, $total);
        if (!$verified['success']) {
            return $verified;
        }
        try {
            $orderId = $this->cart->processPayment($customerId, $ip, $reference, $address, 'paystack', $total);
            return ['success' => true, 'order_id' => $orderId];
        } catch (RuleException $exception) {
            log_error('Paid reference ' . $reference . ' not recorded: ' . $exception->getMessage());
            return ['success' => false, 'error' => $exception->getMessage() . ' Your payment reference is ' . $reference . ' - contact the farm.'];
        }
    }

    private function verifyPaystack($reference, $total)
    {
        $curl = curl_init('https://api.paystack.co/transaction/verify/' . rawurlencode($reference));
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . PAYSTACK_SECRET_KEY],
        ]);
        $response = curl_exec($curl);
        curl_close($curl);
        $body = $response ? json_decode($response, true) : null;
        if (!is_array($body) || empty($body['status']) || empty($body['data'])) {
            return ['success' => false, 'error' => 'The payment could not be verified.'];
        }
        $data = $body['data'];
        if (($data['status'] ?? '') !== 'success' || ($data['currency'] ?? '') !== CURRENCY || (int) ($data['amount'] ?? 0) !== (int) round($total * 100)) {
            return ['success' => false, 'error' => 'The payment was not successful or the amount did not match.'];
        }
        return ['success' => true];
    }

    public function getOrderById($orderId, $customerId = null)
    {
        $order = $this->cart->getOrderById($orderId);
        if (!$order || ($customerId !== null && (int) $order['customer_id'] !== (int) $customerId)) {
            return false;
        }
        $order['items'] = $this->cart->getOrderItems($orderId);
        return $order;
    }
}
