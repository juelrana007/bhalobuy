<?php
$pageTitle = 'ড্যাশবোর্ড';
require_once __DIR__ . '/includes/auth.php';

// Handle Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_id']);
    redirect(ADMIN_URL . '/index.php');
}

$stats = getDashboardStats();
include __DIR__ . '/includes/header.php';
?>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card stat-primary">
        <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
        <div class="stat-info">
            <h3><?= number_format($stats['total_orders']) ?></h3>
            <p>মোট অর্ডার</p>
            <small>আজকে: <?= $stats['today_orders'] ?></small>
        </div>
    </div>
    
    <div class="stat-card stat-success">
        <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-info">
            <h3><?= formatPrice($stats['total_revenue']) ?></h3>
            <p>মোট আয়</p>
            <small>আজকে: <?= formatPrice($stats['today_revenue']) ?></small>
        </div>
    </div>
    
    <div class="stat-card stat-info">
        <div class="stat-icon"><i class="fas fa-box"></i></div>
        <div class="stat-info">
            <h3><?= number_format($stats['total_products']) ?></h3>
            <p>মোট প্রোডাক্ট</p>
            <small>স্টক কম: <?= $stats['low_stock'] ?></small>
        </div>
    </div>
    
    <div class="stat-card stat-warning">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <h3><?= number_format($stats['total_customers']) ?></h3>
            <p>মোট কাস্টমার</p>
            <small>পেন্ডিং: <?= $stats['pending_orders'] ?></small>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row-2">
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-chart-line"></i> মাসিক আয়</h3>
        </div>
        <div class="card-body">
            <canvas id="revenueChart" height="250"></canvas>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-chart-pie"></i> অর্ডার স্ট্যাটাস</h3>
        </div>
        <div class="card-body">
            <canvas id="orderStatusChart" height="250"></canvas>
        </div>
    </div>
</div>

<!-- Recent Orders & Top Products -->
<div class="row-2">
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-clock"></i> সাম্প্রতিক অর্ডার</h3>
            <a href="<?= ADMIN_URL ?>/orders.php" class="btn btn-sm btn-outline">সব দেখুন</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>অর্ডার #</th>
                            <th>কাস্টমার</th>
                            <th>মোট</th>
                            <th>স্ট্যাটাস</th>
                            <th>তারিখ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stats['recent_orders'] as $order): ?>
                        <tr>
                            <td><a href="<?= ADMIN_URL ?>/order_detail.php?id=<?= $order['id'] ?>"><?= $order['order_number'] ?></a></td>
                            <td><?= clean($order['customer_name']) ?></td>
                            <td><?= formatPrice($order['total_amount']) ?></td>
                            <td><span class="status-badge status-<?= getOrderStatusColor($order['order_status']) ?>"><?= getOrderStatusBangla($order['order_status']) ?></span></td>
                            <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($stats['recent_orders'])): ?>
                        <tr><td colspan="5" class="text-center">কোনো অর্ডার নেই</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-fire"></i> টপ প্রোডাক্ট</h3>
            <a href="<?= ADMIN_URL ?>/products.php" class="btn btn-sm btn-outline">সব দেখুন</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>প্রোডাক্ট</th>
                            <th>ক্যাটাগরি</th>
                            <th>মূল্য</th>
                            <th>বিক্রি</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stats['top_products'] as $product): ?>
                        <tr>
                            <td>
                                <div class="product-cell">
                                    <img src="<?= getProductImage($product) ?>" alt="" class="product-thumb-sm">
                                    <span><?= clean($product['name']) ?></span>
                                </div>
                            </td>
                            <td><?= clean($product['category_name'] ?? '-') ?></td>
                            <td>
                                <?php if ($product['sale_price']): ?>
                                    <del class="text-muted"><?= formatPrice($product['price']) ?></del>
                                    <?= formatPrice($product['sale_price']) ?>
                                <?php else: ?>
                                    <?= formatPrice($product['price']) ?>
                                <?php endif; ?>
                            </td>
                            <td><?= $product['sales_count'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($stats['top_products'])): ?>
                        <tr><td colspan="4" class="text-center">কোনো প্রোডাক্ট নেই</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-bolt"></i> দ্রুত অ্যাকশন</h3>
    </div>
    <div class="card-body">
        <div class="quick-actions">
            <a href="<?= ADMIN_URL ?>/add_product.php" class="quick-action-btn">
                <i class="fas fa-plus-circle"></i>
                <span>নতুন প্রোডাক্ট</span>
            </a>
            <a href="<?= ADMIN_URL ?>/add_category.php" class="quick-action-btn">
                <i class="fas fa-folder-plus"></i>
                <span>নতুন ক্যাটাগরি</span>
            </a>
            <a href="<?= ADMIN_URL ?>/orders.php?status=pending" class="quick-action-btn">
                <i class="fas fa-clipboard-list"></i>
                <span>পেন্ডিং অর্ডার</span>
            </a>
            <a href="<?= ADMIN_URL ?>/add_coupon.php" class="quick-action-btn">
                <i class="fas fa-ticket-alt"></i>
                <span>নতুন কুপন</span>
            </a>
            <a href="<?= ADMIN_URL ?>/sliders.php" class="quick-action-btn">
                <i class="fas fa-images"></i>
                <span>স্লাইডার ম্যানেজ</span>
            </a>
            <a href="<?= ADMIN_URL ?>/settings.php" class="quick-action-btn">
                <i class="fas fa-cog"></i>
                <span>সেটিংস</span>
            </a>
        </div>
    </div>
</div>

<?php
$monthlyData = $stats['monthly_revenue'];
$months = [];
$revenues = [];
foreach ($monthlyData as $m) {
    $months[] = date('M Y', strtotime($m['month'] . '-01'));
    $revenues[] = $m['revenue'];
}

$extraJS = "<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: " . json_encode($months) . ",
        datasets: [{
            label: 'আয় (৳)',
            data: " . json_encode($revenues) . ",
            borderColor: '#e74c3c',
            backgroundColor: 'rgba(231, 76, 60, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true }
        }
    }
});

// Order Status Chart
const statusCtx = document.getElementById('orderStatusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['পেন্ডিং', 'কনফার্মড', 'প্রসেসিং', 'শিপড', 'ডেলিভার্ড', 'বাতিল'],
        datasets: [{
            data: [" . $stats['pending_orders'] . ", 0, 0, 0, 0, 0],
            backgroundColor: ['#f39c12', '#3498db', '#9b59b6', '#2ecc71', '#27ae60', '#e74c3c']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});

// Auto-hide flash message
setTimeout(() => {
    const flash = document.getElementById('flashMessage');
    if (flash) flash.remove();
}, 5000);
</script>";
include __DIR__ . '/includes/footer.php';
?>
