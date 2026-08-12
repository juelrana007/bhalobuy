<?php
$query = $_GET['q'] ?? '';
$pageTitle = $query ? "খুঁজুন: {$query}" : "খুঁজুন";
require_once __DIR__ . '/includes/functions.php';

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$products = $query ? getProducts(['search' => $query], $perPage, $offset) : [];

include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-search"></i> <?= $query ? 'খোঁজ ফলাফল: ' . clean($query) : 'খুঁজুন' ?></h1>
        <div class="breadcrumb"><a href="<?= BASE_URL ?>">হোম</a> / সার্চ</div>
    </div>
</div>

<div class="container">
    <div style="max-width:600px; margin:0 auto 30px;">
        <form class="search-form" action="" method="GET" style="width:100%; max-width:100%;">
            <input type="text" name="q" value="<?= clean($query) ?>" placeholder="প্রোডাক্ট নাম লিখুন..." style="flex:1;">
            <button type="submit"><?= getSetting('btn_search', 'খুঁজুন') ?></button>
        </form>
    </div>
    
    <?php if ($query): ?>
        <?php if (!empty($products)): ?>
            <p style="color:var(--text-muted); margin-bottom:20px;"><?= count($products) ?> প্রোডাক্ট পাওয়া গেছে</p>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <?php include __DIR__ . '/includes/product_card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-search"></i>
                <h3>"<?= clean($query) ?>" এর জন্য কোনো ফলাফল নেই</h3>
                <p>অন্য কিছু খুঁজে দেখুন অথবা সব প্রোডাক্ট দেখুন</p>
                <a href="<?= BASE_URL ?>/products.php" class="btn-primary">সব প্রোডাক্ট দেখুন</a>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-search"></i>
            <h3>কিছু খুঁজুন</h3>
            <p>উপরের সার্চ বক্সে প্রোডাক্টের নাম লিখুন</p>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
