<?php
$pageTitle = 'পেজ ম্যানেজমেন্ট';
require_once __DIR__ . '/includes/auth.php';
if (isset($_GET['action']) && $_GET['action'] === 'logout') { unset($_SESSION['admin_id']); redirect(ADMIN_URL . '/index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_page'])) {
    $title = clean($_POST['title']);
    $slug = !empty($_POST['slug']) ? clean($_POST['slug']) : createSlug($title);
    $content = $_POST['content'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $pdo->prepare("INSERT INTO pages (title, slug, content, is_active) VALUES (?,?,?,?)")->execute([$title, $slug, $content, $is_active]);
    setFlash('success', 'পেজ তৈরি হয়েছে!');
    redirect(ADMIN_URL . '/pages.php');
}

if (isset($_GET['delete'])) { $pdo->prepare("DELETE FROM pages WHERE id = ?")->execute([(int)$_GET['delete']]); setFlash('success', 'পেজ মুছে ফেলা হয়েছে!'); redirect(ADMIN_URL . '/pages.php'); }

$pages = $pdo->query("SELECT * FROM pages ORDER BY created_at DESC")->fetchAll();
include __DIR__ . '/includes/header.php';
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <span style="color:var(--text-muted);">মোট: <?= count($pages) ?> পেজ</span>
    <button class="btn btn-primary" onclick="document.getElementById('pageForm').style.display='block'"><i class="fas fa-plus"></i> নতুন পেজ</button>
</div>

<div class="card" id="pageForm" style="display:none; margin-bottom:20px;">
    <div class="card-header"><h3><i class="fas fa-file-alt"></i> নতুন পেজ</h3><button class="btn btn-sm btn-outline" onclick="this.closest('.card').style.display='none'"><i class="fas fa-times"></i></button></div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="add_page" value="1">
            <div class="form-row">
                <div class="form-group"><label>টাইটেল <span class="required">*</span></label><input type="text" name="title" class="form-control" required></div>
                <div class="form-group"><label>স্লাগ</label><input type="text" name="slug" class="form-control" placeholder="অটো"></div>
            </div>
            <div class="form-group"><label>কন্টেন্ট</label><textarea name="content" class="form-control" rows="10"></textarea></div>
            <div class="form-check"><input type="checkbox" name="is_active" checked><label>সক্রিয়</label></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> সংরক্ষণ</button>
        </form>
    </div>
</div>

<div class="card"><div class="card-body" style="padding:0;"><div class="table-responsive"><table class="table">
    <thead><tr><th>টাইটেল</th><th>স্লাগ</th><th>স্ট্যাটাস</th><th>তারিখ</th><th>অ্যাকশন</th></tr></thead>
    <tbody>
        <?php foreach ($pages as $p): ?>
        <tr>
            <td><strong><?= clean($p['title']) ?></strong></td>
            <td>/<?= $p['slug'] ?></td>
            <td><span class="status-badge <?= $p['is_active'] ? 'status-success' : 'status-danger' ?>"><?= $p['is_active'] ? 'সক্রিয়' : 'নিষ্ক্রিয়' ?></span></td>
            <td><?= date('d M Y', strtotime($p['created_at'])) ?></td>
            <td><a href="?delete=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete('মুছে ফেলতে চান?')"><i class="fas fa-trash"></i></a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table></div></div></div>

<?php include __DIR__ . '/includes/footer.php'; ?>
