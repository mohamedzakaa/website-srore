<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

if (admin_is_logged_in()) {
    redirect('admin/index.php');
}

if (is_post()) {
    if (!verify_csrf()) {
        set_flash('error', admin_t('invalid_request_token'));
        redirect('admin/login.php');
    }

    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        set_flash('error', admin_t('required_username_password'));
        redirect('admin/login.php');
    }

    if (!login_admin($username, $password)) {
        set_flash('error', admin_t('invalid_admin_credentials'));
        redirect('admin/login.php');
    }

    set_flash('success', admin_t('welcome_back'));
    redirect('admin/index.php');
}
?>
<!DOCTYPE html>
<html lang="<?= e(lang()) ?>" dir="<?= e(locale_dir()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(admin_t('admin_login')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
    <script defer src="<?= e(asset('js/main.js')) ?>"></script>
</head>
<body class="<?= is_rtl() ? 'rtl' : 'ltr' ?>">
<div class="admin-login">
    <div class="box">
        <div class="admin-login-head">
            <h2><?= e(admin_t('admin_login')) ?></h2>
            <div class="admin-lang-switch">
                <a class="<?= lang() === 'en' ? 'active' : '' ?>" href="<?= e(language_switch_url('en')) ?>">EN</a>
                <a class="<?= lang() === 'ar' ? 'active' : '' ?>" href="<?= e(language_switch_url('ar')) ?>">AR</a>
            </div>
        </div>
        <?php foreach (pull_flashes() as $flash): ?>
            <div class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endforeach; ?>
        <form method="post" class="form-grid">
            <?= csrf_field() ?>
            <div>
                <label><?= e(admin_t('username')) ?></label>
                <input type="text" name="username" value="<?= e(old('username')) ?>" required>
            </div>
            <div>
                <label><?= e(admin_t('password')) ?></label>
                <div class="password-toggle-wrap">
                    <input type="password" name="password" required data-password-input>
                    <button type="button" class="password-toggle-btn" data-password-toggle hidden>Show</button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><?= e(admin_t('login')) ?></button>
        </form>
    </div>
</div>
</body>
</html>
