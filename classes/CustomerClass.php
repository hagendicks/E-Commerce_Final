<?php
/*
 * AI Contribution: 15%
 * Independent Contribution: 85%
 *
 * AI-assisted section: Reviewing the class access guard and file-level routing protection.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../core/db_class.php';

class CustomerClass extends Database
{
    public function emailExists($email)
    {
        return $this->row('SELECT customer_email FROM ez_customer WHERE customer_email = ?', 's', [$email]) !== false;
    }

    public function addCustomer($name, $email, $hash, $country, $city, $contact, $address)
    {
        $this->execute(
            'INSERT INTO ez_customer (customer_name, customer_email, customer_pass, customer_country, customer_city, customer_contact, customer_address) VALUES (?, ?, ?, ?, ?, ?, ?)',
            'sssssss',
            [$name, $email, $hash, $country, $city, $contact, $address]
        );
        return (int) $this->conn->insert_id;
    }

    public function getCustomerByEmail($email)
    {
        return $this->row('SELECT * FROM ez_customer WHERE customer_email = ?', 's', [$email]);
    }

    public function getCustomerById($id)
    {
        return $this->row('SELECT * FROM ez_customer WHERE customer_id = ?', 'i', [$id]);
    }

    public function login($email, $pass)
    {
        $row = $this->getCustomerByEmail($email);
        if ($row && password_verify($pass, $row['customer_pass'])) {
            return $row;
        }
        return false;
    }

    public function verifyPassword($id, $pass)
    {
        $row = $this->getCustomerById($id);
        return $row && password_verify($pass, $row['customer_pass']);
    }

    public function countFailedByEmail($email, $since)
    {
        return (int) $this->scalar('SELECT COUNT(*) FROM ez_login_attempts WHERE email = ? AND attempted_at > ?', 'ss', [$email, $since]);
    }

    public function countFailedByIp($ip, $since)
    {
        return (int) $this->scalar('SELECT COUNT(*) FROM ez_login_attempts WHERE ip_address = ? AND attempted_at > ?', 'ss', [$ip, $since]);
    }

    public function recordFailedLogin($email, $ip, $now, $purgeBefore)
    {
        $this->execute('DELETE FROM ez_login_attempts WHERE attempted_at < ?', 's', [$purgeBefore]);
        return $this->execute('INSERT INTO ez_login_attempts (email, ip_address, attempted_at) VALUES (?, ?, ?)', 'sss', [$email, $ip, $now]) > 0;
    }

    public function clearFailedLogins($email)
    {
        return $this->execute('DELETE FROM ez_login_attempts WHERE email = ?', 's', [$email]) >= 0;
    }

    public function updateCustomer($id, $name, $country, $city, $contact, $address, $image)
    {
        return $this->execute(
            'UPDATE ez_customer SET customer_name = ?, customer_country = ?, customer_city = ?, customer_contact = ?, customer_address = ?, customer_image = COALESCE(?, customer_image) WHERE customer_id = ?',
            'ssssssi',
            [$name, $country, $city, $contact, $address, $image, $id]
        ) >= 0;
    }

    public function updatePassword($id, $hash)
    {
        return $this->execute('UPDATE ez_customer SET customer_pass = ? WHERE customer_id = ?', 'si', [$hash, $id]) >= 0;
    }

    public function deleteCustomer($id)
    {
        $this->execute('DELETE FROM ez_cart WHERE customer_id = ?', 'i', [$id]);
        return $this->execute('DELETE FROM ez_customer WHERE customer_id = ?', 'i', [$id]) > 0;
    }
}
