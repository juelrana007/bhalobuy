<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-store"></i>
            <span><?= clean(getSetting('site_name', 'BhaloBuy')) ?></span>
        </div>
        <button class="sidebar-close" onclick="toggleSidebar()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <nav class="sidebar-nav">
        <a href="<?= ADMIN_URL ?>/dashboard.php" class="nav-item <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <i class="fas fa-th-large"></i>
            <span>ড্যাশবোর্ড</span>
        </a>
        
        <div class="nav-section">ক্যাটালগ</div>
        
        <a href="<?= ADMIN_URL ?>/categories.php" class="nav-item <?= $currentPage === 'categories' ? 'active' : '' ?>">
            <i class="fas fa-layer-group"></i>
            <span>ক্যাটাগরি</span>
        </a>
        
        <a href="<?= ADMIN_URL ?>/products.php" class="nav-item <?= $currentPage === 'products' ? 'active' : '' ?>">
            <i class="fas fa-box"></i>
            <span>প্রোডাক্ট</span>
        </a>
        
        <a href="<?= ADMIN_URL ?>/brands.php" class="nav-item <?= $currentPage === 'brands' ? 'active' : '' ?>">
            <i class="fas fa-tags"></i>
            <span>ব্র্যান্ড</span>
        </a>
        
        <div class="nav-section">বিক্রয়</div>
        
        <a href="<?= ADMIN_URL ?>/orders.php" class="nav-item <?= $currentPage === 'orders' ? 'active' : '' ?>">
            <i class="fas fa-shopping-bag"></i>
            <span>অর্ডার</span>
            <?php if (getDashboardStats()['pending_orders'] > 0): ?>
                <span class="badge"><?= getDashboardStats()['pending_orders'] ?></span>
            <?php endif; ?>
        </a>
        
        <a href="<?= ADMIN_URL ?>/coupons.php" class="nav-item <?= $currentPage === 'coupons' ? 'active' : '' ?>">
            <i class="fas fa-percent"></i>
            <span>কুপন</span>
        </a>
        
        <div class="nav-section">ব্যবহারকারী</div>
        
        <a href="<?= ADMIN_URL ?>/customers.php" class="nav-item <?= $currentPage === 'customers' ? 'active' : '' ?>">
            <i class="fas fa-users"></i>
            <span>কাস্টমার</span>
        </a>
        
        <a href="<?= ADMIN_URL ?>/reviews.php" class="nav-item <?= $currentPage === 'reviews' ? 'active' : '' ?>">
            <i class="fas fa-star"></i>
            <span>রিভিউ</span>
        </a>
        
        <div class="nav-section">কন্টেন্ট</div>
        
        <a href="<?= ADMIN_URL ?>/sliders.php" class="nav-item <?= $currentPage === 'sliders' ? 'active' : '' ?>">
            <i class="fas fa-images"></i>
            <span>স্লাইডার</span>
        </a>
        
        <a href="<?= ADMIN_URL ?>/pages.php" class="nav-item <?= $currentPage === 'pages' ? 'active' : '' ?>">
            <i class="fas fa-file-alt"></i>
            <span>পেজ</span>
        </a>
        
        <div class="nav-section">সেটিংস</div>
        
        <a href="<?= ADMIN_URL ?>/settings.php" class="nav-item <?= $currentPage === 'settings' ? 'active' : '' ?>">
            <i class="fas fa-cog"></i>
            <span>সাইট সেটিংস</span>
        </a>
        
        <a href="<?= ADMIN_URL ?>/appearance.php" class="nav-item <?= $currentPage === 'appearance' ? 'active' : '' ?>">
            <i class="fas fa-palette"></i>
            <span>অ্যাপিয়ারেন্স</span>
        </a>
        
        <a href="<?= ADMIN_URL ?>/payment.php" class="nav-item <?= $currentPage === 'payment' ? 'active' : '' ?>">
            <i class="fas fa-credit-card"></i>
            <span>পেমেন্ট</span>
        </a>
        
        <a href="<?= ADMIN_URL ?>/delivery.php" class="nav-item <?= $currentPage === 'delivery' ? 'active' : '' ?>">
            <i class="fas fa-truck"></i>
            <span>ডেলিভারি</span>
        </a>
        
        <a href="<?= ADMIN_URL ?>/buttons.php" class="nav-item <?= $currentPage === 'buttons' ? 'active' : '' ?>">
            <i class="fas fa-hand-pointer"></i>
            <span>বাটন টেক্সট</span>
        </a>
        
        <a href="<?= ADMIN_URL ?>/seo.php" class="nav-item <?= $currentPage === 'seo' ? 'active' : '' ?>">
            <i class="fas fa-search"></i>
            <span>SEO</span>
        </a>
        
        <div class="nav-section">অ্যাকাউন্ট</div>
        
        <a href="<?= ADMIN_URL ?>/admins.php" class="nav-item <?= $currentPage === 'admins' ? 'active' : '' ?>">
            <i class="fas fa-user-shield"></i>
            <span>অ্যাডমিন</span>
        </a>
        
        <a href="<?= ADMIN_URL ?>/activity.php" class="nav-item <?= $currentPage === 'activity' ? 'active' : '' ?>">
            <i class="fas fa-history"></i>
            <span>অ্যাক্টিভিটি লগ</span>
        </a>
        
        <a href="<?= ADMIN_URL ?>/backup.php" class="nav-item <?= $currentPage === 'backup' ? 'active' : '' ?>">
            <i class="fas fa-database"></i>
            <span>ব্যাকআপ</span>
        </a>
        
        <a href="<?= BASE_URL ?>" class="nav-item" target="_blank">
            <i class="fas fa-external-link-alt"></i>
            <span>সাইট দেখুন</span>
        </a>
        
        <a href="?action=logout" class="nav-item text-danger">
            <i class="fas fa-sign-out-alt"></i>
            <span>লগআউট</span>
        </a>
    </nav>
</div>
