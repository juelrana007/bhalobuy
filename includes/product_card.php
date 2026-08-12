<?php
// Product Card Include
$discount = getDiscountPercent($product['price'], $product['sale_price']);
?>
<div class="product-card">
    <div class="product-card-image">
        <a href="<?= BASE_URL ?>/product.php?slug=<?= $product['slug'] ?>">
            <img src="<?= getProductImage($product) ?>" alt="<?= clean($product['name']) ?>">
        </a>
        <div class="product-badges">
            <?php if ($discount > 0): ?>
                <span class="product-badge badge-sale">-<?= $discount ?>%</span>
            <?php endif; ?>
            <?php if ($product['is_new']): ?>
                <span class="product-badge badge-new">NEW</span>
            <?php endif; ?>
            <?php if ($product['is_hot']): ?>
                <span class="product-badge badge-hot">HOT</span>
            <?php endif; ?>
        </div>
    </div>
    <div class="product-card-info">
        <div class="product-card-category"><?= clean($product['category_name'] ?? '') ?></div>
        <h3 class="product-card-title">
            <a href="<?= BASE_URL ?>/product.php?slug=<?= $product['slug'] ?>"><?= clean($product['name']) ?></a>
        </h3>
        <div class="product-card-price">
            <span class="price-current"><?= formatPrice($product['sale_price'] ?: $product['price']) ?></span>
            <?php if ($product['sale_price']): ?>
                <span class="price-old"><?= formatPrice($product['price']) ?></span>
            <?php endif; ?>
        </div>
        <?php if ($product['stock'] > 0): ?>
            <button class="product-card-btn" onclick="addToCart(<?= $product['id'] ?>, this)" data-text="<i class='fas fa-cart-plus'></i> <?= getSetting('btn_add_to_cart', 'কার্টে যোগ করুন') ?>">
                <i class="fas fa-cart-plus"></i> <?= getSetting('btn_add_to_cart', 'কার্টে যোগ করুন') ?>
            </button>
        <?php else: ?>
            <button class="product-card-btn" disabled style="opacity:0.5;">স্টক নেই</button>
        <?php endif; ?>
    </div>
</div>
