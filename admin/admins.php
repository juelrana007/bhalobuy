<?php
$pageTitle = 'অ্যাডমিন ম্যানেজমেন্ট';
require_once __DIR__ . '/includes/auth.php';
if (isset($_GET['action']) && $_GET['action'] === 'logout') { unset($_SESSION['admin_id']); redirect(ADMIN_URL . '/index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $name = clean($_POST['name']);
    $email = clean($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $phone = clean($_POST['phone']);
    
    $check = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE email = ?");
    $check->execute([$email]);
    if ($check->fetchColumn() > 0) {
        setFlash('danger', 'এই ইমেইল ইতিমধ্যে ব্যবহৃত!');
    } else {
        $pdo->prepare("INSERT INTO admins (name, email, password, role, phone) VALUES (?,?,?,?,?)")->execute([$name, $email, $password, $role, $phone]);
        setFlash('success', 'অ্যাডমিন যোগ হয়েছে!');
    }
    redirect(ADMIN_URL . '/admins.php');
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id !== $_SESSION['admin_id']) {
        $pdo->prepare("DELETE FROM admins WHERE id = ?")->execute([$id]);
        setFlash('success', 'অ্যাডমিন মুছে ফেলা হয়েছে!');
    } else {
        setFlash('danger', 'নিজেকে মুছতে পারবেন না!');
    }
    redirect(ADMIN_URL . '/admins.php');
}

$admins = $pdo->query("SELECT * FROM admins ORDER BY created_at DESC")->fetchAll();
include __DIR__ . '/includes/header.php';
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <span style="color:var(--text-muted);">মোট: <?= count($admins) ?> অ্যাডমিন</span>
    <button class="btn btn-primary" onclick="document.getElementById('adminForm').style.display='block'"><i class="fas fa-plus"></i> নতুন অ্যাডমিন</button>
</div>

<div class="card" id="adminForm" style="display:none; margin-bottom:20px;">
    <div class="card-header"><h3><i class="fas fa-user-shield"></i> অ্যাডমিন যোগ</h3><button class="btn btn-sm btn-outline" onclick="this.closest('.card').style.display='none'"><i class="fas fa-times"></i></button></div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="add_admin" value="1">
            <div class="form-row">
                <div class="form-group"><label>নাম <span class="required">*</span></label><input type="text" name="name" class="form-control" required></div>
                <div class="form-group"><label>ইমেইল <span class="required">*</span></label><input type="email" name="email" class="form-control" required></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>পাসওয়ার্ড <span class="required">*</span></label><input type="password" name="password" class="form-control" required></div>
                <div class="form-group"><label>রোল</label><select name="role" class="form-control"><option value="admin">অ্যাডমিন</option><option value="moderator">মডারেটর</option><option value="superadmin">সুপার অ্যাডমিন</option></select></div>
            </div>
            <div class="form-group"><label>ফোন</label><input type="text" name="phone" class="form-control"></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> সংরক্ষণ</button>
        </form>
    </div>
</div>

<div class="card"><div class="card-body" style="padding:0;"><div class="table-responsive"><table class="table">
    <thead><tr><th>নাম</th><th>ইমেইল</th><th>রোল</th><th>শেষ লগইন</th><th>অ্যাকশন</th></tr></thead>
    <tbody>
        <?php foreach ($admins as $a): ?>
        <tr>
            <td><strong><?= clean($a['name']) ?></strong><?= $a['id'] == $_SESSION['admin_id'] ? ' <span class="status-badge status-info">আপনি</span>' : '' ?></td>
            <td><?= clean($a['email']) ?></td>
            <td><span class="status-badge status-<?= $a['role'] === 'superadmin' ? 'danger' : 'info' ?>"><?= $a['role'] ?></span></td>
            <td><?= $a['last_login'] ? date('d M Y, h:i A', strtotime($a['last_login'])) : 'কখনো না' ?></td>
            <td>
                <?php if ($a['id'] != $_SESSION['admin_id']): ?>
                    <a href="?delete=<?= $a['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete('অ্যাডমিন মুছে ফেলতে চান?')"><i class="fas fa-trash"></i></a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table></div></div></div>

<?php include __DIR__ . '/includes/footer.php'; ?>
