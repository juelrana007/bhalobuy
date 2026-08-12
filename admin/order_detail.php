<?php
$pageTitle = 'অর্ডার বিস্তারিত';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_id']);
    redirect(ADMIN_URL . '/index.php');
}

$orderId = (int) ($_GET['id'] ?? 0);
if (!$orderId) redirect(ADMIN_URL . '/orders.php');

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $newStatus = $_POST['order_status'];
    $adminNote = clean($_POST['admin_note'] ?? '');
    $trackingNumber = clean($_POST['tracking_number'] ?? '');
    
    $updateFields = ['order_status = ?', 'admin_note = ?', 'tracking_number = ?'];
    $params = [$newStatus, $adminNote, $trackingNumber];
    
    if ($newStatus === 'shipped') $updateFields[] = 'shipped_at = NOW()';
    if ($newStatus === 'delivered') {
        $updateFields[] = 'delivered_at = NOW()';
        $updateFields[] = "payment_status = 'paid'";
    }
    
    $params[] = $orderId;
    $pdo->prepare("UPDATE orders SET " . implode(', ', $updateFields) . " WHERE id = ?")->execute($params);
    
    logActivity('update_order', "অর্ডার #{$orderId} আপডেট");
    setFlash('success', 'অর্ডার আপডেট হয়েছে!');
    redirect(ADMIN_URL . '/order_detail.php?id=' . $orderId);
}

// Get Order
$order = $pdo->prepare("SELECT o.* FROM orders o WHERE o.id = ?");
$order->execute([$orderId]);
$order = $order->fetch();

if (!$order) {
    setFlash('danger', 'অর্ডার পাওয়া যায়নি');
    redirect(ADMIN_URL . '/orders.php');
}

// Get Items
$items = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$items->execute([$orderId]);
$items = $items->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<a href="<?= ADMIN_URL ?>/orders.php" class="back-link">
    <i class="fas fa-arrow-left"></i> অর্ডার তালিকায় ফিরুন
</a>

<div class="row-2">
    <!-- Order Info -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-shopping-bag"></i> অর্ডার #<?= $order['order_number'] ?></h3>
                <span class="status-badge status-<?= getOrderStatusColor($order['order_status']) ?>" style="font-size:14px;">
                    <?= getOrderStatusBangla($order['order_status']) ?>
                </span>
            </div>
            <div class="card-body">
                <!-- Order Items -->
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>প্রোডাক্ট</th>
                                <th>দাম</th>
                                <th>পরিমাণ</th>
                                <th>মোট</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <div class="product-cell">
                                        <?php if ($item['product_image']): ?>
                                            <img src="<?= UPLOAD_URL . 'products/' . $item['product_image'] ?>" class="product-thumb-sm">
                                        <?php endif; ?>
                                        <div>
                                            <strong><?= clean($item['product_name']) ?></strong>
                                            <?php if ($item['variant_info']): ?>
                                                <br><small style="color:var(--text-muted);"><?= clean($item['variant_info']) ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><?= formatPrice($item['price']) ?></td>
                                <td><?= $item['quantity'] ?></td>
                                <td><strong><?= formatPrice($item['total']) ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Order Summary -->
                <div style="border-top:1px solid var(--border); padding-top:16px; margin-top:16px;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                        <span>সাবটোটাল:</span>
                        <span><?= formatPrice($order['subtotal']) ?></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                        <span>ডেলিভারি চার্জ:</span>
                        <span><?= formatPrice($order['delivery_charge']) ?></span>
                    </div>
                    <?php if ($order['discount_amount'] > 0): ?>
                    <div style="display:flex; justify-content:space-between; margin-bottom:8px; color:var(--success);">
                        <span>ডিসকাউন্ট<?= $order['coupon_code'] ? ' (' . $order['coupon_code'] . ')' : '' ?>:</span>
                        <span>-<?= formatPrice($order['discount_amount']) ?></span>
                    </div>
                    <?php endif; ?>
                    <div style="display:flex; justify-content:space-between; font-size:18px; font-weight:700; border-top:2px solid var(--border); padding-top:12px; margin-top:8px;">
                        <span>সর্বমোট:</span>
                        <span style="color:var(--primary);"><?= formatPrice($order['total_amount']) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Customer & Status -->
    <div>
        <!-- Customer Info -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-user"></i> কাস্টমার তথ্য</h3>
            </div>
            <div class="card-body">
                <p><strong>নাম:</strong> <?= clean($order['customer_name']) ?></p>
                <p><strong>ফোন:</strong> <a href="tel:<?= $order['customer_phone'] ?>"><?= $order['customer_phone'] ?></a></p>
                <?php if ($order['customer_email']): ?>
                    <p><strong>ইমেইল:</strong> <?= clean($order['customer_email']) ?></p>
                <?php endif; ?>
                <p><strong>ঠিকানা:</strong> <?= clean($order['shipping_address']) ?></p>
                <p><strong>শহর:</strong> <?= clean($order['shipping_city']) ?></p>
                <p><strong>এলাকা:</strong> <?= $order['shipping_area'] === 'inside_dhaka' ? 'ঢাকার ভিতরে' : 'ঢাকার বাইরে' ?></p>
                
                <hr style="margin:16px 0;">
                
                <p><strong>পেমেন্ট:</strong> <?= getPaymentMethodBangla($order['payment_method']) ?></p>
                <p><strong>পেমেন্ট স্ট্যাটাস:</strong> 
                    <span class="status-badge <?= $order['payment_status'] === 'paid' ? 'status-success' : 'status-warning' ?>">
                        <?= $order['payment_status'] === 'paid' ? 'পেইড' : 'পেন্ডিং' ?>
                    </span>
                </p>
                <?php if ($order['transaction_id']): ?>
                    <p><strong>ট্রানজেকশন ID:</strong> <?= clean($order['transaction_id']) ?></p>
                <?php endif; ?>
                <p><strong>অর্ডার তারিখ:</strong> <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></p>
                <?php if ($order['tracking_number']): ?>
                    <p><strong>ট্র্যাকিং:</strong> <?= clean($order['tracking_number']) ?></p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Update Status -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-edit"></i> স্ট্যাটাস আপডেট</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="update_status" value="1">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    
                    <div class="form-group">
                        <label>অর্ডার স্ট্যাটাস</label>
                        <select name="order_status" class="form-control">
                            <?php foreach (['pending','confirmed','processing','shipped','delivered','cancelled','returned'] as $s): ?>
                                <option value="<?= $s ?>" <?= $order['order_status'] === $s ? 'selected' : '' ?>><?= getOrderStatusBangla($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>ট্র্যাকিং নম্বর</label>
                        <input type="text" name="tracking_number" value="<?= clean($order['tracking_number']) ?>" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label>অ্যাডমিন নোট</label>
                        <textarea name="admin_note" class="form-control" rows="3"><?= clean($order['admin_note']) ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-save"></i> আপডেট করুন
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Print Invoice -->
        <div class="card">
            <div class="card-body" style="text-align:center;">
                <button onclick="printElement('invoiceArea')" class="btn btn-outline" style="width:100%;">
                    <i class="fas fa-print"></i> ইনভয়েস প্রিন্ট করুন
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Invoice for Print -->
<div id="invoiceArea" style="display:none;">
    <div style="text-align:center; padding:20px;">
        <h2><?= clean(getSetting('site_name')) ?></h2>
        <p>অর্ডার ইনভয়েস</p>
        <hr>
        <p><strong>অর্ডার #:</strong> <?= $order['order_number'] ?></p>
        <p><strong>তারিখ:</strong> <?= date('d M Y', strtotime($order['created_at'])) ?></p>
        <p><strong>নাম:</strong> <?= clean($order['customer_name']) ?></p>
        <p><strong>ফোন:</strong> <?= $order['customer_phone'] ?></p>
        <p><strong>ঠিকানা:</strong> <?= clean($order['shipping_address']) ?>, <?= clean($order['shipping_city']) ?></p>
        <hr>
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr><th style="border:1px solid #ddd;padding:8px;text-align:left;">প্রোডাক্ট</th><th style="border:1px solid #ddd;padding:8px;">দাম</th><th style="border:1px solid #ddd;padding:8px;">পরিমাণ</th><th style="border:1px solid #ddd;padding:8px;">মোট</th></tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td style="border:1px solid #ddd;padding:8px;"><?= clean($item['product_name']) ?></td>
                    <td style="border:1px solid #ddd;padding:8px;text-align:center;"><?= formatPrice($item['price']) ?></td>
                    <td style="border:1px solid #ddd;padding:8px;text-align:center;"><?= $item['quantity'] ?></td>
                    <td style="border:1px solid #ddd;padding:8px;text-align:right;"><?= formatPrice($item['total']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <hr>
        <p><strong>সর্বমোট: <?= formatPrice($order['total_amount']) ?></strong></p>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
