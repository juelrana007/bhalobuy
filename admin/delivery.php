<?php
$pageTitle = 'ডেলিভারি সেটিংস';
require_once __DIR__ . '/includes/auth.php';
if (isset($_GET['action']) && $_GET['action'] === 'logout') { unset($_SESSION['admin_id']); redirect(ADMIN_URL . '/index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if ($key === 'save') continue;
        updateSetting($key, $value);
    }
    logActivity('update_delivery', 'ডেলিভারি সেটিংস আপডেট');
    setFlash('success', 'ডেলিভারি সেটিংস সংরক্ষিত!');
    redirect(ADMIN_URL . '/delivery.php');
}

include __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-truck"></i> ডেলিভারি সেটিংস</h3></div>
    <div class="card-body">
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>ঢাকার ভিতরে ডেলিভারি চার্জ (৳)</label>
                    <input type="number" name="delivery_charge_inside_dhaka" value="<?= getSetting('delivery_charge_inside_dhaka', 60) ?>" class="form-control">
                </div>
                <div class="form-group">
                    <label>ঢাকার বাইরে ডেলিভারি চার্জ (৳)</label>
                    <input type="number" name="delivery_charge_outside_dhaka" value="<?= getSetting('delivery_charge_outside_dhaka', 120) ?>" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label>ফ্রি ডেলিভারির ন্যূনতম অর্ডার (৳)</label>
                <input type="number" name="free_delivery_min_amount" value="<?= getSetting('free_delivery_min_amount', 1000) ?>" class="form-control">
                <div class="form-hint">এই পরিমাণ বা তার বেশি অর্ডারে ফ্রি ডেলিভারি। 0 = ফ্রি ডেলিভারি বন্ধ</div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>ঢাকার ভিতরে ডেলিভারি সময়</label>
                    <input type="text" name="delivery_time_inside" value="<?= getSetting('delivery_time_inside') ?>" class="form-control" placeholder="১-২ দিন">
                </div>
                <div class="form-group">
                    <label>ঢাকার বাইরে ডেলিভারি সময়</label>
                    <input type="text" name="delivery_time_outside" value="<?= getSetting('delivery_time_outside') ?>" class="form-control" placeholder="৩-৫ দিন">
                </div>
            </div>
            <button type="submit" name="save" class="btn btn-primary"><i class="fas fa-save"></i> সংরক্ষণ</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
