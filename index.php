<?php
// BhaloBuy Homepage - Fully Dynamic
require_once __DIR__ . '/includes/functions.php';

$sliders = getActiveSliders();
$featuredProducts = getProducts(['featured' => true], 8);
$newProducts = getProducts(['new' => true], 8);
$hotProducts = getProducts(['hot' => true], 8);
$categories = getCategories();

include __DIR__ . '/includes/header.php';
?>

<!-- Hero Slider -->
<?php if (!empty($sliders)): ?>
<div class="container">
    <div class="hero-slider">
        <?php foreach ($sliders as $i => $slider): ?>
        <div class="slide <?= $i === 0 ? 'active' : '' ?>">
            <?php if ($slider['image']): ?>
                <img src="<?= UPLOAD_URL . 'sliders/' . $slider['image'] ?>" alt="<?= clean($slider['title']) ?>">
            <?php endif; ?>
            <div class="slide-content">
                <?php if ($slider['title']): ?><h2><?= clean($slider['title']) ?></h2><?php endif; ?>
                <?php if ($slider['subtitle']): ?><p><?= clean($slider['subtitle']) ?></p><?php endif; ?>
                <?php if ($slider['link']): ?>
                    <a href="<?= $slider['link'] ?>" class="slide-btn"><?= $slider['button_text'] ?: getSetting('btn_view_details', 'বিস্তারিত দেখুন') ?></a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if (count($sliders) > 1): ?>
        <div class="slider-dots">
            <?php foreach ($sliders as $i => $slider): ?>
                <span class="<?= $i === 0 ? 'active' : '' ?>"></span>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<!-- Categories Section -->
<?php if (!empty($categories)): ?>
<div class="container">
    <div class="section-header">
        <h2>ক্যাটাগরি</h2>
        <p>আপনার পছন্দের ক্যাটাগরি বেছে নিন</p>
    </div>
    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(150px, 1fr)); gap:16px; margin-bottom:40px;">
        <?php foreach ($categories as $cat): ?>
        <a href="<?= BASE_URL ?>/products.php?category=<?= $cat['id'] ?>" style="background:var(--card-bg); border-radius:12px; padding:20px; text-align:center; box-shadow:var(--shadow); transition:all 0.3s; display:block; color:var(--text);">
            <?php if ($cat['image']): ?>
                <img src="<?= UPLOAD_URL . 'categories/' . $cat['image'] ?>" style="width:60px; height:60px; border-radius:50%; object-fit:cover; margin-bottom:10px;">
            <?php else: ?>
                <i class="<?= $cat['icon'] ?: 'fas fa-folder' ?>" style="font-size:36px; color:var(--primary); margin-bottom:10px; display:block;"></i>
            <?php endif; ?>
            <span style="font-weight:600; font-size:14px;"><?= clean($cat['name']) ?></span>
            <small style="display:block; color:var(--text-muted); margin-top:4px;"><?= getCategoryProductCount($cat['id']) ?> প্রোডাক্ট</small>
        </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Featured Products -->
<?php if (!empty($featuredProducts)): ?>
<div class="container">
    <div class="section-header">
        <h2>⭐ ফিচার্ড প্রোডাক্ট</h2>
        <p>আমাদের সেরা ও সবচেয়ে জনপ্রিয় প্রোডাক্ট</p>
    </div>
    <div class="products-grid">
        <?php foreach ($featuredProducts as $product): ?>
            <?php include __DIR__ . '/includes/product_card.php'; ?>
        <?php endforeach; ?>
    </div>
    <div style="text-align:center; margin-top:30px;">
        <a href="<?= BASE_URL ?>/products.php" class="btn-outline btn-lg">সব প্রোডাক্ট দেখুন →</a>
    </div>
</div>
<?php endif; ?>

<!-- New Arrivals -->
<?php if (!empty($newProducts)): ?>
<div class="container" style="margin-top:50px;">
    <div class="section-header">
        <h2>🆕 নতুন প্রোডাক্ট</h2>
        <p>সর্বশেষ যুক্ত হওয়া প্রোডাক্টগুলো দেখুন</p>
    </div>
    <div class="products-grid">
        <?php foreach ($newProducts as $product): ?>
            <?php include __DIR__ . '/includes/product_card.php'; ?>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Hot Products -->
<?php if (!empty($hotProducts)): ?>
<div class="container" style="margin-top:50px;">
    <div class="section-header">
        <h2>🔥 হট প্রোডাক্ট</h2>
        <p>সবচেয়ে বেশি বিক্রিত প্রোডাক্ট</p>
    </div>
    <div class="products-grid">
        <?php foreach ($hotProducts as $product): ?>
            <?php include __DIR__ . '/includes/product_card.php'; ?>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Features Section -->
<div class="container" style="margin-top:50px;">
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:20px;">
        <div style="background:var(--card-bg); border-radius:12px; padding:24px; text-align:center; box-shadow:var(--shadow);">
            <i class="fas fa-truck" style="font-size:36px; color:var(--primary); margin-bottom:12px;"></i>
            <h4 style="margin-bottom:6px;">দ্রুত ডেলিভারি</h4>
            <p style="color:var(--text-muted); font-size:14px;">ঢাকায় <?= getSetting('delivery_time_inside', '১-২ দিন') ?>, বাইরে <?= getSetting('delivery_time_outside', '৩-৫ দিন') ?></p>
        </div>
        <div style="background:var(--card-bg); border-radius:12px; padding:24px; text-align:center; box-shadow:var(--shadow);">
            <i class="fas fa-shield-alt" style="font-size:36px; color:var(--primary); margin-bottom:12px;"></i>
            <h4 style="margin-bottom:6px;">নিরাপদ পেমেন্ট</h4>
            <p style="color:var(--text-muted); font-size:14px;">বিকাশ, নগদ, ক্যাশ অন ডেলিভারি</p>
        </div>
        <div style="background:var(--card-bg); border-radius:12px; padding:24px; text-align:center; box-shadow:var(--shadow);">
            <i class="fas fa-undo" style="font-size:36px; color:var(--primary); margin-bottom:12px;"></i>
            <h4 style="margin-bottom:6px;">সহজ রিটার্ন</h4>
            <p style="color:var(--text-muted); font-size:14px;">৭ দিনের মধ্যে রিটার্ন সুবিধা</p>
        </div>
        <div style="background:var(--card-bg); border-radius:12px; padding:24px; text-align:center; box-shadow:var(--shadow);">
            <i class="fas fa-headset" style="font-size:36px; color:var(--primary); margin-bottom:12px;"></i>
            <h4 style="margin-bottom:6px;">২৪/৭ সাপোর্ট</h4>
            <p style="color:var(--text-muted); font-size:14px;">যেকোনো সময় যোগাযোগ করুন</p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
