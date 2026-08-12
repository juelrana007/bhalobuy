<?php
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$product = getProductBySlug($slug);

if (!$product) {
    header("HTTP/1.0 404 Not Found");
    $pageTitle = 'প্রোডাক্ট পাওয়া যায়নি';
    include __DIR__ . '/includes/header.php';
    echo '<div class="container"><div class="empty-state"><i class="fas fa-box-open"></i><h3>প্রোডাক্ট পাওয়া যায়নি</h3><a href="' . BASE_URL . '/products.php" class="btn-primary">সব প্রোডাক্ট দেখুন</a></div></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

// Increment views
$pdo->prepare("UPDATE products SET views = views + 1 WHERE id = ?")->execute([$product['id']]);

$pageTitle = $product['name'];
$metaDescription = $product['meta_description'] ?: $product['short_description'];
$reviews = getApprovedReviews($product['id']);
$rating = getProductRating($product['id']);
$gallery = json_decode($product['gallery'] ?? '[]', true);
$relatedProducts = getProducts(['category_id' => $product['category_id']], 4);

include __DIR__ . '/includes/header.php';
?>

<div class="page-header" style="padding:20px 0;">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>">হোম</a> /
            <a href="<?= BASE_URL ?>/products.php">প্রোডাক্ট</a> /
            <?php if ($product['category_name']): ?>
                <a href="<?= BASE_URL ?>/products.php?category=<?= $product['category_id'] ?>"><?= clean($product['category_name']) ?></a> /
            <?php endif; ?>
            <?= clean($product['name']) ?>
        </div>
    </div>
</div>

<div class="container">
    <div class="product-detail-grid">
        <!-- Gallery -->
        <div class="product-gallery">
            <div class="product-main-image">
                <img id="mainProductImage" src="<?= getProductImage($product) ?>" alt="<?= clean($product['name']) ?>">
            </div>
            <?php if (!empty($gallery)): ?>
            <div class="product-thumbnails">
                <img src="<?= getProductImage($product) ?>" class="active" onclick="document.getElementById('mainProductImage').src=this.src;">
                <?php foreach ($gallery as $gImg): ?>
                    <img src="<?= UPLOAD_URL . 'products/' . $gImg ?>" onclick="document.getElementById('mainProductImage').src=this.src;">
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Info -->
        <div class="product-detail-info">
            <h1><?= clean($product['name']) ?></h1>
            
            <!-- Rating -->
            <?php if ($rating['total_reviews'] > 0): ?>
            <div style="display:flex; align-items:center; gap:8px; margin-bottom:12px;">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="fa<?= $i <= round($rating['avg_rating']) ? 's' : 'r' ?> fa-star" style="color:#f39c12;"></i>
                <?php endfor; ?>
                <span style="color:var(--text-muted); font-size:14px;"><?= number_format($rating['avg_rating'], 1) ?> (<?= $rating['total_reviews'] ?> রিভিউ)</span>
            </div>
            <?php endif; ?>
            
            <!-- Price -->
            <div class="product-detail-price">
                <?php $discount = getDiscountPercent($product['price'], $product['sale_price']); ?>
                <span class="price-current"><?= formatPrice($product['sale_price'] ?: $product['price']) ?></span>
                <?php if ($product['sale_price']): ?>
                    <span class="price-old"><?= formatPrice($product['price']) ?></span>
                    <span class="discount-badge">-<?= $discount ?>%</span>
                <?php endif; ?>
            </div>
            
            <!-- Stock -->
            <div class="product-stock">
                <?php if ($product['stock'] > 0): ?>
                    <i class="fas fa-check-circle stock-in"></i>
                    <span class="stock-in">স্টকে আছে (<?= $product['stock'] ?> টি)</span>
                <?php else: ?>
                    <i class="fas fa-times-circle stock-out"></i>
                    <span class="stock-out">স্টক নেই</span>
                <?php endif; ?>
            </div>
            
            <!-- Short Description -->
            <?php if ($product['short_description']): ?>
                <p class="product-short-desc"><?= clean($product['short_description']) ?></p>
            <?php endif; ?>
            
            <?php if ($product['stock'] > 0): ?>
            <!-- Quantity -->
            <div class="product-qty">
                <label>পরিমাণ:</label>
                <div class="cart-qty">
                    <button type="button" onclick="changeQty('product_qty', -1)">-</button>
                    <input type="number" id="product_qty" value="1" min="1" max="<?= $product['stock'] ?>">
                    <button type="button" onclick="changeQty('product_qty', 1)">+</button>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="product-actions">
                <button class="btn-primary btn-lg" onclick="addToCart(<?= $product['id'] ?>, this)" data-text="<i class='fas fa-cart-plus'></i> <?= getSetting('btn_add_to_cart', 'কার্টে যোগ করুন') ?>">
                    <i class="fas fa-cart-plus"></i> <?= getSetting('btn_add_to_cart', 'কার্টে যোগ করুন') ?>
                </button>
                <a href="<?= BASE_URL ?>/checkout.php?buy_now=<?= $product['id'] ?>" class="btn-outline btn-lg" style="background:var(--primary); color:#fff; border-color:var(--primary);">
                    <i class="fas fa-bolt"></i> <?= getSetting('btn_buy_now', 'এখনই কিনুন') ?>
                </a>
            </div>
            <?php endif; ?>
            
            <!-- Meta -->
            <div class="product-meta">
                <?php if ($product['category_name']): ?>
                    <p><strong>ক্যাটাগরি:</strong> <a href="<?= BASE_URL ?>/products.php?category=<?= $product['category_id'] ?>"><?= clean($product['category_name']) ?></a></p>
                <?php endif; ?>
                <?php if ($product['brand_name']): ?>
                    <p><strong>ব্র্যান্ড:</strong> <?= clean($product['brand_name']) ?></p>
                <?php endif; ?>
                <?php if ($product['sku']): ?>
                    <p><strong>SKU:</strong> <?= clean($product['sku']) ?></p>
                <?php endif; ?>
                <p><strong>ডেলিভারি:</strong> ঢাকায় <?= getSetting('delivery_time_inside', '১-২ দিন') ?>, বাইরে <?= getSetting('delivery_time_outside', '৩-৫ দিন') ?></p>
            </div>
        </div>
    </div>
    
    <!-- Product Tabs -->
    <div class="product-tabs">
        <div class="tab-buttons">
            <button class="tab-btn active" onclick="switchTab('tab-desc')">বিবরণ</button>
            <button class="tab-btn" onclick="switchTab('tab-reviews')">রিভিউ (<?= count($reviews) ?>)</button>
        </div>
        
        <div id="tab-desc" class="tab-content active">
            <div style="line-height:1.8; font-size:15px;">
                <?= $product['description'] ?: 'কোনো বিবরণ নেই' ?>
            </div>
        </div>
        
        <div id="tab-reviews" class="tab-content">
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $rev): ?>
                <div style="padding:16px; border:1px solid var(--border); border-radius:8px; margin-bottom:12px;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                        <strong><?= clean($rev['customer_name']) ?></strong>
                        <span style="color:var(--text-muted); font-size:13px;"><?= date('d M Y', strtotime($rev['created_at'])) ?></span>
                    </div>
                    <div style="margin-bottom:6px;">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fa<?= $i <= $rev['rating'] ? 's' : 'r' ?> fa-star" style="color:#f39c12;"></i>
                        <?php endfor; ?>
                    </div>
                    <p style="color:var(--text-muted);"><?= clean($rev['comment']) ?></p>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color:var(--text-muted); text-align:center; padding:30px;">কোনো রিভিউ নেই। প্রথম রিভিউ দিন!</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
    <div style="margin-top:50px;">
        <div class="section-header">
            <h2>সম্পর্কিত প্রোডাক্ট</h2>
        </div>
        <div class="products-grid">
            <?php foreach ($relatedProducts as $product): ?>
                <?php include __DIR__ . '/includes/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
