<?php
$pageTitle = 'কাস্টমার ম্যানেজমেন্ট';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_id']);
    redirect(ADMIN_URL . '/index.php');
}

if (isset($_GET['toggle'])) {
    $id = (int) $_GET['toggle'];
    $pdo->prepare("UPDATE customers SET is_active = NOT is_active WHERE id = ?")->execute([$id]);
    setFlash('success', 'কাস্টমার স্ট্যাটাস আপডেট হয়েছে!');
    redirect(ADMIN_URL . '/customers.php');
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $pdo->prepare("DELETE FROM customers WHERE id = ?")->execute([$id]);
    setFlash('success', 'কাস্টমার মুছে ফেলা হয়েছে!');
    redirect(ADMIN_URL . '/customers.php');
}

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;
$search = $_GET['search'] ?? '';

$where = ["1=1"];
$params = [];
if ($search) {
    $where[] = "(name LIKE ? OR phone LIKE ? OR email LIKE ?)";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}

$total = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE " . implode(' AND ', $where));
$total->execute($params);
$total = $total->fetchColumn();
$totalPages = ceil($total / $perPage);

$stmt = $pdo->prepare("SELECT c.*, (SELECT COUNT(*) FROM orders WHERE customer_id = c.id) as order_count, (SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE customer_id = c.id AND order_status != 'cancelled') as total_spent FROM customers c WHERE " . implode(' AND ', $where) . " ORDER BY c.created_at DESC LIMIT {$perPage} OFFSET {$offset}");
$stmt->execute($params);
$customers = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <span style="color:var(--text-muted);">মোট: <?= $total ?> কাস্টমার</span>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body">
        <form method="GET" style="display:flex; gap:12px;">
            <input type="text" name="search" value="<?= clean($search) ?>" placeholder="নাম, ফোন বা ইমেইল খুঁজুন..." class="form-control" style="flex:1;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>নাম</th>
                        <th>ফোন</th>
                        <th>ইমেইল</th>
                        <th>অর্ডার</th>
                        <th>মোট খরচ</th>
                        <th>স্ট্যাটাস</th>
                        <th>তারিখ</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $cust): ?>
                    <tr>
                        <td><strong><?= clean($cust['name']) ?></strong></td>
                        <td><?= clean($cust['phone']) ?></td>
                        <td><?= $cust['email'] ? clean($cust['email']) : '-' ?></td>
                        <td><span class="status-badge status-info"><?= $cust['order_count'] ?></span></td>
                        <td><?= formatPrice($cust['total_spent']) ?></td>
                        <td>
                            <a href="?toggle=<?= $cust['id'] ?>" class="status-badge <?= $cust['is_active'] ? 'status-success' : 'status-danger' ?>">
                                <?= $cust['is_active'] ? 'সক্রিয়' : 'নিষ্ক্রিয়' ?>
                            </a>
                        </td>
                        <td><?= date('d M Y', strtotime($cust['created_at'])) ?></td>
                        <td>
                            <a href="<?= ADMIN_URL ?>/orders.php?search=<?= urlencode($cust['phone']) ?>" class="btn btn-sm btn-outline" title="অর্ডার দেখুন"><i class="fas fa-shopping-bag"></i></a>
                            <a href="?delete=<?= $cust['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete('কাস্টমার মুছে ফেলতে চান?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($customers)): ?>
                    <tr><td colspan="8" class="text-center" style="padding:40px;">
                        <div class="empty-state"><i class="fas fa-users"></i><h3>কোনো কাস্টমার নেই</h3></div>
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php for ($i = max(1, $page-2); $i <= min($totalPages, $page+2); $i++): ?>
        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
