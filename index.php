<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$pageTitle = t('home');

$sliders = Database::query(
    'SELECT * FROM sliders WHERE is_active = 1 ORDER BY position ASC, id DESC LIMIT 5'
)->fetchAll();

$featuredCategories = Database::query(
    'SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order ASC, id DESC LIMIT 6'
)->fetchAll();

$latestProducts = Database::query(
    'SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC LIMIT 8'
)->fetchAll();

$bestSellingProducts = Database::query(
    'SELECT * FROM products WHERE is_active = 1 AND is_best_seller = 1 ORDER BY sold_count DESC, id DESC LIMIT 8'
)->fetchAll();

$discountProducts = Database::query(
    'SELECT * FROM products WHERE is_active = 1 AND old_price > price AND old_price > 0 ORDER BY updated_at DESC LIMIT 8'
)->fetchAll();

$banners = Database::query(
    'SELECT * FROM banners WHERE is_active = 1 ORDER BY position ASC, id DESC LIMIT 3'
)->fetchAll();

require __DIR__ . '/templates/header.php';
?>
<section class="hero">
    <div class="container">
        <div class="hero-slider">
            <?php if (!$sliders): ?>
                <article class="hero-slide active">
                    <img class="hero-slide-image" src="<?= e(asset('images/placeholder.svg')) ?>" alt="<?= e(t('hero_title')) ?>" loading="eager">
                    <div class="hero-content">
                        <h1><?= e(t('hero_title')) ?></h1>
                        <p><?= e(t('hero_subtitle')) ?></p>
                        <a class="btn btn-primary" href="<?= e(url('products.php')) ?>"><?= e(t('shop_now')) ?></a>
                    </div>
                </article>
            <?php else: ?>
                <?php foreach ($sliders as $index => $slide): ?>
                    <?php
                    $title = locale_field($slide, 'title');
                    $subtitle = locale_field($slide, 'subtitle');
                    $image = abs_upload_url('sliders', $slide['image']);
                    ?>
                    <article class="hero-slide <?= $index === 0 ? 'active' : '' ?>">
                        <img
                            class="hero-slide-image"
                            src="<?= e($image) ?>"
                            alt="<?= e($title ?: t('hero_title')) ?>"
                            loading="<?= $index === 0 ? 'eager' : 'lazy' ?>"
                        >
                        <div class="hero-content">
                            <h1><?= e($title) ?></h1>
                            <p><?= e($subtitle ?: t('hero_subtitle')) ?></p>
                            <a class="btn btn-primary" href="<?= e(smart_link($slide['link_url'])) ?>"><?= e(t('shop_now')) ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2><?= e(t('featured_categories')) ?></h2>
            <a class="btn btn-ghost btn-sm" href="<?= e(url('categories.php')) ?>"><?= e(t('browse_categories')) ?></a>
        </div>
        <div class="category-grid">
            <?php foreach ($featuredCategories as $cat): ?>
                <a class="category-card" href="<?= e(url('products.php?category=' . (int)$cat['id'])) ?>">
                    <div class="category-icon"><?= e(mb_substr(locale_field($cat, 'name'), 0, 1)) ?></div>
                    <h3><?= e(locale_field($cat, 'name')) ?></h3>
                    <p><?= e(mb_strimwidth(locale_field($cat, 'description'), 0, 80, '...')) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2><?= e(t('latest_products')) ?></h2>
            <a class="btn btn-outline btn-sm" href="<?= e(url('products.php?sort=latest')) ?>"><?= e(t('read_more')) ?></a>
        </div>
        <div class="products-grid">
            <?php foreach ($latestProducts as $product): ?>
                <?php require __DIR__ . '/templates/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($bestSellingProducts): ?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2><?= e(t('best_selling')) ?></h2>
            <a class="btn btn-outline btn-sm" href="<?= e(url('products.php?sort=best_selling')) ?>"><?= e(t('read_more')) ?></a>
        </div>
        <div class="products-grid">
            <?php foreach ($bestSellingProducts as $product): ?>
                <?php require __DIR__ . '/templates/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2><?= e(t('discounted_products')) ?></h2>
            <a class="btn btn-outline btn-sm" href="<?= e(url('offers.php')) ?>"><?= e(t('latest_offers')) ?></a>
        </div>
        <div class="products-grid">
            <?php foreach ($discountProducts as $product): ?>
                <?php require __DIR__ . '/templates/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="promo-grid">
            <?php if ($banners): ?>
                <?php foreach ($banners as $banner): ?>
                    <a href="<?= e(smart_link($banner['link_url'])) ?>" class="promo-banner">
                        <img src="<?= e(abs_upload_url('banners', $banner['image'])) ?>" alt="<?= e(locale_field($banner, 'title')) ?>">
                        <div class="overlay">
                            <h3><?= e(locale_field($banner, 'title')) ?></h3>
                            <span class="btn btn-primary btn-sm"><?= e(t('shop_now')) ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <a href="<?= e(url('offers.php')) ?>" class="promo-banner">
                    <img src="<?= e(asset('images/placeholder.svg')) ?>" alt="promo">
                    <div class="overlay">
                        <h3><?= e(t('latest_offers')) ?></h3>
                        <span class="btn btn-primary btn-sm"><?= e(t('shop_now')) ?></span>
                    </div>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta-box">
            <h2><?= e(t('customer_first')) ?></h2>
            <p><?= e(t('customer_first_text')) ?></p>
            <a href="<?= e(url('contact.php')) ?>" class="btn btn-primary"><?= e(t('contact_now')) ?></a>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>
