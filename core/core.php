<?php
/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted section: Reviewing shared security/session helpers, CSRF handling, input/output utilities, access checks, and error handling.
 */
define('ROOT_PATH', dirname(__DIR__) . '/');
require_once ROOT_PATH . 'core/db_cred.php';
if (!defined('BASE_URL')) {
    $projectRoot = str_replace('\\', '/', (string) realpath(ROOT_PATH));
    $scriptFile = str_replace('\\', '/', (string) realpath($_SERVER['SCRIPT_FILENAME'] ?? ''));
    $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $baseUrl = '/';
    if ($scriptFile !== '' && $scriptName !== '' && stripos($scriptFile, $projectRoot) === 0) {
        $relative = substr($scriptFile, strlen($projectRoot));
        if ($relative !== '' && strlen($scriptName) >= strlen($relative) && substr($scriptName, -strlen($relative)) === $relative) {
            $baseUrl = substr($scriptName, 0, strlen($scriptName) - strlen($relative)) . '/';
        }
    }
    $baseUrl = '/' . trim($baseUrl, '/');
    define('BASE_URL', implode('/', array_map('rawurlencode', explode('/', $baseUrl))) . ($baseUrl === '/' ? '' : '/'));
}
require_once ROOT_PATH . 'core/db_class.php';

if (!is_dir(ROOT_PATH . 'error')) {
    mkdir(ROOT_PATH . 'error', 0775, true);
}
ini_set('display_errors', '0');
ini_set('log_errors', '1');
$errorLog = ROOT_PATH . 'error/error.log.php';
if (!is_file($errorLog)) {
    file_put_contents($errorLog, "<?php http_response_code(404); exit; ?>\n");
}
ini_set('error_log', $errorLog);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Accra');

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'cookie_secure' => $isHttps, 'use_strict_mode' => true]);
}

if (isset($_SESSION['last_active']) && time() - $_SESSION['last_active'] > 1800) {
    $_SESSION = [];
    session_regenerate_id(true);
}
$_SESSION['last_active'] = time();

$GLOBALS['csp_nonce'] = base64_encode(random_bytes(16));

if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header('Cross-Origin-Opener-Policy: same-origin-allow-popups');
    header('X-Powered-By:');
    if ($isHttps) {
        header('Strict-Transport-Security: max-age=31536000');
    }
    header(
        "Content-Security-Policy: default-src 'self'; "
        . "script-src 'self' 'nonce-" . $GLOBALS['csp_nonce'] . "' https://js.paystack.co https://*.paystack.co; "
        . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://*.paystack.co; "
        . "font-src 'self' https://fonts.gstatic.com data:; "
        . "img-src 'self' data: https:; "
        . "connect-src 'self' https://*.paystack.co https://*.paystack.com; "
        . "frame-src https://*.paystack.co https://*.paystack.com; "
        . "form-action 'self'; base-uri 'self'; object-src 'none'; frame-ancestors 'self'"
    );
}

function csp_nonce()
{
    return $GLOBALS['csp_nonce'];
}

function log_error($message)
{
    $dir = ROOT_PATH . 'error';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    file_put_contents($dir . '/error.log.php', date('Y-m-d H:i:s') . ' ' . $message . PHP_EOL, FILE_APPEND | LOCK_EX);
}

set_exception_handler(function ($exception) {
    log_error($exception->getMessage() . ' in ' . $exception->getFile() . ':' . $exception->getLine());
    http_response_code(500);
    exit('Something went wrong. Please try again later.');
});

function get_ip()
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function clean($value)
{
    return is_string($value) ? trim(strip_tags($value)) : '';
}

function money($amount)
{
    return CURRENCY . ' ' . number_format((float) $amount, 2);
}

function label($value)
{
    return ucwords(str_replace('_', ' ', (string) $value));
}

function is_logged_in()
{
    return isset($_SESSION['customer_id']);
}

function is_admin()
{
    return is_logged_in() && (int) ($_SESSION['user_role'] ?? 0) === 1;
}

function current_user_id()
{
    return (int) ($_SESSION['customer_id'] ?? 0);
}

function require_login()
{
    if (!is_logged_in()) {
        set_error('Please log in to continue.');
        redirect(BASE_URL . 'views/login.php');
    }
}

function require_admin()
{
    header('Cache-Control: no-store');
    if (!is_admin()) {
        set_error('You do not have permission to view that page.');
        redirect(BASE_URL . 'index.php');
    }
}

function start_user_session(array $customer)
{
    session_regenerate_id(true);
    $_SESSION['customer_id'] = (int) $customer['customer_id'];
    $_SESSION['customer_name'] = $customer['customer_name'];
    $_SESSION['customer_email'] = $customer['customer_email'];
    $_SESSION['user_role'] = (int) $customer['user_role'];
}

function set_error($message)
{
    $_SESSION['error'] = $message;
}

function set_success($message)
{
    $_SESSION['success'] = $message;
}

function set_result(array $result, $successMessage)
{
    if (!empty($result['success'])) {
        set_success($successMessage);
        return;
    }
    $messages = $result['errors'] ?? [$result['error'] ?? 'Something went wrong.'];
    set_error(implode(' ', $messages));
}

function remember_input(array $data)
{
    foreach (array_keys($data) as $key) {
        if (stripos((string) $key, 'pass') !== false || $key === 'csrf') {
            unset($data[$key]);
        }
    }
    $_SESSION['old'] = $data;
}

function pull_old()
{
    $old = $_SESSION['old'] ?? [];
    unset($_SESSION['old']);
    return $old;
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid()
{
    $sent = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($sent) && hash_equals(csrf_token(), $sent);
}

function json_response(array $data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data);
    exit;
}

function require_post($back)
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        redirect($back);
    }
    if (!csrf_valid()) {
        set_error('Your session expired. Please try again.');
        redirect($back);
    }
}

function is_positive_int($value)
{
    return is_scalar($value) && ctype_digit((string) $value) && (int) $value > 0;
}

function upload_image($field, $directory)
{
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'The image could not be uploaded.'];
    }
    $file = $_FILES[$field];
    if ($file['size'] > 2 * 1024 * 1024) {
        return ['success' => false, 'error' => 'The image must be 2 MB or smaller.'];
    }
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $details = @getimagesize($file['tmp_name']);
    if (!isset($types[$mime]) || $details === false || $details[2] === 0 || $details[0] > 6000 || $details[1] > 6000) {
        return ['success' => false, 'error' => 'Only JPG, PNG, GIF or WEBP images are allowed.'];
    }
    if (!is_dir($directory)) {
        mkdir($directory, 0775, true);
    }
    $filename = bin2hex(random_bytes(12)) . '.' . $types[$mime];
    if (!move_uploaded_file($file['tmp_name'], $directory . $filename)) {
        return ['success' => false, 'error' => 'The image could not be saved.'];
    }
    return ['success' => true, 'filename' => $filename];
}

function countries()
{
    return ['Ghana', 'Nigeria', 'Togo', 'Benin', 'Burkina Faso', 'Ivory Coast', 'Senegal', 'Sierra Leone', 'Liberia', 'Gambia', 'Kenya', 'South Africa', 'United Kingdom', 'United States', 'Canada', 'Other'];
}

function safe_back($default)
{
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    $refererHost = parse_url($referer, PHP_URL_HOST);
    $ownHost = parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
    return ($refererHost && $refererHost === $ownHost) ? $referer : $default;
}

function end_user_session()
{
    unset($_SESSION['customer_id'], $_SESSION['customer_name'], $_SESSION['customer_email'], $_SESSION['user_role'], $_SESSION['checkout_address'], $_SESSION['user_checked']);
}

function verify_session_user()
{
    if (!is_logged_in()) {
        return;
    }
    if (isset($_SESSION['user_checked']) && time() - $_SESSION['user_checked'] < 60) {
        return;
    }
    require_once ROOT_PATH . 'controllers/CustomerController.php';
    $account = (new CustomerController())->getCustomerById(current_user_id());
    if (!$account) {
        end_user_session();
        set_error('Your session has ended. Please log in again.');
        return;
    }
    $_SESSION['user_role'] = (int) $account['user_role'];
    $_SESSION['customer_name'] = $account['customer_name'];
    $_SESSION['user_checked'] = time();
}

verify_session_user();

