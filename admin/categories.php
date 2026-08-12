<?php
$pageTitle = 'ক্যাটাগরি ম্যানেজমেন্ট';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_id']);
    redirect(ADMIN_URL . '/index.php');
}

// Handle Add Category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = clean($_POST['name']);
    $slug = !empty($_POST['slug']) ? clean($_POST['slug']) : createSlug($name);
    $description = clean($_POST['description']);
    $parent_id = !empty($_POST['parent_id']) ? (int) $_POST['parent_id'] : null;
    $icon = clean($_POST['icon']);
    $sort_order = (int) ($_POST['sort_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $imageName = '';
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/bhalobuy/uploads/categories/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = 'cat_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
    }
    
    $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description, image, icon, parent_id, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $slug, $description, $imageName, $icon, $parent_id, $is_active, $sort_order]);
    
    logActivity('add_category', "ক্যাটাগরি যোগ: {$name}");
    setFlash('success', 'ক্যাটাগরি সফলভাবে যোগ হয়েছে!');
    redirect(ADMIN_URL . '/categories.php');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
    logActivity('delete_category', "ক্যাটাগরি মুছেছেন ID: {$id}");
    setFlash('success', 'ক্যাটাগরি মুছে ফেলা হয়েছে!');
    redirect(ADMIN_URL . '/categories.php');
}

// Handle Toggle
if (isset($_GET['toggle'])) {
    $id = (int) $_GET['toggle'];
    $pdo->prepare("UPDATE categories SET is_active = NOT is_active WHERE id = ?")->execute([$id]);
    setFlash('success', 'স্ট্যাটাস আপডেট হয়েছে!');
    redirect(ADMIN_URL . '/categories.php');
}

$categories = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM products WHERE category_id = c.id) as product_count FROM categories c ORDER BY c.parent_id IS NOT NULL, c.sort_order ASC, c.name ASC")->fetchAll();
$parentCategories = $pdo->query("SELECT * FROM categories WHERE parent_id IS NULL ORDER BY name")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <span style="color:var(--text-muted); font-size:14px;">মোট: <?= count($categories) ?> ক্যাটাগরি</span>
    <button class="btn btn-primary" onclick="document.getElementById('addCategoryForm').style.display='block'">
        <i class="fas fa-plus"></i> নতুন ক্যাটাগরি
    </button>
</div>

<!-- Add Category Form -->
<div class="card" id="addCategoryForm" style="display:none; margin-bottom:20px;">
    <div class="card-header">
        <h3><i class="fas fa-folder-plus"></i> নতুন ক্যাটাগরি যোগ করুন</h3>
        <button class="btn btn-sm btn-outline" onclick="this.closest('.card').style.display='none'"><i class="fas fa-times"></i></button>
    </div>
    <div class="card-body">
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="add_category" value="1">
            <div class="form-row">
                <div class="form-group">
                    <label>ক্যাটাগরি নাম <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>স্লাগ</label>
                    <input type="text" name="slug" class="form-control" placeholder="অটো জেনারেট">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>প্যারেন্ট ক্যাটাগরি</label>
                    <select name="parent_id" class="form-control">
                        <option value="">মূল ক্যাটাগরি (কোনো প্যারেন্ট নেই)</option>
                        <?php foreach ($parentCategories as $pc): ?>
                            <option value="<?= $pc['id'] ?>"><?= clean($pc['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>আইকন (Font Awesome)</label>
                    <input type="text" name="icon" class="form-control" placeholder="যেমন: fas fa-laptop">
                </div>
            </div>
            <div class="form-group">
                <label>বিবরণ</label>
                <textarea name="description" class="form-control" rows="2"></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>ছবি</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="form-group">
                    <label>সর্ট অর্ডার</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>
            </div>
            <div class="form-check">
                <input type="checkbox" name="is_active" id="cat_active" checked>
                <label for="cat_active">সক্রিয়</label>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> সংরক্ষণ</button>
        </form>
    </div>
</div>

<!-- Categories Table -->
<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="50">ID</th>
                        <th width="60">ছবি</th>
                        <th>নাম</th>
                        <th>প্যারেন্ট</th>
                        <th>প্রোডাক্ট</th>
                        <th>স্ট্যাটাস</th>
                        <th>সর্ট</th>
                        <th width="100">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?= $cat['id'] ?></td>
                        <td>
                            <?php if ($cat['image']): ?>
                                <img src="<?= UPLOAD_URL . 'categories/' . $cat['image'] ?>" style="width:40px;height:40px;border-radius:8px;object-fit:cover;">
                            <?php else: ?>
                                <i class="<?= $cat['icon'] ?: 'fas fa-folder' ?>" style="font-size:24px;color:var(--primary);"></i>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= $cat['parent_id'] ? '&nbsp;&nbsp;&nbsp;&nbsp;↳ ' : '' ?>
                            <strong><?= clean($cat['name']) ?></strong>
                        </td>
                        <td><?= $cat['parent_id'] ? clean(getCategoryById($cat['parent_id'])['name'] ?? '-') : '-' ?></td>
                        <td><span class="status-badge status-info"><?= $cat['product_count'] ?></span></td>
                        <td>
                            <a href="?toggle=<?= $cat['id'] ?>" class="status-badge <?= $cat['is_active'] ? 'status-success' : 'status-danger' ?>">
                                <?= $cat['is_active'] ? 'সক্রিয়' : 'নিষ্ক্রিয়' ?>
                            </a>
                        </td>
                        <td><?= $cat['sort_order'] ?></td>
                        <td>
                            <a href="?delete=<?= $cat['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete('ক্যাটাগরি মুছে ফেলতে চান?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
