<?php
declare(strict_types=1);
?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h4><?= e(t('store_name')) ?></h4>
            <p><?= e(t('about_short')) ?></p>
        </div>
        <div>
            <h4><?= e(t('quick_links')) ?></h4>
            <a href="<?= e(url('products.php')) ?>"><?= e(t('products')) ?></a>
            <a href="<?= e(url('offers.php')) ?>"><?= e(t('offers')) ?></a>
            <a href="<?= e(url('about.php')) ?>"><?= e(t('about')) ?></a>
            <a href="<?= e(url('contact.php')) ?>"><?= e(t('contact')) ?></a>
        </div>
        <div>
            <h4><?= e(t('contact')) ?></h4>
            <p><?= e(get_setting('contact_phone', '+20 100 000 0000')) ?></p>
            <p><?= e(get_setting('contact_email', 'support@example.com')) ?></p>
            <p><?= e(get_setting('contact_address', 'Cairo, Egypt')) ?></p>
        </div>
        <div>
            <h4><?= e(t('follow_us')) ?></h4>
            <a href="<?= e(get_setting('facebook_url', '#')) ?>">Facebook</a>
            <a href="<?= e(get_setting('instagram_url', '#')) ?>">Instagram</a>
            <a href="<?= e(get_setting('tiktok_url', '#')) ?>">TikTok</a>
        </div>
    </div>
    <div class="container footer-bottom">
        <small>&copy; <?= date('Y') ?> <?= e(t('copyright_line')) ?></small>
    </div>
</footer>
</body>
</html>

