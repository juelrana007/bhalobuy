<?php
// =============================================
// BhaloBuy - Database Configuration
// =============================================

// এখানে আপনার ডাটাবেজ তথ্য দিন
define('DB_HOST', 'localhost');
define('DB_NAME', 'bhalobuy');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site Base URL (আপনার ডোমেইন বা localhost path)
define('BASE_URL', 'http://localhost/bhalobuy');
define('ADMIN_URL', BASE_URL . '/admin');

// Upload paths
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/bhalobuy/uploads/');
define('UPLOAD_URL', BASE_URL . '/uploads/');

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("ডাটাবেজ সংযোগ ব্যর্থ: " . $e->getMessage());
}

// Load all settings into a global array
function loadSettings() {
    global $pdo;
    static $settings = null;
    if ($settings === null) {
        $settings = [];
        $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
    }
    return $settings;
}

// Get a single setting
function getSetting($key, $default = '') {
    $settings = loadSettings();
    return isset($settings[$key]) ? $settings[$key] : $default;
}

// Update a setting
function updateSetting($key, $value) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
    return $stmt->execute([$value, $key]);
}

// Helper: Sanitize input
function clean($str) {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

// Helper: Generate unique order number
function generateOrderNumber() {
    return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

// Helper: Format price with currency
function formatPrice($amount) {
    return getSetting('site_currency', '৳') . number_format($amount, 0, '.', ',');
}

// Helper: Redirect
function redirect($url) {
    header("Location: $url");
    exit;
}

// Helper: Flash message
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Helper: Create slug
function createSlug($text) {
    $text = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $text);
    $text = preg_replace('/[^a-z0-9-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

// Helper: Time ago in Bengali
function timeAgo($datetime) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);
    
    if ($diff->y > 0) return $diff->y . ' বছর আগে';
    if ($diff->m > 0) return $diff->m . ' মাস আগে';
    if ($diff->d > 0) return $diff->d . ' দিন আগে';
    if ($diff->h > 0) return $diff->h . ' ঘণ্টা আগে';
    if ($diff->i > 0) return $diff->i . ' মিনিট আগে';
    return 'এইমাত্র';
}

// Helper: Check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Helper: Get current admin info
function getCurrentAdmin() {
    if (!isAdminLoggedIn()) return null;
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    return $stmt->fetch();
}
