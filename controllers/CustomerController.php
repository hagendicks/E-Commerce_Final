<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing controller access protection and request coordination.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../classes/CustomerClass.php';

class CustomerController
{
    private $customers;

    public function __construct()
    {
        $this->customers = new CustomerClass();
    }

    public function register(array $data)
    {
        if ($this->customers->emailExists($data['email'])) {
            return ['success' => false, 'error' => 'Email already registered'];
        }
        $hash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        $id = $this->customers->addCustomer($data['name'], $data['email'], $hash, $data['country'], $data['city'], $data['contact'], $data['address']);
        return ['success' => true, 'customer_id' => $id];
    }

    public function login($email, $pass, $ip = '')
    {
        $since = date('Y-m-d H:i:s', time() - 900);
        if ($this->customers->countFailedByEmail($email, $since) >= 5 || $this->customers->countFailedByIp($ip, $since) >= 20) {
            return ['success' => false, 'error' => 'Too many failed login attempts. Please wait 15 minutes and try again.'];
        }
        $customer = $this->customers->login($email, $pass);
        if (!$customer) {
            $this->customers->recordFailedLogin($email, $ip, date('Y-m-d H:i:s'), date('Y-m-d H:i:s', time() - 86400));
            return ['success' => false, 'error' => 'Incorrect email or password.'];
        }
        $this->customers->clearFailedLogins($email);
        return ['success' => true, 'customer' => $customer];
    }

    public function getCustomerById($id)
    {
        return $this->customers->getCustomerById($id);
    }

    public function updateAccount($id, array $data, $image)
    {
        $this->customers->updateCustomer($id, $data['name'], $data['country'], $data['city'], $data['contact'], $data['address'], $image);
        return ['success' => true];
    }

    public function changePassword($id, $current, $new)
    {
        if (!$this->customers->verifyPassword($id, $current)) {
            return ['success' => false, 'error' => 'Your current password is incorrect.'];
        }
        $this->customers->updatePassword($id, password_hash($new, PASSWORD_BCRYPT, ['cost' => 12]));
        return ['success' => true];
    }

    public function deleteAccount($id, $password)
    {
        $customer = $this->customers->getCustomerById($id);
        if (!$customer) {
            return ['success' => false, 'error' => 'Account not found.'];
        }
        if ((int) $customer['user_role'] === 1) {
            return ['success' => false, 'error' => 'Administrator accounts cannot be deleted here.'];
        }
        if (!$this->customers->verifyPassword($id, $password)) {
            return ['success' => false, 'error' => 'Your password is incorrect.'];
        }
        $this->customers->deleteCustomer($id);
        return ['success' => true];
    }

    public function passwordProblems($password, array $personal = [])
    {
        $problems = [];
        $length = strlen($password);
        if ($length < 12) {
            $problems[] = 'Password must be at least 12 characters.';
        }
        if ($length > 64) {
            $problems[] = 'Password must be at most 64 characters.';
        }
        if (!preg_match('/[a-z]/', $password)) {
            $problems[] = 'Password needs a lowercase letter (a-z).';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $problems[] = 'Password needs an uppercase letter (A-Z).';
        }
        if (!preg_match('/[0-9]/', $password)) {
            $problems[] = 'Password needs a number (0-9).';
        }
        if (!preg_match('/[^A-Za-z0-9\s]/', $password)) {
            $problems[] = 'Password needs a symbol such as !@#$%^&*.';
        }
        if ($problems) {
            return $problems;
        }
        if (count(array_unique(str_split($password))) < 8) {
            $problems[] = 'Password uses too many repeated characters. Make it more random.';
        }
        if (preg_match('/(.)\1\1/', $password)) {
            $problems[] = 'Do not repeat the same character three times in a row.';
        }
        if ($this->hasSequence($password)) {
            $problems[] = 'Avoid sequences such as abcd, 1234 or qwerty.';
        }
        if (preg_match('/^[A-Za-z]{3,}[0-9\W_]+[A-Za-z]{0,2}$/', $password) || preg_match('/^[0-9\W_]+[A-Za-z]+$/', $password)) {
            $problems[] = 'Do not simply add numbers or symbols to the start or end of a word.';
        }
        $lower = strtolower($password);
        foreach (['password', 'passw0rd', 'welcome', 'letmein', 'admin', 'login', 'iloveyou', 'ezekiel', 'poultry', 'farm', 'chicken', 'qwerty', 'ghana', 'accra'] as $word) {
            if (strpos($lower, $word) !== false) {
                $problems[] = 'Avoid common words and names in your password.';
                break;
            }
        }
        foreach ($personal as $item) {
            foreach (preg_split('/[^a-z0-9]+/', strtolower((string) $item)) as $part) {
                if (strlen($part) >= 3 && strpos($lower, $part) !== false) {
                    $problems[] = 'Do not use your name or email in your password.';
                    break 2;
                }
            }
        }
        return $problems;
    }

    private function hasSequence($password)
    {
        $lower = strtolower($password);
        $length = strlen($lower);
        $run = 1;
        $direction = 0;
        for ($i = 1; $i < $length; $i++) {
            $step = ord($lower[$i]) - ord($lower[$i - 1]);
            $alnum = ctype_alnum($lower[$i]) && ctype_alnum($lower[$i - 1]);
            if ($alnum && ($step === 1 || $step === -1) && ($direction === 0 || $direction === $step)) {
                $direction = $step;
                $run++;
                if ($run >= 4) {
                    return true;
                }
            } else {
                $direction = $alnum && ($step === 1 || $step === -1) ? $step : 0;
                $run = $direction === 0 ? 1 : 2;
            }
        }
        foreach (['qwertyuiop', 'asdfghjkl', 'zxcvbnm'] as $row) {
            for ($i = 0; $i + 4 <= strlen($row); $i++) {
                $piece = substr($row, $i, 4);
                if (strpos($lower, $piece) !== false || strpos($lower, strrev($piece)) !== false) {
                    return true;
                }
            }
        }
        return false;
    }
}
