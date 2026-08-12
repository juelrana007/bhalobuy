<?php
// Admin Authentication Check
require_once __DIR__ . '/../../includes/config.php';

if (!isAdminLoggedIn()) {
    // Allow login page
    $currentPage = basename($_SERVER['PHP_SELF']);
    if ($currentPage !== 'index.php' && $currentPage !== 'login.php') {
        redirect(ADMIN_URL . '/index.php');
    }
}
