<?php
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM pages WHERE slug = ? AND is_active = 1");
$stmt->execute([$slug]);
$page = $stmt->fetch();

if (!$page) {
    header("HTTP/1.0 404 Not Found");
    $pageTitle = 'পেজ পাওয়া যায়নি';
    include __DIR__ . '/includes/header.php';
    echo '<div class="container"><div class="empty-state"><i class="fas fa-file"></i><h3>পেজ পাওয়া যায়নি</h3><a href="' . BASE_URL . '" class="btn-primary">হোমে ফিরুন</a></div></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $page['title'];
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><?= clean($page['title']) ?></h1>
        <div class="breadcrumb"><a href="<?= BASE_URL ?>">হোম</a> / <?= clean($page['title']) ?></div>
    </div>
</div>

<div class="container">
    <div style="background:var(--card-bg); border-radius:var(--radius); padding:40px; box-shadow:var(--shadow); max-width:900px; margin:0 auto; line-height:1.8; font-size:15px;">
        <?= $page['content'] ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
