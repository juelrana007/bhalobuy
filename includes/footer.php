    </main>
    
    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3><?= clean(getSetting('site_name')) ?></h3>
                    <p><?= clean(getSetting('site_tagline')) ?></p>
                    <p><i class="fas fa-map-marker-alt"></i> <?= clean(getSetting('site_address')) ?></p>
                    <p><i class="fas fa-phone"></i> <?= clean(getSetting('site_phone')) ?></p>
                    <p><i class="fas fa-envelope"></i> <?= clean(getSetting('site_email')) ?></p>
                </div>
                <div class="footer-col">
                    <h3>দ্রুত লিংক</h3>
                    <a href="<?= BASE_URL ?>">হোম</a>
                    <a href="<?= BASE_URL ?>/products.php">সব প্রোডাক্ট</a>
                    <?php foreach (getCategories() as $cat): ?>
                        <a href="<?= BASE_URL ?>/products.php?category=<?= $cat['id'] ?>"><?= clean($cat['name']) ?></a>
                    <?php endforeach; ?>
                </div>
                <div class="footer-col">
                    <h3>সহায়তা</h3>
                    <a href="#">অর্ডার <?= getSetting('btn_track_order', 'ট্র্যাক করুন') ?></a>
                    <?php $footerPages = $pdo->query("SELECT * FROM pages WHERE is_active = 1 LIMIT 5")->fetchAll(); ?>
                    <?php foreach ($footerPages as $fp): ?>
                        <a href="<?= BASE_URL ?>/page.php?slug=<?= $fp['slug'] ?>"><?= clean($fp['title']) ?></a>
                    <?php endforeach; ?>
                </div>
                <div class="footer-col">
                    <h3>সোশ্যাল মিডিয়া</h3>
                    <div class="social-links">
                        <?php if (getSetting('facebook_url')): ?><a href="<?= getSetting('facebook_url') ?>" target="_blank"><i class="fab fa-facebook-f"></i></a><?php endif; ?>
                        <?php if (getSetting('instagram_url')): ?><a href="<?= getSetting('instagram_url') ?>" target="_blank"><i class="fab fa-instagram"></i></a><?php endif; ?>
                        <?php if (getSetting('youtube_url')): ?><a href="<?= getSetting('youtube_url') ?>" target="_blank"><i class="fab fa-youtube"></i></a><?php endif; ?>
                        <?php if (getSetting('tiktok_url')): ?><a href="<?= getSetting('tiktok_url') ?>" target="_blank"><i class="fab fa-tiktok"></i></a><?php endif; ?>
                    </div>
                    
                    <h3 style="margin-top:20px;">নিউজলেটার</h3>
                    <form class="newsletter-form" method="POST" action="<?= BASE_URL ?>/subscribe.php">
                        <input type="email" name="email" placeholder="আপনার ইমেইল" required>
                        <button type="submit"><?= getSetting('btn_subscribe', 'সাবস্ক্রাইব') ?></button>
                    </form>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p><?= clean(getSetting('footer_text')) ?></p>
                <div class="payment-methods">
                    <?php if (getSetting('enable_cod')): ?><span><i class="fas fa-money-bill-wave"></i> COD</span><?php endif; ?>
                    <?php if (getSetting('enable_bkash')): ?><span><i class="fas fa-mobile-alt"></i> বিকাশ</span><?php endif; ?>
                    <?php if (getSetting('enable_nagad')): ?><span><i class="fas fa-wallet"></i> নগদ</span><?php endif; ?>
                    <?php if (getSetting('enable_rocket')): ?><span><i class="fas fa-rocket"></i> রকেট</span><?php endif; ?>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Floating WhatsApp -->
    <?php if (getSetting('whatsapp_number')): ?>
    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', getSetting('whatsapp_number')) ?>" class="floating-whatsapp" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>
    <?php endif; ?>
    
    <!-- Floating Messenger -->
    <?php if (getSetting('messenger_link')): ?>
    <a href="<?= getSetting('messenger_link') ?>" class="floating-messenger" target="_blank">
        <i class="fab fa-facebook-messenger"></i>
    </a>
    <?php endif; ?>
    
    <script src="<?= BASE_URL ?>/assets/js/main.js"></script>
    <script><?= $customJS ?></script>
</body>
</html>
