<?php
$pageTitle = 'ডাটাবেজ ব্যাকআপ';
require_once __DIR__ . '/includes/auth.php';
if (isset($_GET['action']) && $_GET['action'] === 'logout') { unset($_SESSION['admin_id']); redirect(ADMIN_URL . '/index.php'); }

if (isset($_GET['export'])) {
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_NUM);
    $sql = "-- BhaloBuy Database Backup\n-- Date: " . date('Y-m-d H:i:s') . "\n\n";
    $sql .= "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\nSET AUTOCOMMIT = 0;\nSTART TRANSACTION;\n\n";
    
    foreach ($tables as $table) {
        $tableName = $table[0];
        $sql .= "-- Table: {$tableName}\n";
        $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
        
        $create = $pdo->query("SHOW CREATE TABLE `{$tableName}`")->fetch();
        $sql .= $create[1] . ";\n\n";
        
        $rows = $pdo->query("SELECT * FROM `{$tableName}`")->fetchAll();
        foreach ($rows as $row) {
            $values = array_map(function($v) use ($pdo) {
                return $v === null ? 'NULL' : $pdo->quote($v);
            }, $row);
            $sql .= "INSERT INTO `{$tableName}` VALUES (" . implode(', ', $values) . ");\n";
        }
        $sql .= "\n";
    }
    
    $sql .= "COMMIT;\n";
    
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="bhalobuy_backup_' . date('Y-m-d_H-i-s') . '.sql"');
    echo $sql;
    exit;
}

include __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-database"></i> ডাটাবেজ ব্যাকআপ</h3></div>
    <div class="card-body" style="text-align:center; padding:40px;">
        <i class="fas fa-cloud-download-alt" style="font-size:64px; color:var(--primary); margin-bottom:20px;"></i>
        <h3 style="margin-bottom:10px;">ডাটাবেজ ব্যাকআপ ডাউনলোড করুন</h3>
        <p style="color:var(--text-muted); margin-bottom:24px;">সম্পূর্ণ ডাটাবেজের SQL ফাইল ডাউনলোড হবে</p>
        <a href="?export=1" class="btn btn-primary btn-lg"><i class="fas fa-download"></i> ব্যাকআপ ডাউনলোড করুন</a>
    </div>
</div>

<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle"></i>
    <strong>সতর্কতা:</strong> নিয়মিত ব্যাকআপ নিন। ডাটা হারানোর ঝুঁকি থেকে বাঁচতে সপ্তাহে কমপক্ষে ১ বার ব্যাকআপ নিন।
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
