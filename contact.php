<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$pageTitle = t('contact');

if (is_post()) {
    if (!verify_csrf()) {
        set_flash('error', 'Invalid request token.');
        redirect('contact.php');
    }

    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $subject = trim((string)($_POST['subject'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));

    $errors = [];
    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($subject === '') $errors[] = 'Subject is required.';
    if ($message === '') $errors[] = 'Message is required.';

    if ($errors) {
        foreach ($errors as $error) {
            set_flash('error', $error);
        }
        redirect('contact.php');
    }

    Database::query(
        'INSERT INTO contact_messages (name, email, phone, subject, message)
         VALUES (:name, :email, :phone, :subject, :message)',
        [
            'name' => $name,
            'email' => $email,
            'phone' => $phone ?: null,
            'subject' => $subject,
            'message' => $message,
        ]
    );

    set_flash('success', 'Message sent successfully.');
    redirect('contact.php');
}

require __DIR__ . '/templates/header.php';
?>
<section class="section">
    <div class="container checkout-layout">
        <div class="panel">
            <h2><?= e(t('contact')) ?></h2>
            <p><?= e(t('contact_page_intro')) ?></p>
            <form method="post" class="form-grid">
                <?= csrf_field() ?>
                <div>
                    <label><?= e(t('full_name')) ?></label>
                    <input type="text" name="name" value="<?= e(old('name')) ?>" required>
                </div>
                <div>
                    <label><?= e(t('email')) ?></label>
                    <input type="email" name="email" value="<?= e(old('email')) ?>" required>
                </div>
                <div>
                    <label><?= e(t('phone')) ?></label>
                    <input type="text" name="phone" value="<?= e(old('phone')) ?>">
                </div>
                <div>
                    <label><?= e(t('subject')) ?></label>
                    <input type="text" name="subject" value="<?= e(old('subject')) ?>" required>
                </div>
                <div>
                    <label><?= e(t('message')) ?></label>
                    <textarea name="message" required><?= e(old('message')) ?></textarea>
                </div>
                <button class="btn btn-primary" type="submit"><?= e(t('send_message')) ?></button>
            </form>
        </div>
        <aside class="summary-card">
            <h3><?= e(t('contact')) ?></h3>
            <p><strong><?= e(t('phone')) ?>:</strong> <?= e(get_setting('contact_phone', '+20 100 000 0000')) ?></p>
            <p><strong><?= e(t('email')) ?>:</strong> <?= e(get_setting('contact_email', 'support@example.com')) ?></p>
            <p><strong><?= e(t('address')) ?>:</strong> <?= e(get_setting('contact_address', 'Cairo, Egypt')) ?></p>
        </aside>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>

