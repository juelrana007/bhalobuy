<?php
$pageTitle = 'শপিং কার্ট';
require_once __DIR__ . '/includes/functions.php';

// Remove item
if (isset($_GET['remove'])) {
    removeFromCart($_GET['remove']);
    setFlash('success', 'প্রোডাক্ট কার্ট থেকে সরানো হয়েছে!');
    redirect(BASE_URL . '/cart.php');
}

// Update quantities
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $key => $qty) {
        updateCartQuantity($key, (int) $qty);
    }
    setFlash('success', 'কার্ট আপডেট হয়েছে!');
    redirect(BASE_URL . '/cart.php');
}

$cart = getCart();
$subtotal = getCartTotal();

include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-shopping-cart"></i> শপিং কার্ট</h1>
        <div class="breadcrumb"><a href="<?= BASE_URL ?>">হোম</a> / কার্ট</div>
    </div>
</div>

<div class="container">
    <?php if (!empty($cart)): ?>
    <form method="POST">
        <div style="display:grid; grid-template-columns:1fr 350px; gap:30px;">
            <!-- Cart Items -->
            <div>
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>প্রোডাক্ট</th>
                            <th>দাম</th>
                            <th>পরিমাণ</th>
                            <th>মোট</th>
                            <th width="50"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $key => $item): ?>
                        <tr>
                            <td>
                                <div class="cart-item-info">
                                    <img src="<?= $item['image'] ? UPLOAD_URL . 'products/' . $item['image'] : BASE_URL . '/assets/images/no-product.png' ?>" alt="">
                                    <div>
                                        <strong><?= clean($item['name']) ?></strong>
                                        <?php if ($item['variant']): ?>
                                            <small style="display:block; color:var(--text-muted);"><?= clean($item['variant']) ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td><?= formatPrice($item['price']) ?></td>
                            <td>
                                <div class="cart-qty">
                                    <button type="button" onclick="changeQty('qty_<?= $key ?>', -1)">-</button>
                                    <input type="number" name="qty[<?= $key ?>]" id="qty_<?= $key ?>" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>">
                                    <button type="button" onclick="changeQty('qty_<?= $key ?>', 1)">+</button>
                                </div>
                            </td>
                            <td><strong><?= formatPrice($item['price'] * $item['quantity']) ?></strong></td>
                            <td><a href="?remove=<?= $key ?>" class="cart-remove"><i class="fas fa-trash"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div style="margin-top:16px; display:flex; gap:10px;">
                    <button type="submit" name="update_cart" class="btn-outline"><i class="fas fa-sync"></i> আপডেট করুন</button>
                    <a href="<?= BASE_URL ?>/products.php" class="btn-outline"><?= getSetting('btn_continue_shopping', 'কেনাকাটা চালিয়ে যান') ?></a>
                </div>
            </div>
            
            <!-- Cart Summary -->
            <div class="cart-summary">
                <h3>অর্ডার সামারি</h3>
                <div class="summary-row">
                    <span>সাবটোটাল:</span>
                    <span><?= formatPrice($subtotal) ?></span>
                </div>
                <div class="summary-row">
                    <span>ডেলিভারি চার্জ:</span>
                    <span>চেকআউটে দেখানো হবে</span>
                </div>
                <div class="summary-total">
                    <span>মোট:</span>
                    <span style="color:var(--primary);"><?= formatPrice($subtotal) ?></span>
                </div>
                <div style="margin-top:20px;">
                    <a href="<?= BASE_URL ?>/checkout.php" class="btn-primary btn-block btn-lg">
                        <?= getSetting('btn_checkout', 'অর্ডার কনফার্ম করুন') ?> →
                    </a>
                </div>
                <div style="margin-top:16px; padding:12px; background:var(--primary-light); border-radius:8px; text-align:center; font-size:13px;">
                    <i class="fas fa-truck"></i> <?= formatPrice((float)getSetting('free_delivery_min_amount')) ?>+ অর্ডারে ফ্রি ডেলিভারি!
                </div>
            </div>
        </div>
    </form>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-shopping-cart"></i>
            <h3>আপনার কার্ট খালি</h3>
            <p>এখনো কোনো প্রোডাক্ট যোগ করেননি!</p>
            <a href="<?= BASE_URL ?>/products.php" class="btn-primary btn-lg">
                <i class="fas fa-shopping-bag"></i> <?= getSetting('btn_continue_shopping', 'কেনাকাটা চালিয়ে যান') ?>
            </a>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
