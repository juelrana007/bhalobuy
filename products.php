<?php
$pageTitle = 'সব প্রোডাক্ট';
require_once __DIR__ . '/includes/functions.php';

$categoryId = (int) ($_GET['category'] ?? 0);
$sort = $_GET['sort'] ?? 'newest';
$search = $_GET['q'] ?? '';
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$filters = [
    'category_id' => $categoryId ?: null,
    'sort' => $sort,
    'search' => $search,
    'in_stock' => true,
];

$products = getProducts($filters, $perPage, $offset);

// Count total for pagination
$countFilters = $filters;
unset($countFilters['sort']);
$countProducts = getProducts($countFilters, 10000, 0);
$total = count($countProducts);
$totalPages = ceil($total / $perPage);

// Category info
$categoryInfo = $categoryId ? getCategoryById($categoryId) : null;
if ($categoryInfo) $pageTitle = $categoryInfo['name'];

include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><?= $categoryInfo ? clean($categoryInfo['name']) : 'সব প্রোডাক্ট' ?></h1>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>">হোম</a> / 
            <?php if ($categoryInfo): ?>
                <a href="<?= BASE_URL ?>/products.php">প্রোডাক্ট</a> / <?= clean($categoryInfo['name']) ?>
            <?php else: ?>
                প্রোডাক্ট
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container">
    <div class="shop-grid">
        <!-- Sidebar -->
        <aside class="sidebar-filter">
            <h3>ক্যাটাগরি</h3>
            <div class="category-list">
                <a href="<?= BASE_URL ?>/products.php" class="<?= !$categoryId ? 'active' : '' ?>">সব প্রোডাক্ট</a>
                <?php foreach (getCategories() as $cat): ?>
                    <a href="<?= BASE_URL ?>/products.php?category=<?= $cat['id'] ?>" class="<?= $categoryId == $cat['id'] ? 'active' : '' ?>">
                        <?= clean($cat['name']) ?>
                        <small style="float:right;"><?= getCategoryProductCount($cat['id']) ?></small>
                    </a>
                <?php endforeach; ?>
            </div>
            
            <div class="price-filter">
                <h3>মূল্য ফিল্টার</h3>
                <form method="GET">
                    <?php if ($categoryId): ?><input type="hidden" name="category" value="<?= $categoryId ?>"><?php endif; ?>
                    <div class="price-inputs">
                        <input type="number" name="min_price" placeholder="মিন" value="<?= $_GET['min_price'] ?? '' ?>">
                        <input type="number" name="max_price" placeholder="ম্যাক্স" value="<?= $_GET['max_price'] ?? '' ?>">
                    </div>
                    <button type="submit" class="btn-primary btn-sm btn-block">ফিল্টার</button>
                </form>
            </div>
        </aside>
        
        <!-- Products -->
        <div>
            <!-- Sort Bar -->
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
                <span style="color:var(--text-muted); font-size:14px;"><?= $total ?> প্রোডাক্ট পাওয়া গেছে</span>
                <select onchange="window.location.href=this.value" style="padding:8px 12px; border:1px solid var(--border); border-radius:8px; font-family:inherit;">
                    <option value="?sort=newest&category=<?= $categoryId ?>" <?= $sort === 'newest' ? 'selected' : '' ?>>নতুন প্রথমে</option>
                    <option value="?sort=price_low&category=<?= $categoryId ?>" <?= $sort === 'price_low' ? 'selected' : '' ?>>দাম: কম থেকে বেশি</option>
                    <option value="?sort=price_high&category=<?= $categoryId ?>" <?= $sort === 'price_high' ? 'selected' : '' ?>>দাম: বেশি থেকে কম</option>
                    <option value="?sort=popular&category=<?= $categoryId ?>" <?= $sort === 'popular' ? 'selected' : '' ?>>সবচেয়ে জনপ্রিয়</option>
                </select>
            </div>
            
            <?php if (!empty($products)): ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <?php include __DIR__ . '/includes/product_card.php'; ?>
                    <?php endforeach; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <div style="display:flex; justify-content:center; gap:8px; margin-top:30px;">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page-1 ?>&sort=<?= $sort ?>&category=<?= $categoryId ?>" style="padding:8px 14px; background:var(--card-bg); border:1px solid var(--border); border-radius:8px;">←</a>
                    <?php endif; ?>
                    <?php for ($i = max(1, $page-2); $i <= min($totalPages, $page+2); $i++): ?>
                        <a href="?page=<?= $i ?>&sort=<?= $sort ?>&category=<?= $categoryId ?>" style="padding:8px 14px; background:<?= $i === $page ? 'var(--primary)' : 'var(--card-bg)' ?>; color:<?= $i === $page ? '#fff' : 'var(--text)' ?>; border:1px solid var(--border); border-radius:8px;"><?= $i ?></a>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?= $page+1 ?>&sort=<?= $sort ?>&category=<?= $categoryId ?>" style="padding:8px 14px; background:var(--card-bg); border:1px solid var(--border); border-radius:8px;">→</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <h3>কোনো প্রোডাক্ট পাওয়া যায়নি</h3>
                    <p>অন্য ক্যাটাগরি বা ফিল্টার চেষ্টা করুন</p>
                    <a href="<?= BASE_URL ?>/products.php" class="btn-primary">সব প্রোডাক্ট দেখুন</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
