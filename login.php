<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

if (user_is_logged_in()) {
    redirect('index.php');
}

$pageTitle = t('login');

if (is_post()) {
    if (!verify_csrf()) {
        set_flash('error', 'Invalid request token.');
        redirect('login.php');
    }

    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        set_flash('error', 'Email and password are required.');
        redirect('login.php');
    }

    if (login_user($email, $password)) {
        set_flash('success', t('welcome') . ' ' . $email);
        redirect('index.php');
    }

    set_flash('error', 'Invalid login credentials.');
    redirect('login.php');
}

require __DIR__ . '/templates/header.php';
?>
<section class="section">
    <div class="container auth-wrapper">
        <div class="panel">
            <h2><?= e(t('login_title')) ?></h2>
            <form method="post" class="form-grid">
                <?= csrf_field() ?>
                <div>
                    <label><?= e(t('email')) ?></label>
                    <input type="email" name="email" value="<?= e(old('email')) ?>" required>
                </div>
                <div>
                    <label><?= e(t('password')) ?></label>
                    <div class="password-toggle-wrap">
                        <input type="password" name="password" required data-password-input>
                        <button type="button" class="password-toggle-btn" data-password-toggle hidden>Show</button>
                    </div>
                </div>
                <button class="btn btn-primary" type="submit"><?= e(t('login')) ?></button>
            </form>
            <p><?= e(t('dont_have_account')) ?> <a href="<?= e(url('register.php')) ?>"><?= e(t('register')) ?></a></p>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>
