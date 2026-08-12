<?php
$pageTitle = 'অ্যাপিয়ারেন্স সেটিংস';
require_once __DIR__ . '/includes/auth.php';
if (isset($_GET['action']) && $_GET['action'] === 'logout') { unset($_SESSION['admin_id']); redirect(ADMIN_URL . '/index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if ($key === 'save') continue;
        updateSetting($key, $value);
    }
    foreach (['show_banner'] as $cb) {
        if (!isset($_POST[$cb])) updateSetting($cb, '0');
    }
    logActivity('update_appearance', 'অ্যাপিয়ারেন্স আপডেট');
    setFlash('success', 'অ্যাপিয়ারেন্স সংরক্ষিত!');
    redirect(ADMIN_URL . '/appearance.php');
}

include __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-palette"></i> অ্যাপিয়ারেন্স সেটিংস</h3></div>
    <div class="card-body">
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>প্রাইমারি কালার</label>
                    <div class="color-input-group">
                        <input type="color" value="<?= getSetting('primary_color', '#e74c3c') ?>" onchange="this.nextElementSibling.value=this.value">
                        <input type="text" name="primary_color" value="<?= getSetting('primary_color', '#e74c3c') ?>" class="form-control" onchange="this.previousElementSibling.value=this.value">
                    </div>
                </div>
                <div class="form-group">
                    <label>সেকেন্ডারি কালার</label>
                    <div class="color-input-group">
                        <input type="color" value="<?= getSetting('secondary_color', '#3498db') ?>" onchange="this.nextElementSibling.value=this.value">
                        <input type="text" name="secondary_color" value="<?= getSetting('secondary_color', '#3498db') ?>" class="form-control" onchange="this.previousElementSibling.value=this.value">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>ব্যানার টেক্সট</label>
                <input type="text" name="banner_text" value="<?= getSetting('banner_text') ?>" class="form-control">
            </div>
            <div class="form-check">
                <input type="checkbox" name="show_banner" value="1" <?= getSetting('show_banner') ? 'checked' : '' ?>>
                <label>ব্যানার দেখান</label>
            </div>
            <div class="form-group" style="margin-top:16px;">
                <label>কাস্টম CSS</label>
                <textarea name="custom_css" class="form-control" rows="6" style="font-family:monospace;"><?= getSetting('custom_css') ?></textarea>
            </div>
            <div class="form-group">
                <label>কাস্টম JavaScript</label>
                <textarea name="custom_js" class="form-control" rows="6" style="font-family:monospace;"><?= getSetting('custom_js') ?></textarea>
            </div>
            <button type="submit" name="save" class="btn btn-primary"><i class="fas fa-save"></i> সংরক্ষণ</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
