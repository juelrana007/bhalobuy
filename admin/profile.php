<?php
$pageTitle = 'প্রোফাইল';
require_once __DIR__ . '/includes/auth.php';
if (isset($_GET['action']) && $_GET['action'] === 'logout') { unset($_SESSION['admin_id']); redirect(ADMIN_URL . '/index.php'); }

$admin = getCurrentAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $name = clean($_POST['name']);
        $phone = clean($_POST['phone']);
        $pdo->prepare("UPDATE admins SET name=?, phone=? WHERE id=?")->execute([$name, $phone, $_SESSION['admin_id']]);
        setFlash('success', 'প্রোফাইল আপডেট হয়েছে!');
    }
    if (isset($_POST['change_password'])) {
        $current = $_POST['current_password'];
        $new = $_POST['new_password'];
        $confirm = $_POST['confirm_password'];
        
        if (!password_verify($current, $admin['password'])) {
            setFlash('danger', 'বর্তমান পাসওয়ার্ড ভুল!');
        } elseif ($new !== $confirm) {
            setFlash('danger', 'নতুন পাসওয়ার্ড মিলছে না!');
        } elseif (strlen($new) < 6) {
            setFlash('danger', 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষর হতে হবে!');
        } else {
            $pdo->prepare("UPDATE admins SET password=? WHERE id=?")->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
            setFlash('success', 'পাসওয়ার্ড পরিবর্তন হয়েছে!');
        }
    }
    redirect(ADMIN_URL . '/profile.php');
}

include __DIR__ . '/includes/header.php';
?>

<div class="row-2">
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-user"></i> প্রোফাইল তথ্য</h3></div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="update_profile" value="1">
                <div class="form-group"><label>নাম</label><input type="text" name="name" value="<?= clean($admin['name']) ?>" class="form-control"></div>
                <div class="form-group"><label>ইমেইল</label><input type="email" value="<?= clean($admin['email']) ?>" class="form-control" disabled></div>
                <div class="form-group"><label>ফোন</label><input type="text" name="phone" value="<?= clean($admin['phone']) ?>" class="form-control"></div>
                <div class="form-group"><label>রোল</label><input type="text" value="<?= $admin['role'] ?>" class="form-control" disabled></div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> আপডেট</button>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-lock"></i> পাসওয়ার্ড পরিবর্তন</h3></div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="change_password" value="1">
                <div class="form-group"><label>বর্তমান পাসওয়ার্ড</label><input type="password" name="current_password" class="form-control" required></div>
                <div class="form-group"><label>নতুন পাসওয়ার্ড</label><input type="password" name="new_password" class="form-control" required></div>
                <div class="form-group"><label>কনফার্ম পাসওয়ার্ড</label><input type="password" name="confirm_password" class="form-control" required></div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> পাসওয়ার্ড পরিবর্তন</button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
