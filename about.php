<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$pageTitle = t('about');
$aboutText = lang() === 'ar'
    ? get_setting('about_ar', t('about_page_intro'))
    : get_setting('about_en', t('about_page_intro'));

require __DIR__ . '/templates/header.php';
?>
<section class="section">
    <div class="container">
        <div class="panel">
            <h2><?= e(t('about')) ?></h2>
            <p><?= e($aboutText) ?></p>
            <p><?= e(t('customer_first_text')) ?></p>
            <a class="btn btn-primary" href="<?= e(url('products.php')) ?>"><?= e(t('shop_now')) ?></a>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>

