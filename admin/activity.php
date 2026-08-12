<?php
$pageTitle = 'অ্যাক্টিভিটি লগ';
require_once __DIR__ . '/includes/auth.php';
if (isset($_GET['action']) && $_GET['action'] === 'logout') { unset($_SESSION['admin_id']); redirect(ADMIN_URL . '/index.php'); }

$logs = $pdo->query("SELECT l.*, a.name as admin_name FROM activity_log l LEFT JOIN admins a ON l.admin_id = a.id ORDER BY l.created_at DESC LIMIT 100")->fetchAll();
include __DIR__ . '/includes/header.php';
?>

<div class="card"><div class="card-body" style="padding:0;"><div class="table-responsive"><table class="table">
    <thead><tr><th>তারিখ</th><th>অ্যাডমিন</th><th>অ্যাকশন</th><th>বিবরণ</th><th>IP</th></tr></thead>
    <tbody>
        <?php foreach ($logs as $log): ?>
        <tr>
            <td><?= date('d M Y, h:i A', strtotime($log['created_at'])) ?></td>
            <td><?= clean($log['admin_name'] ?? 'System') ?></td>
            <td><span class="status-badge status-info"><?= $log['action'] ?></span></td>
            <td><?= clean($log['description']) ?></td>
            <td><?= $log['ip_address'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table></div></div></div>

<?php include __DIR__ . '/includes/footer.php'; ?>
