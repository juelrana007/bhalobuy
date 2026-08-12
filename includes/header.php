<?php
// Site Header - Fully Dynamic
if (!isset($pdo)) require_once __DIR__ . '/config.php';
if (!function_exists('getSetting')) require_once __DIR__ . '/functions.php';

$siteName = getSetting('site_name', 'BhaloBuy');
$siteTagline = getSetting('site_tagline');
$siteLogo = getSetting('site_logo');
$favicon = getSetting('site_favicon');
$primaryColor = getSetting('primary_color', '#e74c3c');
$secondaryColor = getSetting('secondary_color', '#3498db');
$customCSS = getSetting('custom_css');
$customJS = getSetting('custom_js');
$metaTitle = $pageTitle ?? getSetting('meta_title', $siteName);
$metaDesc = $metaDescription ?? getSetting('meta_description');
$cartCount = getCartCount();
$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="bn" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= clean($metaTitle) ?> | <?= clean($siteName) ?></title>
    <meta name="description" content="<?= clean($metaDesc) ?>">
    <meta name="keywords" content="<?= clean(getSetting('meta_keywords')) ?>">
    
    <?php if ($favicon): ?>
        <link rel="icon" href="<?= BASE_URL . '/' . $favicon ?>" type="image/x-icon">
    <?php endif; ?>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Site CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    
    <!-- Dynamic CSS Variables -->
    <style>
        :root {
            --primary: <?= $primaryColor ?>;
            --secondary: <?= $secondaryColor ?>;
        }
        <?= $customCSS ?>
    </style>
    
    <?= getSetting('google_analytics') ?>
</head>
<body>
    <!-- Announcement Bar -->
    <?php if (getSetting('show_banner') && getSetting('banner_text')): ?>
    <div class="announcement-bar" style="background:<?= $primaryColor ?>;">
        <div class="container">
            <marquee behavior="scroll" direction="left" scrollamount="3">
                🎉 <?= clean(getSetting('banner_text')) ?> 🎉
            </marquee>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Header -->
    <header class="site-header">
        <div class="container">
            <div class="header-top">
                <div class="header-info">
                    <span><i class="fas fa-phone"></i> <?= clean(getSetting('site_phone')) ?></span>
                    <span><i class="fas fa-envelope"></i> <?= clean(getSetting('site_email')) ?></span>
                </div>
                <div class="header-top-right">
                    <?php if (getSetting('facebook_url') && getSetting('facebook_url') !== '#'): ?>
                        <a href="<?= getSetting('facebook_url') ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <?php endif; ?>
                    <?php if (getSetting('instagram_url') && getSetting('instagram_url') !== '#'): ?>
                        <a href="<?= getSetting('instagram_url') ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <?php endif; ?>
                    <?php if (getSetting('youtube_url') && getSetting('youtube_url') !== '#'): ?>
                        <a href="<?= getSetting('youtube_url') ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                    <?php endif; ?>
                    <?php if (getSetting('tiktok_url') && getSetting('tiktok_url') !== '#'): ?>
                        <a href="<?= getSetting('tiktok_url') ?>" target="_blank"><i class="fab fa-tiktok"></i></a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="header-main">
                <a href="<?= BASE_URL ?>" class="logo">
                    <?php if ($siteLogo && file_exists($_SERVER['DOCUMENT_ROOT'] . '/bhalobuy/' . $siteLogo)): ?>
                        <img src="<?= BASE_URL . '/' . $siteLogo ?>" alt="<?= clean($siteName) ?>">
                    <?php else: ?>
                        <span class="logo-text"><?= clean($siteName) ?></span>
                    <?php endif; ?>
                </a>
                
                <form class="search-form" action="<?= BASE_URL ?>/search.php" method="GET">
                    <input type="text" name="q" placeholder="প্রোডাক্ট খুঁজুন..." value="<?= clean($_GET['q'] ?? '') ?>">
                    <button type="submit"><?= getSetting('btn_search', 'খুঁজুন') ?></button>
                </form>
                
                <div class="header-actions">
                    <a href="<?= BASE_URL ?>/cart.php" class="cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                        <?php if ($cartCount > 0): ?>
                            <span class="cart-count"><?= $cartCount ?></span>
                        <?php endif; ?>
                    </a>
                    <?php if (getSetting('whatsapp_number')): ?>
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', getSetting('whatsapp_number')) ?>" class="whatsapp-icon" target="_blank">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    <?php endif; ?>
                    <button class="mobile-menu-btn" onclick="document.querySelector('.nav-menu').classList.toggle('active')">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
            
            <nav class="nav-menu">
                <a href="<?= BASE_URL ?>" class="nav-link">হোম</a>
                <?php foreach ($categories as $cat): ?>
                    <div class="nav-dropdown">
                        <a href="<?= BASE_URL ?>/products.php?category=<?= $cat['id'] ?>" class="nav-link">
                            <?= $cat['icon'] ? '<i class="' . $cat['icon'] . '"></i> ' : '' ?>
                            <?= clean($cat['name']) ?>
                        </a>
                        <?php $subCats = getSubCategories($cat['id']); ?>
                        <?php if (!empty($subCats)): ?>
                            <div class="dropdown-content">
                                <?php foreach ($subCats as $sub): ?>
                                    <a href="<?= BASE_URL ?>/products.php?category=<?= $sub['id'] ?>"><?= clean($sub['name']) ?></a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <a href="<?= BASE_URL ?>/products.php" class="nav-link">সব প্রোডাক্ট</a>
                <?php 
                $pages = $pdo->query("SELECT * FROM pages WHERE is_active = 1 LIMIT 3")->fetchAll();
                foreach ($pages as $page): ?>
                    <a href="<?= BASE_URL ?>/page.php?slug=<?= $page['slug'] ?>" class="nav-link"><?= clean($page['title']) ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>
    
    <!-- Flash Message -->
    <?php $flash = getFlash(); if ($flash): ?>
    <div class="site-alert site-alert-<?= $flash['type'] ?>">
        <div class="container">
            <?= $flash['message'] ?>
            <button onclick="this.parentElement.parentElement.remove()">&times;</button>
        </div>
    </div>
    <?php endif; ?>
    
    <main class="site-main">
