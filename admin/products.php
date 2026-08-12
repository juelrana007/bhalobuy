<?php
$pageTitle = 'প্রোডাক্ট ম্যানেজমেন্ট';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_id']);
    redirect(ADMIN_URL . '/index.php');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    logActivity('delete_product', "প্রোডাক্ট মুছেছেন ID: {$id}");
    setFlash('success', 'প্রোডাক্ট মুছে ফেলা হয়েছে!');
    redirect(ADMIN_URL . '/products.php');
}

// Handle Status Toggle
if (isset($_GET['toggle'])) {
    $id = (int) $_GET['toggle'];
    $stmt = $pdo->prepare("UPDATE products SET is_active = NOT is_active WHERE id = ?");
    $stmt->execute([$id]);
    setFlash('success', 'স্ট্যাটাস আপডেট হয়েছে!');
    redirect(ADMIN_URL . '/products.php');
}

// Pagination
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Search & Filter
$search = $_GET['search'] ?? '';
$categoryFilter = $_GET['category'] ?? '';
$statusFilter = $_GET['status'] ?? '';

$where = ["1=1"];
$params = [];

if ($search) {
    $where[] = "(p.name LIKE ? OR p.sku LIKE ?)";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}

if ($categoryFilter) {
    $where[] = "p.category_id = ?";
    $params[] = $categoryFilter;
}

if ($statusFilter === 'active') {
    $where[] = "p.is_active = 1";
} elseif ($statusFilter === 'inactive') {
    $where[] = "p.is_active = 0";
}

// Count total
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products p WHERE " . implode(' AND ', $where));
$countStmt->execute($params);
$total = $countStmt->fetchColumn();
$totalPages = ceil($total / $perPage);

// Get products
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name 
                        FROM products p 
                        LEFT JOIN categories c ON p.category_id = c.id 
                        WHERE " . implode(' AND ', $where) . " 
                        ORDER BY p.created_at DESC 
                        LIMIT {$perPage} OFFSET {$offset}");
$stmt->execute($params);
$products = $stmt->fetchAll();

// Categories for filter
$categories = getCategories();

include __DIR__ . '/includes/header.php';
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
    <div>
        <span style="color:var(--text-muted); font-size:14px;">মোট: <?= $total ?> প্রোডাক্ট</span>
    </div>
    <a href="<?= ADMIN_URL ?>/add_product.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> নতুন প্রোডাক্ট
    </a>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-body">
        <form method="GET" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
            <div class="form-group" style="margin:0; flex:1; min-width:200px;">
                <input type="text" name="search" value="<?= clean($search) ?>" placeholder="প্রোডাক্ট নাম বা SKU খুঁজুন..." class="form-control">
            </div>
            <div class="form-group" style="margin:0; min-width:150px;">
                <select name="category" class="form-control">
                    <option value="">সব ক্যাটাগরি</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $categoryFilter == $cat['id'] ? 'selected' : '' ?>><?= clean($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin:0; min-width:120px;">
                <select name="status" class="form-control">
                    <option value="">সব স্ট্যাটাস</option>
                    <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>সক্রিয়</option>
                    <option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>নিষ্ক্রিয়</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> খুঁজুন</button>
            <a href="<?= ADMIN_URL ?>/products.php" class="btn btn-outline">রিসেট</a>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="40"><input type="checkbox" onchange="toggleSelectAll(this, 'ids')"></th>
                        <th width="60">ইমেজ</th>
                        <th>প্রোডাক্ট</th>
                        <th>ক্যাটাগরি</th>
                        <th>মূল্য</th>
                        <th>স্টক</th>
                        <th>স্ট্যাটাস</th>
                        <th width="120">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td><input type="checkbox" name="ids[]" value="<?= $product['id'] ?>"></td>
                        <td>
                            <img src="<?= getProductImage($product) ?>" alt="" style="width:50px;height:50px;border-radius:8px;object-fit:cover;">
                        </td>
                        <td>
                            <strong><?= clean($product['name']) ?></strong>
                            <?php if ($product['sku']): ?>
                                <br><small style="color:var(--text-muted);">SKU: <?= clean($product['sku']) ?></small>
                            <?php endif; ?>
                            <?php if ($product['is_featured']): ?>
                                <span class="status-badge status-warning" style="font-size:10px;">Featured</span>
                            <?php endif; ?>
                            <?php if ($product['is_new']): ?>
                                <span class="status-badge status-info" style="font-size:10px;">New</span>
                            <?php endif; ?>
                        </td>
                        <td><?= clean($product['category_name'] ?? '-') ?></td>
                        <td>
                            <?php if ($product['sale_price']): ?>
                                <del style="color:var(--text-muted);font-size:12px;"><?= formatPrice($product['price']) ?></del><br>
                                <strong style="color:var(--primary);"><?= formatPrice($product['sale_price']) ?></strong>
                                <br><small style="color:var(--success);">-<?= getDiscountPercent($product['price'], $product['sale_price']) ?>%</small>
                            <?php else: ?>
                                <strong><?= formatPrice($product['price']) ?></strong>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($product['stock'] <= 0): ?>
                                <span class="status-badge status-danger">আউট অফ স্টক</span>
                            <?php elseif ($product['stock'] <= $product['min_stock_alert']): ?>
                                <span class="status-badge status-warning"><?= $product['stock'] ?></span>
                            <?php else: ?>
                                <span class="status-badge status-success"><?= $product['stock'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?toggle=<?= $product['id'] ?>" class="status-badge <?= $product['is_active'] ? 'status-success' : 'status-danger' ?>" title="ক্লিক করে টগল করুন">
                                <?= $product['is_active'] ? 'সক্রিয়' : 'নিষ্ক্রিয়' ?>
                            </a>
                        </td>
                        <td>
                            <a href="<?= ADMIN_URL ?>/edit_product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-outline" title="এডিট"><i class="fas fa-edit"></i></a>
                            <a href="?delete=<?= $product['id'] ?>" class="btn btn-sm btn-danger" title="ডিলিট" onclick="return confirmDelete('এই প্রোডাক্ট মুছে ফেলতে চান?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($products)): ?>
                    <tr><td colspan="8" class="text-center" style="padding:40px;">
                        <div class="empty-state">
                            <i class="fas fa-box-open"></i>
                            <h3>কোনো প্রোডাক্ট নেই</h3>
                            <p>প্রথম প্রোডাক্ট যোগ করুন</p>
                            <a href="<?= ADMIN_URL ?>/add_product.php" class="btn btn-primary"><i class="fas fa-plus"></i> প্রোডাক্ট যোগ করুন</a>
                        </div>
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php if ($page > 1): ?>
        <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&category=<?= $categoryFilter ?>&status=<?= $statusFilter ?>">←</a>
    <?php endif; ?>
    
    <?php for ($i = max(1, $page-2); $i <= min($totalPages, $page+2); $i++): ?>
        <?php if ($i === $page): ?>
            <span class="active"><?= $i ?></span>
        <?php else: ?>
            <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&category=<?= $categoryFilter ?>&status=<?= $statusFilter ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>
    
    <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&category=<?= $categoryFilter ?>&status=<?= $statusFilter ?>">→</a>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
