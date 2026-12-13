<?php
/*
 * AI Contribution: 25%
 * Independent Contribution: 75%
 *
 * AI-assisted section: Reviewing the reusable PDO database wrapper, prepared-statement execution, and result helpers.
 */
if (!defined('ROOT_PATH')) {
    http_response_code(404);
    exit;
}
class RuleException extends Exception
{
}

class Database
{
    protected $conn;

    public function __construct()
    {
        require_once __DIR__ . '/db_cred.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $this->conn->set_charset('utf8mb4');
    }

    protected function run($sql, $types = '', array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== '') {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt;
    }

    protected function rows($sql, $types = '', array $params = [])
    {
        $stmt = $this->run($sql, $types, $params);
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }

    protected function row($sql, $types = '', array $params = [])
    {
        $data = $this->rows($sql, $types, $params);
        return $data ? $data[0] : false;
    }

    protected function execute($sql, $types = '', array $params = [])
    {
        $stmt = $this->run($sql, $types, $params);
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }

    protected function scalar($sql, $types = '', array $params = [])
    {
        $data = $this->row($sql, $types, $params);
        return $data ? array_values($data)[0] : null;
    }
}
