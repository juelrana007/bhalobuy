<?php
$pageTitle = 'সাইট সেটিংস';
require_once __DIR__ . '/includes/auth.php';

// Handle Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_id']);
    redirect(ADMIN_URL . '/index.php');
}

// Handle Settings Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    $group = $_POST['setting_group'] ?? 'general';
    
    $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
    
    foreach ($_POST as $key => $value) {
        if (in_array($key, ['save_settings', 'setting_group'])) continue;
        $stmt->execute([$value, $key]);
    }
    
    // Handle file uploads
    if (!empty($_FILES['site_logo']['name'])) {
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/bhalobuy/uploads/settings/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $ext = pathinfo($_FILES['site_logo']['name'], PATHINFO_EXTENSION);
        $filename = 'logo_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['site_logo']['tmp_name'], $uploadDir . $filename)) {
            $stmt->execute(['uploads/settings/' . $filename, 'site_logo']);
        }
    }
    
    if (!empty($_FILES['site_favicon']['name'])) {
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/bhalobuy/uploads/settings/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $ext = pathinfo($_FILES['site_favicon']['name'], PATHINFO_EXTENSION);
        $filename = 'favicon_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['site_favicon']['tmp_name'], $uploadDir . $filename)) {
            $stmt->execute(['uploads/settings/' . $filename, 'site_favicon']);
        }
    }
    
    logActivity('update_settings', "সেটিংস আপডেট করেছেন: {$group}");
    setFlash('success', 'সেটিংস সফলভাবে সংরক্ষিত হয়েছে!');
    redirect(ADMIN_URL . '/settings.php?group=' . $group);
}

// Get current settings
$group = $_GET['group'] ?? 'general';
$settingsStmt = $pdo->prepare("SELECT * FROM settings WHERE setting_group = ? ORDER BY sort_order");
$settingsStmt->execute([$group]);
$settingsList = $settingsStmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<a href="<?= ADMIN_URL ?>/dashboard.php" class="back-link">
    <i class="fas fa-arrow-left"></i> ড্যাশবোর্ডে ফিরুন
</a>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-cog"></i> সাইট সেটিংস</h3>
    </div>
    <div class="card-body">
        <!-- Settings Group Tabs -->
        <div class="settings-tabs">
            <a href="?group=general" class="settings-tab <?= $group === 'general' ? 'active' : '' ?>">
                <i class="fas fa-globe"></i> সাধারণ
            </a>
            <a href="?group=delivery" class="settings-tab <?= $group === 'delivery' ? 'active' : '' ?>">
                <i class="fas fa-truck"></i> ডেলিভারি
            </a>
            <a href="?group=buttons" class="settings-tab <?= $group === 'buttons' ? 'active' : '' ?>">
                <i class="fas fa-hand-pointer"></i> বাটন
            </a>
            <a href="?group=payment" class="settings-tab <?= $group === 'payment' ? 'active' : '' ?>">
                <i class="fas fa-credit-card"></i> পেমেন্ট
            </a>
            <a href="?group=social" class="settings-tab <?= $group === 'social' ? 'active' : '' ?>">
                <i class="fas fa-share-alt"></i> সোশ্যাল
            </a>
            <a href="?group=seo" class="settings-tab <?= $group === 'seo' ? 'active' : '' ?>">
                <i class="fas fa-search"></i> SEO
            </a>
            <a href="?group=appearance" class="settings-tab <?= $group === 'appearance' ? 'active' : '' ?>">
                <i class="fas fa-palette"></i> ডিজাইন
            </a>
        </div>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="setting_group" value="<?= clean($group) ?>">
            <input type="hidden" name="save_settings" value="1">
            
            <?php foreach ($settingsList as $setting): ?>
            <div class="form-group">
                <label for="<?= $setting['setting_key'] ?>">
                    <?= clean($setting['setting_label']) ?>
                    <?php if (in_array($setting['setting_type'], ['text', 'number'])): ?>
                        <span class="required">*</span>
                    <?php endif; ?>
                </label>
                
                <?php if ($setting['setting_type'] === 'text'): ?>
                    <input type="text" 
                           name="<?= $setting['setting_key'] ?>" 
                           id="<?= $setting['setting_key'] ?>"
                           value="<?= clean($setting['setting_value']) ?>" 
                           class="form-control">
                
                <?php elseif ($setting['setting_type'] === 'number'): ?>
                    <input type="number" 
                           name="<?= $setting['setting_key'] ?>" 
                           id="<?= $setting['setting_key'] ?>"
                           value="<?= clean($setting['setting_value']) ?>" 
                           class="form-control"
                           step="any">
                
                <?php elseif ($setting['setting_type'] === 'textarea'): ?>
                    <textarea name="<?= $setting['setting_key'] ?>" 
                              id="<?= $setting['setting_key'] ?>"
                              class="form-control" 
                              rows="4"><?= clean($setting['setting_value']) ?></textarea>
                
                <?php elseif ($setting['setting_type'] === 'image'): ?>
                    <div class="image-current">
                        <?php if ($setting['setting_value'] && file_exists($_SERVER['DOCUMENT_ROOT'] . '/bhalobuy/' . $setting['setting_value'])): ?>
                            <img src="<?= BASE_URL . '/' . $setting['setting_value'] ?>" 
                                 class="img-preview" 
                                 id="preview_<?= $setting['setting_key'] ?>">
                        <?php else: ?>
                            <img src="" class="img-preview" 
                                 id="preview_<?= $setting['setting_key'] ?>" 
                                 style="display:none;">
                        <?php endif; ?>
                    </div>
                    <input type="file" 
                           name="<?= $setting['setting_key'] ?>" 
                           id="<?= $setting['setting_key'] ?>"
                           accept="image/*"
                           onchange="previewImage(this, 'preview_<?= $setting['setting_key'] ?>')"
                           class="form-control">
                    <input type="hidden" name="<?= $setting['setting_key'] ?>" value="<?= clean($setting['setting_value']) ?>">
                    <div class="form-hint">বর্তমান: <?= $setting['setting_value'] ?: 'কোনো ইমেজ নেই' ?></div>
                
                <?php elseif ($setting['setting_type'] === 'color'): ?>
                    <div class="color-input-group">
                        <input type="color" 
                               value="<?= clean($setting['setting_value']) ?>"
                               onchange="this.nextElementSibling.value = this.value">
                        <input type="text" 
                               name="<?= $setting['setting_key'] ?>" 
                               id="<?= $setting['setting_key'] ?>"
                               value="<?= clean($setting['setting_value']) ?>" 
                               class="form-control"
                               onchange="this.previousElementSibling.value = this.value">
                    </div>
                
                <?php elseif ($setting['setting_type'] === 'boolean'): ?>
                    <label class="toggle-switch">
                        <input type="checkbox" 
                               name="<?= $setting['setting_key'] ?>" 
                               value="1"
                               <?= $setting['setting_value'] ? 'checked' : '' ?>>
                        <span class="toggle-slider"></span>
                    </label>
                    <input type="hidden" name="<?= $setting['setting_key'] ?>_hidden" value="0">
                
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
            
            <div style="margin-top: 30px; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> সংরক্ষণ করুন
                </button>
                <a href="<?= BASE_URL ?>" target="_blank" class="btn btn-outline">
                    <i class="fas fa-eye"></i> সাইট দেখুন
                </a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
