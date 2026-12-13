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
require_once __DIR__ . '/../classes/OrderClass.php';

class OrderController
{
    private $orders;

    public function __construct()
    {
        $this->orders = new OrderClass();
    }

    public function getOrdersByCustomer($customerId)
    {
        return $this->orders->getOrdersByCustomer($customerId);
    }

    public function getAllOrders()
    {
        return $this->orders->getAllOrders();
    }

    public function updateOrderStatus($orderId, $status)
    {
        if (!in_array($status, ['pending', 'paid', 'delivered', 'cancelled'], true)) {
            return ['success' => false, 'error' => 'Invalid order status.'];
        }
        try {
            $this->orders->updateOrderStatus($orderId, $status);
            return ['success' => true];
        } catch (RuleException $exception) {
            return ['success' => false, 'error' => $exception->getMessage()];
        }
    }

    public function getPendingCount()
    {
        return $this->orders->countPending();
    }

    public function getPaidSales()
    {
        return $this->orders->paidSalesTotal();
    }
}
