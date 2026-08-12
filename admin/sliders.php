<?php
$pageTitle = 'স্লাইডার ম্যানেজমেন্ট';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_id']);
    redirect(ADMIN_URL . '/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_slider'])) {
    $title = clean($_POST['title']);
    $subtitle = clean($_POST['subtitle']);
    $link = clean($_POST['link']);
    $button_text = clean($_POST['button_text']);
    $sort_order = (int) ($_POST['sort_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $imageName = '';
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/bhalobuy/uploads/sliders/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = 'slider_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
    }
    
    $stmt = $pdo->prepare("INSERT INTO sliders (title, subtitle, image, link, button_text, is_active, sort_order) VALUES (?,?,?,?,?,?,?)");
    $stmt->execute([$title, $subtitle, $imageName, $link, $button_text, $is_active, $sort_order]);
    setFlash('success', 'স্লাইডার যোগ হয়েছে!');
    redirect(ADMIN_URL . '/sliders.php');
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM sliders WHERE id = ?")->execute([(int)$_GET['delete']]);
    setFlash('success', 'স্লাইডার মুছে ফেলা হয়েছে!');
    redirect(ADMIN_URL . '/sliders.php');
}

if (isset($_GET['toggle'])) {
    $pdo->prepare("UPDATE sliders SET is_active = NOT is_active WHERE id = ?")->execute([(int)$_GET['toggle']]);
    setFlash('success', 'স্ট্যাটাস আপডেট হয়েছে!');
    redirect(ADMIN_URL . '/sliders.php');
}

$sliders = $pdo->query("SELECT * FROM sliders ORDER BY sort_order ASC")->fetchAll();
include __DIR__ . '/includes/header.php';
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <span style="color:var(--text-muted);">মোট: <?= count($sliders) ?> স্লাইডার</span>
    <button class="btn btn-primary" onclick="document.getElementById('sliderForm').style.display='block'">
        <i class="fas fa-plus"></i> নতুন স্লাইডার
    </button>
</div>

<div class="card" id="sliderForm" style="display:none; margin-bottom:20px;">
    <div class="card-header">
        <h3><i class="fas fa-image"></i> স্লাইডার যোগ করুন</h3>
        <button class="btn btn-sm btn-outline" onclick="this.closest('.card').style.display='none'"><i class="fas fa-times"></i></button>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="add_slider" value="1">
            <div class="form-row">
                <div class="form-group">
                    <label>শিরোনাম</label>
                    <input type="text" name="title" class="form-control">
                </div>
                <div class="form-group">
                    <label>সাবটাইটেল</label>
                    <input type="text" name="subtitle" class="form-control">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>ছবি <span class="required">*</span></label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                    <div class="form-hint">সাইজ: 1920x600 px (রেকমেন্ডেড)</div>
                </div>
                <div class="form-group">
                    <label>লিংক</label>
                    <input type="text" name="link" class="form-control" placeholder="https://...">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>বাটন টেক্সট</label>
                    <input type="text" name="button_text" class="form-control" placeholder="এখনই দেখুন">
                </div>
                <div class="form-group">
                    <label>সর্ট অর্ডার</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>
            </div>
            <div class="form-check">
                <input type="checkbox" name="is_active" id="slider_active" checked>
                <label for="slider_active">সক্রিয়</label>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> সংরক্ষণ</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="80">ছবি</th>
                        <th>শিরোনাম</th>
                        <th>সাবটাইটেল</th>
                        <th>লিংক</th>
                        <th>সর্ট</th>
                        <th>স্ট্যাটাস</th>
                        <th width="80">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sliders as $slider): ?>
                    <tr>
                        <td>
                            <?php if ($slider['image']): ?>
                                <img src="<?= UPLOAD_URL . 'sliders/' . $slider['image'] ?>" style="width:80px;height:40px;border-radius:6px;object-fit:cover;">
                            <?php endif; ?>
                        </td>
                        <td><?= clean($slider['title']) ?></td>
                        <td><?= clean($slider['subtitle']) ?></td>
                        <td><?= $slider['link'] ? '<a href="'.$slider['link'].'" target="_blank">লিংক</a>' : '-' ?></td>
                        <td><?= $slider['sort_order'] ?></td>
                        <td>
                            <a href="?toggle=<?= $slider['id'] ?>" class="status-badge <?= $slider['is_active'] ? 'status-success' : 'status-danger' ?>">
                                <?= $slider['is_active'] ? 'সক্রিয়' : 'নিষ্ক্রিয়' ?>
                            </a>
                        </td>
                        <td>
                            <a href="?delete=<?= $slider['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete('স্লাইডার মুছে ফেলতে চান?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
