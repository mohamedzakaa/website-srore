<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? admin_t('admin_panel');
$active = basename($_SERVER['PHP_SELF'] ?? '');
$admin = current_admin();
?>
<!DOCTYPE html>
<html lang="<?= e(lang()) ?>" dir="<?= e(locale_dir()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | <?= e(admin_t('admin_panel')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/admin.css?v=' . APP_VERSION)) ?>">
    <script defer src="<?= e(asset('js/main.js?v=' . APP_VERSION)) ?>"></script>
</head>
<body class="<?= is_rtl() ? 'rtl' : 'ltr' ?>" data-home-url="<?= e(url('index.php')) ?>">
<div class="admin-layout">
    <aside class="admin-sidebar">
        <a href="<?= e(url('admin/index.php')) ?>" class="admin-brand">
            <span class="logo-mark">N</span> <span><?= e(admin_t('admin_panel')) ?></span>
        </a>
        <nav>
            <a class="<?= $active === 'index.php' ? 'active' : '' ?>" href="<?= e(url('admin/index.php')) ?>"><?= e(admin_t('dashboard')) ?></a>
            <a class="<?= $active === 'products.php' || $active === 'product_form.php' ? 'active' : '' ?>" href="<?= e(url('admin/products.php')) ?>"><?= e(admin_t('products')) ?></a>
            <a class="<?= $active === 'categories.php' ? 'active' : '' ?>" href="<?= e(url('admin/categories.php')) ?>"><?= e(admin_t('categories')) ?></a>
            <a class="<?= $active === 'sliders.php' ? 'active' : '' ?>" href="<?= e(url('admin/sliders.php')) ?>"><?= e(admin_t('sliders')) ?></a>
            <a class="<?= $active === 'banners.php' ? 'active' : '' ?>" href="<?= e(url('admin/banners.php')) ?>"><?= e(admin_t('banners')) ?></a>
            <a class="<?= $active === 'orders.php' ? 'active' : '' ?>" href="<?= e(url('admin/orders.php')) ?>"><?= e(admin_t('orders')) ?></a>
            <a class="<?= $active === 'contact_messages.php' ? 'active' : '' ?>" href="<?= e(url('admin/contact_messages.php')) ?>"><?= e(admin_t('contact_messages')) ?></a>
            <a class="<?= $active === 'settings.php' ? 'active' : '' ?>" href="<?= e(url('admin/settings.php')) ?>"><?= e(admin_t('settings')) ?></a>
            <a href="<?= e(url('admin/logout.php')) ?>"><?= e(admin_t('logout')) ?></a>
        </nav>
    </aside>
    <main class="admin-main">
        <div class="admin-topbar">
            <h1><?= e($pageTitle) ?></h1>
            <div class="admin-top-actions">
                <span><?= e($admin['full_name'] ?? 'Admin') ?></span>
                <div class="admin-lang-switch">
                    <span style="padding:.3rem .4rem; font-size:.8rem; color:#64748b;"><?= e(admin_t('language')) ?></span>
                    <a class="<?= lang() === 'en' ? 'active' : '' ?>" href="<?= e(language_switch_url('en')) ?>">EN</a>
                    <a class="<?= lang() === 'ar' ? 'active' : '' ?>" href="<?= e(language_switch_url('ar')) ?>">AR</a>
                </div>
            </div>
        </div>
        <?php foreach (pull_flashes() as $flash): ?>
            <div class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endforeach; ?>
