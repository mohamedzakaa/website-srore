<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

if (user_is_logged_in()) {
    redirect('index.php');
}

$pageTitle = t('register');

if (is_post()) {
    if (!verify_csrf()) {
        set_flash('error', 'Invalid request token.');
        redirect('register.php');
    }

    $fullName = trim((string)($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirmPassword = (string)($_POST['confirm_password'] ?? '');

    $errors = [];
    if ($fullName === '') $errors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($phone === '') $errors[] = 'Phone is required.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirmPassword) $errors[] = 'Passwords do not match.';

    $exists = Database::query('SELECT id FROM users WHERE email = :email LIMIT 1', ['email' => $email])->fetch();
    if ($exists) $errors[] = 'Email is already registered.';

    if ($errors) {
        foreach ($errors as $error) {
            set_flash('error', $error);
        }
        redirect('register.php');
    }

    Database::query(
        'INSERT INTO users (full_name, email, phone, password_hash) VALUES (:full_name, :email, :phone, :password_hash)',
        [
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]
    );

    login_user($email, $password);
    set_flash('success', 'Account created successfully.');
    redirect('index.php');
}

require __DIR__ . '/templates/header.php';
?>
<section class="section">
    <div class="container auth-wrapper">
        <div class="panel">
            <h2><?= e(t('register_title')) ?></h2>
            <form method="post" class="form-grid">
                <?= csrf_field() ?>
                <div>
                    <label><?= e(t('full_name')) ?></label>
                    <input type="text" name="full_name" value="<?= e(old('full_name')) ?>" required>
                </div>
                <div>
                    <label><?= e(t('email')) ?></label>
                    <input type="email" name="email" value="<?= e(old('email')) ?>" required>
                </div>
                <div>
                    <label><?= e(t('phone')) ?></label>
                    <input type="text" name="phone" value="<?= e(old('phone')) ?>" required>
                </div>
                <div>
                    <label><?= e(t('password')) ?></label>
                    <div class="password-toggle-wrap">
                        <input type="password" name="password" required data-password-input>
                        <button type="button" class="password-toggle-btn" data-password-toggle hidden>Show</button>
                    </div>
                </div>
                <div>
                    <label><?= e(t('confirm_password')) ?></label>
                    <div class="password-toggle-wrap">
                        <input type="password" name="confirm_password" required data-password-input>
                        <button type="button" class="password-toggle-btn" data-password-toggle hidden>Show</button>
                    </div>
                </div>
                <button class="btn btn-primary" type="submit"><?= e(t('register')) ?></button>
            </form>
            <p><?= e(t('already_have_account')) ?> <a href="<?= e(url('login.php')) ?>"><?= e(t('login')) ?></a></p>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>
