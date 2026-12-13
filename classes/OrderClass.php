<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing the class access guard and file-level routing protection.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../core/db_class.php';

class OrderClass extends Database
{
    public function getOrdersByCustomer($customerId)
    {
        return $this->rows('SELECT * FROM ez_orders WHERE customer_id = ? ORDER BY order_id DESC', 'i', [$customerId]);
    }

    public function getAllOrders()
    {
        return $this->rows('SELECT orders.*, customer.customer_name, customer.customer_contact FROM ez_orders AS orders LEFT JOIN ez_customer AS customer ON customer.customer_id = orders.customer_id ORDER BY orders.order_id DESC');
    }

    public function updateOrderStatus($orderId, $status)
    {
        $this->conn->begin_transaction();
        try {
            $order = $this->row('SELECT order_status FROM ez_orders WHERE order_id = ? FOR UPDATE', 'i', [$orderId]);
            if (!$order || $order['order_status'] === 'cancelled') {
                throw new RuleException('A cancelled or missing order cannot be changed.');
            }
            if ($status === 'cancelled') {
                $this->execute(
                    'UPDATE ez_products AS products JOIN ez_orderdetails AS orderdetails ON orderdetails.product_id = products.product_id SET products.product_stock = products.product_stock + orderdetails.qty WHERE orderdetails.order_id = ?',
                    'i',
                    [$orderId]
                );
            }
            $this->execute('UPDATE ez_orders SET order_status = ? WHERE order_id = ?', 'si', [$status, $orderId]);
            $this->conn->commit();
            return true;
        } catch (Throwable $exception) {
            $this->conn->rollback();
            throw $exception;
        }
    }

    public function countPending()
    {
        return (int) $this->scalar("SELECT COUNT(*) FROM ez_orders WHERE order_status = 'pending'");
    }

    public function paidSalesTotal()
    {
        return (float) $this->scalar("SELECT COALESCE(SUM(total_amount), 0) FROM ez_orders WHERE order_status IN ('paid', 'delivered')");
    }
}
