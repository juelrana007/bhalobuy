<?php
$adminInfo = getCurrentAdmin();
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="bn" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? clean($pageTitle) . ' - ' : '' ?><?= clean(getSetting('site_name', 'BhaloBuy')) ?> অ্যাডমিন</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts - Bengali -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Admin CSS -->
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="admin-body">
    <?php include __DIR__ . '/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title"><?= isset($pageTitle) ? clean($pageTitle) : 'ড্যাশবোর্ড' ?></h1>
            </div>
            <div class="topbar-right">
                <div class="topbar-item" title="নোটিফিকেশন">
                    <i class="fas fa-bell"></i>
                    <?php if (getDashboardStats()['pending_orders'] > 0): ?>
                        <span class="notification-dot"></span>
                    <?php endif; ?>
                </div>
                <div class="topbar-item" title="সাইট দেখুন">
                    <a href="<?= BASE_URL ?>" target="_blank"><i class="fas fa-external-link-alt"></i></a>
                </div>
                <div class="admin-profile" onclick="toggleProfileMenu()">
                    <div class="admin-avatar">
                        <?= strtoupper(substr($adminInfo['name'] ?? 'A', 0, 1)) ?>
                    </div>
                    <span class="admin-name"><?= clean($adminInfo['name'] ?? 'Admin') ?></span>
                    <i class="fas fa-chevron-down"></i>
                    <div class="profile-menu" id="profileMenu">
                        <a href="<?= ADMIN_URL ?>/profile.php"><i class="fas fa-user"></i> প্রোফাইল</a>
                        <a href="<?= ADMIN_URL ?>/settings.php"><i class="fas fa-cog"></i> সেটিংস</a>
                        <hr>
                        <a href="?action=logout" class="text-danger"><i class="fas fa-sign-out-alt"></i> লগআউট</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Flash Messages -->
        <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] ?>" id="flashMessage">
            <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'danger' ? 'exclamation-circle' : 'info-circle') ?>"></i>
            <?= $flash['message'] ?>
            <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
        </div>
        <?php endif; ?>
        
        <!-- Page Content Container -->
        <div class="content-wrapper">
