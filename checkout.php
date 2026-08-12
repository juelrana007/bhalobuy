<?php
$pageTitle = 'চেকআউট';
require_once __DIR__ . '/includes/functions.php';

// Handle Buy Now
if (isset($_GET['buy_now'])) {
    $pid = (int) $_GET['buy_now'];
    $product = getProductById($pid);
    if ($product && $product['stock'] > 0) {
        $_SESSION['buy_now'] = [
            'product_id' => $pid,
            'name' => $product['name'],
            'price' => $product['sale_price'] ?: $product['price'],
            'image' => $product['image'],
            'quantity' => 1,
            'stock' => $product['stock']
        ];
    }
}

$cart = isset($_SESSION['buy_now']) ? ['buy_now' => $_SESSION['buy_now']] : getCart();
$subtotal = 0;
foreach ($cart as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

if (empty($cart)) {
    redirect(BASE_URL . '/cart.php');
}

// Process Order
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name']);
    $phone = clean($_POST['phone']);
    $email = clean($_POST['email']);
    $address = clean($_POST['address']);
    $city = clean($_POST['city']);
    $area = $_POST['area'];
    $payment_method = $_POST['payment_method'];
    $transaction_id = clean($_POST['transaction_id'] ?? '');
    $customer_note = clean($_POST['customer_note'] ?? '');
    
    $deliveryCharge = calculateDeliveryCharge($area, $subtotal);
    $total = $subtotal + $deliveryCharge;
    
    // Create order
    $orderNumber = generateOrderNumber();
    $stmt = $pdo->prepare("INSERT INTO orders (order_number, customer_name, customer_phone, customer_email, shipping_address, shipping_city, shipping_area, subtotal, delivery_charge, total_amount, payment_method, transaction_id, customer_note) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    
    // Save customer
    $custStmt = $pdo->prepare("INSERT INTO customers (name, phone, email, address, city) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE name=VALUES(name), email=VALUES(email), address=VALUES(address), city=VALUES(city)");
    $custStmt->execute([$name, $phone, $email, $address, $city]);
    
    $stmt->execute([$orderNumber, $name, $phone, $email, $address, $city, $area, $subtotal, $deliveryCharge, $total, $payment_method, $transaction_id, $customer_note]);
    $orderId = $pdo->lastInsertId();
    
    // Save order items
    $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, product_image, quantity, price, total) VALUES (?,?,?,?,?,?,?)");
    foreach ($cart as $item) {
        $itemStmt->execute([$orderId, $item['product_id'], $item['name'], $item['image'] ?? '', $item['quantity'], $item['price'], $item['price'] * $item['quantity']]);
        // Decrease stock
        $pdo->prepare("UPDATE products SET stock = stock - ?, sales_count = sales_count + ? WHERE id = ?")->execute([$item['quantity'], $item['quantity'], $item['product_id']]);
    }
    
    // Clear cart
    clearCart();
    unset($_SESSION['buy_now']);
    
    $_SESSION['last_order'] = $orderNumber;
    redirect(BASE_URL . '/order_success.php');
}

include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-credit-card"></i> <?= getSetting('btn_checkout', 'অর্ডার কনফার্ম করুন') ?></h1>
        <div class="breadcrumb"><a href="<?= BASE_URL ?>">হোম</a> / <a href="<?= BASE_URL ?>/cart.php">কার্ট</a> / চেকআউট</div>
    </div>
</div>

<div class="container">
    <form method="POST">
        <div class="checkout-grid">
            <!-- Customer Info -->
            <div>
                <div style="background:var(--card-bg); border-radius:var(--radius); padding:24px; box-shadow:var(--shadow); margin-bottom:20px;">
                    <h3 style="margin-bottom:16px;"><i class="fas fa-user"></i> ডেলিভারি তথ্য</h3>
                    <div class="form-group">
                        <label>আপনার নাম <span style="color:var(--danger);">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="পুরো নাম লিখুন">
                    </div>
                    <div class="form-group">
                        <label>মোবাইল নম্বর <span style="color:var(--danger);">*</span></label>
                        <input type="tel" name="phone" class="form-control" required placeholder="01XXXXXXXXX">
                    </div>
                    <div class="form-group">
                        <label>ইমেইল (ঐচ্ছিক)</label>
                        <input type="email" name="email" class="form-control" placeholder="example@email.com">
                    </div>
                    <div class="form-group">
                        <label>সম্পূর্ণ ঠিকানা <span style="color:var(--danger);">*</span></label>
                        <textarea name="address" class="form-control" rows="3" required placeholder="বাসা নং, রোড, এলাকা"></textarea>
                    </div>
                    <div class="form-group">
                        <label>শহর <span style="color:var(--danger);">*</span></label>
                        <input type="text" name="city" class="form-control" required placeholder="ঢাকা / চট্টগ্রাম / etc.">
                    </div>
                </div>

                <!-- Delivery Area -->
                <div style="background:var(--card-bg); border-radius:var(--radius); padding:24px; box-shadow:var(--shadow); margin-bottom:20px;">
                    <h3 style="margin-bottom:16px;"><i class="fas fa-truck"></i> ডেলিভারি এলাকা</h3>
                    <div class="payment-options">
                        <label class="payment-option selected">
                            <input type="radio" name="area" value="inside_dhaka" checked data-charge="<?= getSetting('delivery_charge_inside_dhaka', 60) ?>" onchange="handleAreaChange(this)">
                            <div>
                                <strong>ঢাকার ভিতরে</strong>
                                <small style="display:block; color:var(--text-muted);">ডেলিভারি চার্জ: <?= formatPrice(getSetting('delivery_charge_inside_dhaka', 60)) ?> | <?= getSetting('delivery_time_inside', '১-২ দিন') ?></small>
                            </div>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="area" value="outside_dhaka" data-charge="<?= getSetting('delivery_charge_outside_dhaka', 120) ?>" onchange="handleAreaChange(this)">
                            <div>
                                <strong>ঢাকার বাইরে</strong>
                                <small style="display:block; color:var(--text-muted);">ডেলিভারি চার্জ: <?= formatPrice(getSetting('delivery_charge_outside_dhaka', 120)) ?> | <?= getSetting('delivery_time_outside', '৩-৫ দিন') ?></small>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Payment Method -->
                <div style="background:var(--card-bg); border-radius:var(--radius); padding:24px; box-shadow:var(--shadow);">
                    <h3 style="margin-bottom:16px;"><i class="fas fa-credit-card"></i> পেমেন্ট মেথড</h3>
                    <div class="payment-options">
                        <?php if (getSetting('enable_cod')): ?>
                        <label class="payment-option selected">
                            <input type="radio" name="payment_method" value="cod" checked>
                            <div>
                                <strong><i class="fas fa-money-bill-wave"></i> ক্যাশ অন ডেলিভারি</strong>
                                <small style="display:block; color:var(--text-muted);">প্রোডাক্ট পেয়ে টাকা দিন</small>
                            </div>
                        </label>
                        <?php endif; ?>
                        <?php if (getSetting('enable_bkash')): ?>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="bkash">
                            <div>
                                <strong><i class="fas fa-mobile-alt" style="color:#e2136e;"></i> বিকাশ</strong>
                                <small style="display:block; color:var(--text-muted);">নম্বর: <?= getSetting('bkash_number') ?: 'শীঘ্রই আসছে' ?></small>
                            </div>
                        </label>
                        <?php endif; ?>
                        <?php if (getSetting('enable_nagad')): ?>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="nagad">
                            <div>
                                <strong><i class="fas fa-wallet" style="color:#f6921e;"></i> নগদ</strong>
                                <small style="display:block; color:var(--text-muted);">নম্বর: <?= getSetting('nagad_number') ?: 'শীঘ্রই আসছে' ?></small>
                            </div>
                        </label>
                        <?php endif; ?>
                        <?php if (getSetting('enable_rocket')): ?>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="rocket">
                            <div>
                                <strong><i class="fas fa-rocket" style="color:#8c2f8b;"></i> রকেট</strong>
                                <small style="display:block; color:var(--text-muted);">নম্বর: <?= getSetting('rocket_number') ?: 'শীঘ্রই আসছে' ?></small>
                            </div>
                        </label>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label>অর্ডার নোট (ঐচ্ছিক)</label>
                        <textarea name="customer_note" class="form-control" rows="2" placeholder="কোনো বিশেষ নির্দেশনা থাকলে লিখুন"></textarea>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div>
                <div class="cart-summary" style="position:sticky; top:120px;">
                    <h3>অর্ডার সামারি</h3>
                    
                    <!-- Items -->
                    <?php foreach ($cart as $item): ?>
                    <div style="display:flex; gap:10px; padding:10px 0; border-bottom:1px solid var(--border);">
                        <img src="<?= $item['image'] ? UPLOAD_URL . 'products/' . $item['image'] : BASE_URL . '/assets/images/no-product.png' ?>" style="width:50px; height:50px; border-radius:8px; object-fit:cover;">
                        <div style="flex:1;">
                            <small style="font-weight:600;"><?= clean($item['name']) ?></small>
                            <small style="display:block; color:var(--text-muted);">x<?= $item['quantity'] ?></small>
                        </div>
                        <strong><?= formatPrice($item['price'] * $item['quantity']) ?></strong>
                    </div>
                    <?php endforeach; ?>
                    
                    <input type="hidden" id="subtotalValue" value="<?= $subtotal ?>">
                    
                    <div class="summary-row" style="margin-top:12px;">
                        <span>সাবটোটাল:</span>
                        <span><?= formatPrice($subtotal) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>ডেলিভারি চার্জ:</span>
                        <span id="deliveryCharge"><?= formatPrice((float)getSetting('delivery_charge_inside_dhaka', 60)) ?></span>
                    </div>
                    <?php if ((float)getSetting('free_delivery_min_amount') > 0 && $subtotal >= (float)getSetting('free_delivery_min_amount')): ?>
                    <div class="summary-row" style="color:var(--success);">
                        <span>ফ্রি ডেলিভারি!</span>
                        <span>-</span>
                    </div>
                    <?php endif; ?>
                    <div class="summary-total">
                        <span>সর্বমোট:</span>
                        <span id="totalAmount" style="color:var(--primary);"><?= formatPrice($subtotal + (float)getSetting('delivery_charge_inside_dhaka', 60)) ?></span>
                    </div>
                    
                    <button type="submit" class="btn-primary btn-block btn-lg" style="margin-top:20px;">
                        <i class="fas fa-check-circle"></i> <?= getSetting('btn_checkout', 'অর্ডার কনফার্ম করুন') ?>
                    </button>
                    
                    <div style="margin-top:12px; text-align:center; font-size:12px; color:var(--text-muted);">
                        <i class="fas fa-lock"></i> আপনার তথ্য সম্পূর্ণ নিরাপদ
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
