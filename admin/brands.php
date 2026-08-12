<?php
$pageTitle = 'ব্র্যান্ড ম্যানেজমেন্ট';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') { unset($_SESSION['admin_id']); redirect(ADMIN_URL . '/index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_brand'])) {
    $name = clean($_POST['name']);
    $slug = !empty($_POST['slug']) ? clean($_POST['slug']) : createSlug($name);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $logo = '';
    if (!empty($_FILES['logo']['name'])) {
        $dir = $_SERVER['DOCUMENT_ROOT'] . '/bhalobuy/uploads/brands/';
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $logo = 'brand_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['logo']['tmp_name'], $dir . $logo);
    }
    $pdo->prepare("INSERT INTO brands (name, slug, logo, is_active) VALUES (?,?,?,?)")->execute([$name, $slug, $logo, $is_active]);
    setFlash('success', 'ব্র্যান্ড যোগ হয়েছে!');
    redirect(ADMIN_URL . '/brands.php');
}

if (isset($_GET['delete'])) { $pdo->prepare("DELETE FROM brands WHERE id = ?")->execute([(int)$_GET['delete']]); setFlash('success', 'ব্র্যান্ড মুছে ফেলা হয়েছে!'); redirect(ADMIN_URL . '/brands.php'); }
if (isset($_GET['toggle'])) { $pdo->prepare("UPDATE brands SET is_active = NOT is_active WHERE id = ?")->execute([(int)$_GET['toggle']]); setFlash('success', 'আপডেট হয়েছে!'); redirect(ADMIN_URL . '/brands.php'); }

$brands = $pdo->query("SELECT b.*, (SELECT COUNT(*) FROM products WHERE brand_id = b.id) as product_count FROM brands b ORDER BY b.name")->fetchAll();
include __DIR__ . '/includes/header.php';
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <span style="color:var(--text-muted);">মোট: <?= count($brands) ?> ব্র্যান্ড</span>
    <button class="btn btn-primary" onclick="document.getElementById('brandForm').style.display='block'"><i class="fas fa-plus"></i> নতুন ব্র্যান্ড</button>
</div>

<div class="card" id="brandForm" style="display:none; margin-bottom:20px;">
    <div class="card-header"><h3><i class="fas fa-tag"></i> ব্র্যান্ড যোগ</h3><button class="btn btn-sm btn-outline" onclick="this.closest('.card').style.display='none'"><i class="fas fa-times"></i></button></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="add_brand" value="1">
            <div class="form-row">
                <div class="form-group"><label>নাম <span class="required">*</span></label><input type="text" name="name" class="form-control" required></div>
                <div class="form-group"><label>স্লাগ</label><input type="text" name="slug" class="form-control" placeholder="অটো জেনারেট"></div>
            </div>
            <div class="form-group"><label>লোগো</label><input type="file" name="logo" class="form-control" accept="image/*"></div>
            <div class="form-check"><input type="checkbox" name="is_active" checked><label>সক্রিয়</label></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> সংরক্ষণ</button>
        </form>
    </div>
</div>

<div class="card"><div class="card-body" style="padding:0;"><div class="table-responsive"><table class="table">
    <thead><tr><th>ID</th><th>লোগো</th><th>নাম</th><th>প্রোডাক্ট</th><th>স্ট্যাটাস</th><th>অ্যাকশন</th></tr></thead>
    <tbody>
        <?php foreach ($brands as $b): ?>
        <tr>
            <td><?= $b['id'] ?></td>
            <td><?php if($b['logo']): ?><img src="<?= UPLOAD_URL.'brands/'.$b['logo'] ?>" style="width:40px;height:40px;border-radius:8px;object-fit:cover;"><?php else: ?><i class="fas fa-tag" style="font-size:24px;color:var(--primary);"></i><?php endif; ?></td>
            <td><strong><?= clean($b['name']) ?></strong></td>
            <td><span class="status-badge status-info"><?= $b['product_count'] ?></span></td>
            <td><a href="?toggle=<?= $b['id'] ?>" class="status-badge <?= $b['is_active'] ? 'status-success' : 'status-danger' ?>"><?= $b['is_active'] ? 'সক্রিয়' : 'নিষ্ক্রিয়' ?></a></td>
            <td><a href="?delete=<?= $b['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete('মুছে ফেলতে চান?')"><i class="fas fa-trash"></i></a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table></div></div></div>

<?php include __DIR__ . '/includes/footer.php'; ?>
