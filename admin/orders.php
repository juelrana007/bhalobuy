<?php
$pageTitle = 'অর্ডার ম্যানেজমেন্ট';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_id']);
    redirect(ADMIN_URL . '/index.php');
}

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId = (int) $_POST['order_id'];
    $newStatus = $_POST['order_status'];
    $adminNote = clean($_POST['admin_note'] ?? '');
    
    $updateFields = ['order_status = ?', 'admin_note = ?'];
    $params = [$newStatus, $adminNote];
    
    if ($newStatus === 'shipped') {
        $updateFields[] = 'shipped_at = NOW()';
    }
    if ($newStatus === 'delivered') {
        $updateFields[] = 'delivered_at = NOW()';
        $updateFields[] = "payment_status = 'paid'";
    }
    
    $params[] = $orderId;
    $stmt = $pdo->prepare("UPDATE orders SET " . implode(', ', $updateFields) . " WHERE id = ?");
    $stmt->execute($params);
    
    logActivity('update_order', "অর্ডার #{$orderId} স্ট্যাটাস আপডেট: {$newStatus}");
    setFlash('success', 'অর্ডার স্ট্যাটাস আপডেট হয়েছে!');
    redirect(ADMIN_URL . '/orders.php');
}

// Filters
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;
$statusFilter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';
$dateFrom = $_GET['date_from'] ?? '';
$dateTo = $_GET['date_to'] ?? '';

$where = ["1=1"];
$params = [];

if ($statusFilter) {
    $where[] = "o.order_status = ?";
    $params[] = $statusFilter;
}
if ($search) {
    $where[] = "(o.order_number LIKE ? OR o.customer_name LIKE ? OR o.customer_phone LIKE ?)";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}
if ($dateFrom) {
    $where[] = "DATE(o.created_at) >= ?";
    $params[] = $dateFrom;
}
if ($dateTo) {
    $where[] = "DATE(o.created_at) <= ?";
    $params[] = $dateTo;
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM orders o WHERE " . implode(' AND ', $where));
$countStmt->execute($params);
$total = $countStmt->fetchColumn();
$totalPages = ceil($total / $perPage);

$stmt = $pdo->prepare("SELECT o.* FROM orders o WHERE " . implode(' AND ', $where) . " ORDER BY o.created_at DESC LIMIT {$perPage} OFFSET {$offset}");
$stmt->execute($params);
$orders = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
    <span style="color:var(--text-muted); font-size:14px;">মোট: <?= $total ?> অর্ডার</span>
    
    <!-- Quick Status Filters -->
    <div style="display:flex; gap:6px; flex-wrap:wrap;">
        <a href="<?= ADMIN_URL ?>/orders.php" class="btn btn-sm <?= !$statusFilter ? 'btn-primary' : 'btn-outline' ?>">সব</a>
        <a href="?status=pending" class="btn btn-sm <?= $statusFilter === 'pending' ? 'btn-warning' : 'btn-outline' ?>">পেন্ডিং</a>
        <a href="?status=confirmed" class="btn btn-sm <?= $statusFilter === 'confirmed' ? 'btn-info' : 'btn-outline' ?>">কনফার্মড</a>
        <a href="?status=processing" class="btn btn-sm <?= $statusFilter === 'processing' ? 'btn-primary' : 'btn-outline' ?>">প্রসেসিং</a>
        <a href="?status=shipped" class="btn btn-sm <?= $statusFilter === 'shipped' ? 'btn-info' : 'btn-outline' ?>">শিপড</a>
        <a href="?status=delivered" class="btn btn-sm <?= $statusFilter === 'delivered' ? 'btn-success' : 'btn-outline' ?>">ডেলিভার্ড</a>
        <a href="?status=cancelled" class="btn btn-sm <?= $statusFilter === 'cancelled' ? 'btn-danger' : 'btn-outline' ?>">বাতিল</a>
    </div>
</div>

<!-- Search -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-body">
        <form method="GET" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
            <?php if ($statusFilter): ?>
                <input type="hidden" name="status" value="<?= clean($statusFilter) ?>">
            <?php endif; ?>
            <div class="form-group" style="margin:0; flex:1; min-width:200px;">
                <input type="text" name="search" value="<?= clean($search) ?>" placeholder="অর্ডার #, নাম বা ফোন দিয়ে খুঁজুন..." class="form-control">
            </div>
            <div class="form-group" style="margin:0;">
                <input type="date" name="date_from" value="<?= clean($dateFrom) ?>" class="form-control" placeholder="থেকে">
            </div>
            <div class="form-group" style="margin:0;">
                <input type="date" name="date_to" value="<?= clean($dateTo) ?>" class="form-control" placeholder="পর্যন্ত">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
            <a href="<?= ADMIN_URL ?>/orders.php" class="btn btn-outline">রিসেট</a>
        </form>
    </div>
</div>

<!-- Orders Table -->
<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>অর্ডার #</th>
                        <th>কাস্টমার</th>
                        <th>ফোন</th>
                        <th>মোট</th>
                        <th>পেমেন্ট</th>
                        <th>স্ট্যাটাস</th>
                        <th>তারিখ</th>
                        <th width="80">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><a href="<?= ADMIN_URL ?>/order_detail.php?id=<?= $order['id'] ?>" style="font-weight:600;"><?= $order['order_number'] ?></a></td>
                        <td><?= clean($order['customer_name']) ?></td>
                        <td><?= clean($order['customer_phone']) ?></td>
                        <td><strong><?= formatPrice($order['total_amount']) ?></strong></td>
                        <td>
                            <span class="status-badge <?= $order['payment_status'] === 'paid' ? 'status-success' : 'status-warning' ?>">
                                <?= $order['payment_status'] === 'paid' ? 'পেইড' : 'পেন্ডিং' ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-badge status-<?= getOrderStatusColor($order['order_status']) ?>">
                                <?= getOrderStatusBangla($order['order_status']) ?>
                            </span>
                        </td>
                        <td><?= date('d M, Y', strtotime($order['created_at'])) ?></td>
                        <td>
                            <a href="<?= ADMIN_URL ?>/order_detail.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-outline"><i class="fas fa-eye"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($orders)): ?>
                    <tr><td colspan="8" class="text-center" style="padding:40px;">
                        <div class="empty-state">
                            <i class="fas fa-shopping-bag"></i>
                            <h3>কোনো অর্ডার নেই</h3>
                        </div>
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php if ($page > 1): ?>
        <a href="?page=<?= $page-1 ?>&status=<?= $statusFilter ?>&search=<?= urlencode($search) ?>">←</a>
    <?php endif; ?>
    <?php for ($i = max(1, $page-2); $i <= min($totalPages, $page+2); $i++): ?>
        <?php if ($i === $page): ?>
            <span class="active"><?= $i ?></span>
        <?php else: ?>
            <a href="?page=<?= $i ?>&status=<?= $statusFilter ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>
    <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page+1 ?>&status=<?= $statusFilter ?>&search=<?= urlencode($search) ?>">→</a>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
