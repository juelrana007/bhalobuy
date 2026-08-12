<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['email'])) {
    $email = clean($_POST['email']);
    
    $check = $pdo->prepare("SELECT COUNT(*) FROM subscribers WHERE email = ?");
    $check->execute([$email]);
    
    if ($check->fetchColumn() > 0) {
        setFlash('info', 'আপনি ইতিমধ্যে সাবস্ক্রাইব করেছেন!');
    } else {
        $pdo->prepare("INSERT INTO subscribers (email) VALUES (?)")->execute([$email]);
        setFlash('success', 'সফলভাবে সাবস্ক্রাইব হয়েছেন! ধন্যবাদ।');
    }
}

redirect(BASE_URL);
