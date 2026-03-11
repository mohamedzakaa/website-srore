<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? t('store_name');
$activePage = basename($_SERVER['PHP_SELF'] ?? '');
$user = current_user();
?>
<!DOCTYPE html>
<html lang="<?= e(lang()) ?>" dir="<?= e(locale_dir()) ?>" data-theme="<?= e(theme()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e(t('store_name')) ?>">
    <title><?= e($pageTitle) ?> | <?= e(t('store_name')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/style.css?v=' . APP_VERSION)) ?>">
    <script defer src="<?= e(asset('js/main.js?v=' . APP_VERSION)) ?>"></script>
</head>
<body class="<?= is_rtl() ? 'rtl' : 'ltr' ?>" data-home-url="<?= e(url('index.php')) ?>">
<header class="site-header">
    <div class="topbar">
        <div class="container topbar-inner">
            <span><?= e(t('customer_first_text')) ?></span>
            <a href="<?= e(url('contact.php')) ?>"><?= e(t('contact_now')) ?></a>
        </div>
    </div>
    <div class="container nav-wrap">
        <a class="logo" href="<?= e(url('index.php')) ?>">
            <span class="logo-mark">N</span>
            <span><?= e(t('store_name')) ?></span>
        </a>
        <button class="menu-toggle" type="button" aria-label="Toggle menu" data-menu-toggle>☰</button>
        <nav class="main-nav" data-main-nav>
            <a class="<?= $activePage === 'index.php' ? 'active' : '' ?>" href="<?= e(url('index.php')) ?>"><?= e(t('home')) ?></a>
            <a class="<?= $activePage === 'products.php' ? 'active' : '' ?>" href="<?= e(url('products.php')) ?>"><?= e(t('products')) ?></a>
            <a class="<?= $activePage === 'categories.php' ? 'active' : '' ?>" href="<?= e(url('categories.php')) ?>"><?= e(t('categories')) ?></a>
            <a class="<?= $activePage === 'offers.php' ? 'active' : '' ?>" href="<?= e(url('offers.php')) ?>"><?= e(t('offers')) ?></a>
            <a class="<?= $activePage === 'about.php' ? 'active' : '' ?>" href="<?= e(url('about.php')) ?>"><?= e(t('about')) ?></a>
            <a class="<?= $activePage === 'contact.php' ? 'active' : '' ?>" href="<?= e(url('contact.php')) ?>"><?= e(t('contact')) ?></a>
            <a class="<?= $activePage === 'cart.php' ? 'active' : '' ?>" href="<?= e(url('cart.php')) ?>">
                <?= e(t('cart')) ?> (<?= (int)cart_count() ?>)
            </a>
            <?php if ($user): ?>
                <a href="<?= e(url('logout.php')) ?>"><?= e(t('logout')) ?></a>
            <?php else: ?>
                <a class="<?= $activePage === 'login.php' ? 'active' : '' ?>" href="<?= e(url('login.php')) ?>"><?= e(t('login')) ?></a>
                <a class="<?= $activePage === 'register.php' ? 'active' : '' ?>" href="<?= e(url('register.php')) ?>"><?= e(t('register')) ?></a>
            <?php endif; ?>
        </nav>
        <div class="header-tools">
            <form action="<?= e(url('products.php')) ?>" method="get" class="search-form">
                <input type="text" name="search" value="<?= e($_GET['search'] ?? '') ?>" placeholder="<?= e(t('search_placeholder')) ?>">
                <button type="submit"><?= e(t('search')) ?></button>
            </form>
            <div class="lang-switch">
                <a class="<?= lang() === 'en' ? 'active' : '' ?>" href="<?= e(language_switch_url('en')) ?>">EN</a>
                <a class="<?= lang() === 'ar' ? 'active' : '' ?>" href="<?= e(language_switch_url('ar')) ?>">AR</a>
            </div>
        </div>
    </div>
</header>
<main class="main-content">
<?php require __DIR__ . '/alerts.php'; ?>
