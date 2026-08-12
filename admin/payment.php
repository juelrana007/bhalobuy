<?php
$pageTitle = 'পেমেন্ট সেটিংস';
require_once __DIR__ . '/includes/auth.php';
if (isset($_GET['action']) && $_GET['action'] === 'logout') { unset($_SESSION['admin_id']); redirect(ADMIN_URL . '/index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if ($key === 'save') continue;
        updateSetting($key, $value);
    }
    // Handle unchecked checkboxes
    foreach (['enable_cod','enable_bkash','enable_nagad','enable_rocket'] as $cb) {
        if (!isset($_POST[$cb])) updateSetting($cb, '0');
    }
    logActivity('update_payment', 'পেমেন্ট সেটিংস আপডেট');
    setFlash('success', 'পেমেন্ট সেটিংস সংরক্ষিত!');
    redirect(ADMIN_URL . '/payment.php');
}

include __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-credit-card"></i> পেমেন্ট সেটিংস</h3></div>
    <div class="card-body">
        <form method="POST">
            <h4 style="margin-bottom:16px;">পেমেন্ট মেথড চালু/বন্ধ</h4>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:24px;">
                <div class="form-check"><input type="checkbox" name="enable_cod" value="1" <?= getSetting('enable_cod') ? 'checked' : '' ?>><label><i class="fas fa-money-bill-wave"></i> ক্যাশ অন ডেলিভারি</label></div>
                <div class="form-check"><input type="checkbox" name="enable_bkash" value="1" <?= getSetting('enable_bkash') ? 'checked' : '' ?>><label><i class="fas fa-mobile-alt"></i> বিকাশ</label></div>
                <div class="form-check"><input type="checkbox" name="enable_nagad" value="1" <?= getSetting('enable_nagad') ? 'checked' : '' ?>><label><i class="fas fa-wallet"></i> নগদ</label></div>
                <div class="form-check"><input type="checkbox" name="enable_rocket" value="1" <?= getSetting('enable_rocket') ? 'checked' : '' ?>><label><i class="fas fa-rocket"></i> রকেট</label></div>
            </div>

            <h4 style="margin-bottom:16px;">পেমেন্ট নম্বর</h4>
            <div class="form-group"><label>বিকাশ নম্বর</label><input type="text" name="bkash_number" value="<?= getSetting('bkash_number') ?>" class="form-control" placeholder="01XXXXXXXXX"></div>
            <div class="form-group"><label>নগদ নম্বর</label><input type="text" name="nagad_number" value="<?= getSetting('nagad_number') ?>" class="form-control" placeholder="01XXXXXXXXX"></div>
            <div class="form-group"><label>রকেট নম্বর</label><input type="text" name="rocket_number" value="<?= getSetting('rocket_number') ?>" class="form-control" placeholder="01XXXXXXXXX"></div>
            
            <button type="submit" name="save" class="btn btn-primary"><i class="fas fa-save"></i> সংরক্ষণ</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
