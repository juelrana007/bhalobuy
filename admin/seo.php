<?php
$pageTitle = 'SEO সেটিংস';
require_once __DIR__ . '/includes/auth.php';
if (isset($_GET['action']) && $_GET['action'] === 'logout') { unset($_SESSION['admin_id']); redirect(ADMIN_URL . '/index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if ($key === 'save') continue;
        updateSetting($key, $value);
    }
    logActivity('update_seo', 'SEO সেটিংস আপডেট');
    setFlash('success', 'SEO সেটিংস সংরক্ষিত!');
    redirect(ADMIN_URL . '/seo.php');
}

include __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-search"></i> SEO সেটিংস</h3></div>
    <div class="card-body">
        <form method="POST">
            <div class="form-group">
                <label>মেটা টাইটেল</label>
                <input type="text" name="meta_title" value="<?= getSetting('meta_title') ?>" class="form-control">
                <div class="form-hint">সার্চ ইঞ্জিনে দেখানো টাইটেল (৬০ অক্ষরের মধ্যে)</div>
            </div>
            <div class="form-group">
                <label>মেটা ডিসক্রিপশন</label>
                <textarea name="meta_description" class="form-control" rows="3"><?= getSetting('meta_description') ?></textarea>
                <div class="form-hint">সার্চ রেজাল্টে দেখানো ডিসক্রিপশন (১৬০ অক্ষরের মধ্যে)</div>
            </div>
            <div class="form-group">
                <label>মেটা কিওয়ার্ডস</label>
                <input type="text" name="meta_keywords" value="<?= getSetting('meta_keywords') ?>" class="form-control" placeholder="কমা দিয়ে আলাদা করুন">
            </div>
            <div class="form-group">
                <label>গুগল অ্যানালিটিকস কোড</label>
                <textarea name="google_analytics" class="form-control" rows="4"><?= getSetting('google_analytics') ?></textarea>
                <div class="form-hint">গুগল অ্যানালিটিকসের সম্পূর্ণ কোড পেস্ট করুন</div>
            </div>
            <button type="submit" name="save" class="btn btn-primary"><i class="fas fa-save"></i> সংরক্ষণ</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
