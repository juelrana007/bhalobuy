<?php
$pageTitle = 'বাটন টেক্সট সেটিংস';
require_once __DIR__ . '/includes/auth.php';
if (isset($_GET['action']) && $_GET['action'] === 'logout') { unset($_SESSION['admin_id']); redirect(ADMIN_URL . '/index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if ($key === 'save') continue;
        updateSetting($key, $value);
    }
    logActivity('update_buttons', 'বাটন টেক্সট আপডেট');
    setFlash('success', 'বাটন টেক্সট সংরক্ষিত!');
    redirect(ADMIN_URL . '/buttons.php');
}

include __DIR__ . '/includes/header.php';
?>

<div class="alert alert-info">
    <i class="fas fa-info-circle"></i>
    এখানে পরিবর্তন করলে আপনার সাইটের সকল বাটনের টেক্সট অটোমেটিক আপডেট হবে।
</div>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-hand-pointer"></i> বাটন টেক্সট</h3></div>
    <div class="card-body">
        <form method="POST">
            <div class="form-group">
                <label>🛒 অ্যাড টু কার্ট বাটন</label>
                <input type="text" name="btn_add_to_cart" value="<?= getSetting('btn_add_to_cart') ?>" class="form-control" placeholder="কার্টে যোগ করুন">
                <div class="form-hint">প্রোডাক্ট পেজ ও প্রোডাক্ট কার্ডে দেখানো হয়</div>
            </div>
            <div class="form-group">
                <label>⚡ বাই নাউ বাটন</label>
                <input type="text" name="btn_buy_now" value="<?= getSetting('btn_buy_now') ?>" class="form-control" placeholder="এখনই কিনুন">
            </div>
            <div class="form-group">
                <label>✅ চেকআউট / অর্ডার কনফার্ম বাটন</label>
                <input type="text" name="btn_checkout" value="<?= getSetting('btn_checkout') ?>" class="form-control" placeholder="অর্ডার কনফার্ম করুন">
            </div>
            <div class="form-group">
                <label>👁️ বিস্তারিত দেখুন বাটন</label>
                <input type="text" name="btn_view_details" value="<?= getSetting('btn_view_details') ?>" class="form-control" placeholder="বিস্তারিত দেখুন">
            </div>
            <div class="form-group">
                <label>🛍️ কেনাকাটা চালিয়ে যান বাটন</label>
                <input type="text" name="btn_continue_shopping" value="<?= getSetting('btn_continue_shopping') ?>" class="form-control" placeholder="কেনাকাটা চালিয়ে যান">
            </div>
            <div class="form-group">
                <label>🔍 সার্চ বাটন</label>
                <input type="text" name="btn_search" value="<?= getSetting('btn_search') ?>" class="form-control" placeholder="খুঁজুন">
            </div>
            <div class="form-group">
                <label>📧 সাবস্ক্রাইব বাটন</label>
                <input type="text" name="btn_subscribe" value="<?= getSetting('btn_subscribe') ?>" class="form-control" placeholder="সাবস্ক্রাইব করুন">
            </div>
            <div class="form-group">
                <label>📦 অর্ডার ট্র্যাক বাটন</label>
                <input type="text" name="btn_track_order" value="<?= getSetting('btn_track_order') ?>" class="form-control" placeholder="অর্ডার ট্র্যাক করুন">
            </div>
            <button type="submit" name="save" class="btn btn-primary"><i class="fas fa-save"></i> সংরক্ষণ</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
