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

class CartClass extends Database
{
    public function isInCart($productId, $ip)
    {
        return $this->row('SELECT c_id FROM ez_cart WHERE p_id = ? AND ip_add = ?', 'is', [$productId, $ip]) !== false;
    }

    public function getAvailableStock($productId)
    {
        $stock = $this->scalar('SELECT product_stock FROM ez_products WHERE product_id = ? AND is_active = 1', 'i', [$productId]);
        return $stock === null ? null : (int) $stock;
    }

    public function addToCart($productId, $qty, $ip, $customerId = null)
    {
        return $this->execute('INSERT INTO ez_cart (p_id, ip_add, qty, customer_id) SELECT ?, ?, ?, (SELECT customer_id FROM ez_customer WHERE customer_id = ?)', 'isii', [$productId, $ip, $qty, $customerId]) > 0;
    }

    public function getCartItems($ip)
    {
        return $this->rows(
            'SELECT cart.*, products.product_title, products.product_price, products.product_image, products.product_stock, (cart.qty * products.product_price) AS line_total FROM ez_cart AS cart JOIN ez_products AS products ON cart.p_id = products.product_id WHERE cart.ip_add = ? AND products.is_active = 1 ORDER BY cart.c_id',
            's',
            [$ip]
        );
    }

    public function getCartCount($ip)
    {
        return (int) $this->scalar('SELECT COUNT(*) FROM ez_cart WHERE ip_add = ?', 's', [$ip]);
    }

    public function getCartTotal($ip)
    {
        return (float) $this->scalar('SELECT COALESCE(SUM(cart.qty * products.product_price), 0) FROM ez_cart AS cart JOIN ez_products AS products ON cart.p_id = products.product_id WHERE cart.ip_add = ? AND products.is_active = 1', 's', [$ip]);
    }

    public function removeFromCart($productId, $ip)
    {
        return $this->execute('DELETE FROM ez_cart WHERE p_id = ? AND ip_add = ?', 'is', [$productId, $ip]) > 0;
    }

    public function updateQty($productId, $newQty, $ip)
    {
        if ($newQty < 1) {
            return false;
        }
        return $this->execute('UPDATE ez_cart SET qty = ? WHERE p_id = ? AND ip_add = ?', 'iis', [$newQty, $productId, $ip]) >= 0;
    }

    public function referenceExists($reference)
    {
        return $this->row('SELECT order_id FROM ez_orders WHERE payment_reference = ?', 's', [$reference]) !== false;
    }

    public function processPayment($customerId, $ip, $reference, $address, $method, $expectedTotal)
    {
        $this->conn->begin_transaction();
        try {
            $items = $this->rows(
                'SELECT cart.p_id, cart.qty, products.product_price, products.product_stock FROM ez_cart AS cart JOIN ez_products AS products ON products.product_id = cart.p_id WHERE cart.ip_add = ? AND products.is_active = 1 ORDER BY cart.p_id FOR UPDATE',
                's',
                [$ip]
            );
            if (!$items) {
                throw new RuleException('Your cart is empty.');
            }
            $total = 0;
            foreach ($items as $item) {
                if ($item['qty'] > $item['product_stock']) {
                    throw new RuleException('Some items are no longer available in the quantity you chose.');
                }
                $total += $item['qty'] * $item['product_price'];
            }
            if (abs($total - $expectedTotal) > 0.001) {
                throw new RuleException('Your cart total changed. Please review your cart and try again.');
            }
            do {
                $invoice = mt_rand(100000, 999999);
            } while ($this->row('SELECT order_id FROM ez_orders WHERE invoice_no = ?', 'i', [$invoice]) !== false);
            $status = $method === 'paystack' ? 'paid' : 'pending';
            $this->execute(
                'INSERT INTO ez_orders (customer_id, invoice_no, order_date, order_status, payment_method, payment_reference, total_amount, delivery_address) VALUES (?, ?, CURDATE(), ?, ?, ?, ?, ?)',
                'iisssds',
                [$customerId, $invoice, $status, $method, $reference, $total, $address]
            );
            $orderId = (int) $this->conn->insert_id;
            foreach ($items as $item) {
                $this->execute('INSERT INTO ez_orderdetails (order_id, product_id, qty, unit_price) VALUES (?, ?, ?, ?)', 'iiid', [$orderId, $item['p_id'], $item['qty'], $item['product_price']]);
                $this->execute('UPDATE ez_products SET product_stock = product_stock - ? WHERE product_id = ?', 'ii', [$item['qty'], $item['p_id']]);
            }
            $this->execute('DELETE FROM ez_cart WHERE ip_add = ?', 's', [$ip]);
            $this->conn->commit();
            return $orderId;
        } catch (Throwable $exception) {
            $this->conn->rollback();
            throw $exception;
        }
    }

    public function getOrderById($orderId)
    {
        return $this->row(
            'SELECT orders.*, customer.customer_name, customer.customer_contact, customer.customer_email FROM ez_orders AS orders LEFT JOIN ez_customer AS customer ON customer.customer_id = orders.customer_id WHERE orders.order_id = ?',
            'i',
            [$orderId]
        );
    }

    public function getOrderItems($orderId)
    {
        return $this->rows(
            'SELECT orderdetails.*, products.product_title FROM ez_orderdetails AS orderdetails JOIN ez_products AS products ON products.product_id = orderdetails.product_id WHERE orderdetails.order_id = ?',
            'i',
            [$orderId]
        );
    }
}
