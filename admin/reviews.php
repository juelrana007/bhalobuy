<?php
$pageTitle = 'রিভিউ ম্যানেজমেন্ট';
require_once __DIR__ . '/includes/auth.php';
if (isset($_GET['action']) && $_GET['action'] === 'logout') { unset($_SESSION['admin_id']); redirect(ADMIN_URL . '/index.php'); }

if (isset($_GET['approve'])) { $pdo->prepare("UPDATE reviews SET is_approved = 1 WHERE id = ?")->execute([(int)$_GET['approve']]); setFlash('success', 'রিভিউ অনুমোদিত!'); redirect(ADMIN_URL . '/reviews.php'); }
if (isset($_GET['delete'])) { $pdo->prepare("DELETE FROM reviews WHERE id = ?")->execute([(int)$_GET['delete']]); setFlash('success', 'রিভিউ মুছে ফেলা হয়েছে!'); redirect(ADMIN_URL . '/reviews.php'); }

$reviews = $pdo->query("SELECT r.*, p.name as product_name FROM reviews r LEFT JOIN products p ON r.product_id = p.id ORDER BY r.created_at DESC")->fetchAll();
include __DIR__ . '/includes/header.php';
?>

<div class="card"><div class="card-body" style="padding:0;"><div class="table-responsive"><table class="table">
    <thead><tr><th>প্রোডাক্ট</th><th>নাম</th><th>রেটিং</th><th>মন্তব্য</th><th>স্ট্যাটাস</th><th>তারিখ</th><th>অ্যাকশন</th></tr></thead>
    <tbody>
        <?php foreach ($reviews as $r): ?>
        <tr>
            <td><strong><?= clean($r['product_name'] ?? '-') ?></strong></td>
            <td><?= clean($r['customer_name']) ?></td>
            <td><?php for($i=0;$i<5;$i++): ?><i class="fa<?= $i < $r['rating'] ? 's' : 'r' ?> fa-star" style="color:#f39c12;"></i><?php endfor; ?></td>
            <td><?= clean($r['comment']) ?></td>
            <td><span class="status-badge <?= $r['is_approved'] ? 'status-success' : 'status-warning' ?>"><?= $r['is_approved'] ? 'অনুমোদিত' : 'পেন্ডিং' ?></span></td>
            <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
            <td>
                <?php if (!$r['is_approved']): ?><a href="?approve=<?= $r['id'] ?>" class="btn btn-sm btn-success" title="অনুমোদন"><i class="fas fa-check"></i></a><?php endif; ?>
                <a href="?delete=<?= $r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete('মুছে ফেলতে চান?')"><i class="fas fa-trash"></i></a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table></div></div></div>

<?php include __DIR__ . '/includes/footer.php'; ?>
