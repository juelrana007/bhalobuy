<?php
$pageTitle = 'অর্ডার সফল!';
require_once __DIR__ . '/includes/functions.php';

$orderNumber = $_SESSION['last_order'] ?? null;

include __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="order-success">
        <div class="check-icon">
            <i class="fas fa-check"></i>
        </div>
        <h2>🎉 অর্ডার সফলভাবে দেওয়া হয়েছে!</h2>
        <?php if ($orderNumber): ?>
            <p style="font-size:18px; margin:16px 0;">আপনার অর্ডার নম্বর: <strong style="color:var(--primary); font-size:22px;"><?= $orderNumber ?></strong></p>
        <?php endif; ?>
        <p style="color:var(--text-muted); margin-bottom:24px;">
            আমরা শীঘ্রই আপনার সাথে যোগাযোগ করবো।<br>
            যেকোনো প্রশ্নে <?= clean(getSetting('site_phone')) ?> নম্বরে কল করুন।
        </p>
        <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
            <a href="<?= BASE_URL ?>" class="btn-primary btn-lg">
                <i class="fas fa-home"></i> <?= getSetting('btn_continue_shopping', 'কেনাকাটা চালিয়ে যান') ?>
            </a>
            <a href="<?= BASE_URL ?>/products.php" class="btn-outline btn-lg">
                <i class="fas fa-shopping-bag"></i> আরো কেনাকাটা করুন
            </a>
        </div>
        
        <?php if (getSetting('whatsapp_number')): ?>
        <div style="margin-top:24px; padding:16px; background:#e8f8f0; border-radius:8px;">
            <p>হোয়াটসঅ্যাপে অর্ডার কনফার্ম করতে চান?</p>
            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', getSetting('whatsapp_number')) ?>?text=আমার অর্ডার: <?= $orderNumber ?>" target="_blank" style="display:inline-flex; align-items:center; gap:8px; margin-top:8px; padding:10px 20px; background:#25D366; color:#fff; border-radius:8px; font-weight:600;">
                <i class="fab fa-whatsapp"></i> হোয়াটসঅ্যাপে মেসেজ করুন
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php unset($_SESSION['last_order']); ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
