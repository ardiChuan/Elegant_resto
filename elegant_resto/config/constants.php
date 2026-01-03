<?php
define('DB_NAME', 'reservasi_resto');

// Session configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Base path dan URL
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']));
define('SITE_URL', rtrim(BASE_URL, '/') . '/');

// Status reservasi
define('STATUS_PENDING', 'pending');
define('STATUS_ACCEPTED', 'accepted');
define('STATUS_REJECTED', 'rejected');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Security
define('MIN_PASSWORD_LENGTH', 6);
define('MAX_GUESTS', 20);
define('MIN_GUESTS', 1);

// Messages
define('MSG_SUCCESS', 'success');
define('MSG_ERROR', 'error');
define('MSG_WARNING', 'warning');

// Helper function untuk redirect
function redirect($url) {
    if (!headers_sent()) {
        header("Location: " . $url);
        exit();
    } else {
        echo "<script>window.location.href='{$url}';</script>";
        exit();
    }
}

// Helper function untuk check admin login
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']) && $_SESSION['admin_logged_in'] === true;
}

// Require admin login
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        $_SESSION['error'] = "Silakan login terlebih dahulu!";
        redirect('login.php');
    }
}

// Sanitize input
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

// Helper untuk debug
function debug($data) {
    echo '<pre>';
    print_r($data);
    echo '</pre>';
}
?>