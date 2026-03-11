<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$pageTitle = admin_t('settings');

$editableKeys = [
    'site_name_en',
    'site_name_ar',
    'default_theme',
    'vodafone_cash_number',
    'contact_phone',
    'contact_email',
    'contact_address',
    'facebook_url',
    'instagram_url',
    'tiktok_url',
    'about_en',
    'about_ar',
];

if (is_post()) {
    if (!verify_csrf()) {
        set_flash('error', admin_t('invalid_request_token'));
        redirect('admin/settings.php');
    }

    $action = (string)($_POST['action'] ?? 'save_settings');

    if ($action === 'change_password') {
        $currentPassword = (string)($_POST['current_password'] ?? '');
        $newPassword = (string)($_POST['new_password'] ?? '');
        $confirmNewPassword = (string)($_POST['confirm_new_password'] ?? '');

        if ($currentPassword === '' || $newPassword === '' || $confirmNewPassword === '') {
            set_flash('error', admin_t('required_current_new_password'));
            redirect('admin/settings.php');
        }

        if (strlen($newPassword) < 8) {
            set_flash('error', admin_t('password_min_8'));
            redirect('admin/settings.php');
        }

        if ($newPassword !== $confirmNewPassword) {
            set_flash('error', admin_t('new_password_mismatch'));
            redirect('admin/settings.php');
        }

        $adminId = (int)($_SESSION['admin_id'] ?? 0);
        $admin = Database::query(
            'SELECT id, password_hash FROM admins WHERE id = :id LIMIT 1',
            ['id' => $adminId]
        )->fetch();

        if (
            !$admin
            || !password_matches_and_upgrade(
                'admins',
                (int)$admin['id'],
                (string)$admin['password_hash'],
                $currentPassword
            )
        ) {
            set_flash('error', admin_t('current_password_incorrect'));
            redirect('admin/settings.php');
        }

        Database::query(
            'UPDATE admins SET password_hash = :password_hash WHERE id = :id',
            [
                'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
                'id' => (int)$admin['id'],
            ]
        );

        set_flash('success', admin_t('admin_password_updated'));
        redirect('admin/settings.php');
    }

    foreach ($editableKeys as $key) {
        $value = trim((string)($_POST[$key] ?? ''));
        if ($key === 'default_theme') {
            $value = strtolower($value);
            if (!is_valid_theme($value)) {
                $value = DEFAULT_THEME;
            }
        }
        set_setting($key, $value);
    }

    set_flash('success', admin_t('settings_updated'));
    redirect('admin/settings.php');
}

$settings = load_settings();
$selectedDefaultTheme = strtolower(trim((string)($settings['default_theme'] ?? '')));
if (!is_valid_theme($selectedDefaultTheme)) {
    $selectedDefaultTheme = DEFAULT_THEME;
}

require __DIR__ . '/includes/header.php';
?>
<div class="stack">
    <div class="admin-panel">
        <h3><?= e(admin_t('website_settings')) ?></h3>
        <form method="post" class="form-grid two">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save_settings">
            <div>
                <label><?= e(admin_t('site_name_en')) ?></label>
                <input type="text" name="site_name_en" value="<?= e($settings['site_name_en'] ?? '') ?>">
            </div>
            <div>
                <label><?= e(admin_t('site_name_ar')) ?></label>
                <input type="text" name="site_name_ar" value="<?= e($settings['site_name_ar'] ?? '') ?>">
            </div>
            <div>
                <label><?= e(admin_t('default_theme')) ?></label>
                <select name="default_theme">
                    <?php foreach (available_themes() as $themeKey => $themeMeta): ?>
                        <option value="<?= e($themeKey) ?>" <?= $selectedDefaultTheme === $themeKey ? 'selected' : '' ?>>
                            <?= e(admin_t($themeMeta['label_key'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label><?= e(admin_t('vodafone_cash_number')) ?></label>
                <input type="text" name="vodafone_cash_number" value="<?= e($settings['vodafone_cash_number'] ?? '') ?>">
            </div>
            <div>
                <label><?= e(admin_t('contact_phone')) ?></label>
                <input type="text" name="contact_phone" value="<?= e($settings['contact_phone'] ?? '') ?>">
            </div>
            <div>
                <label><?= e(admin_t('contact_email')) ?></label>
                <input type="email" name="contact_email" value="<?= e($settings['contact_email'] ?? '') ?>">
            </div>
            <div>
                <label><?= e(admin_t('contact_address')) ?></label>
                <input type="text" name="contact_address" value="<?= e($settings['contact_address'] ?? '') ?>">
            </div>
            <div>
                <label>Facebook URL</label>
                <input type="url" name="facebook_url" value="<?= e($settings['facebook_url'] ?? '') ?>">
            </div>
            <div>
                <label>Instagram URL</label>
                <input type="url" name="instagram_url" value="<?= e($settings['instagram_url'] ?? '') ?>">
            </div>
            <div>
                <label>TikTok URL</label>
                <input type="url" name="tiktok_url" value="<?= e($settings['tiktok_url'] ?? '') ?>">
            </div>
            <div style="grid-column:1 / -1;">
                <label><?= e(admin_t('description_en')) ?></label>
                <textarea name="about_en"><?= e($settings['about_en'] ?? '') ?></textarea>
            </div>
            <div style="grid-column:1 / -1;">
                <label><?= e(admin_t('description_ar')) ?></label>
                <textarea name="about_ar"><?= e($settings['about_ar'] ?? '') ?></textarea>
            </div>
            <div>
                <button class="btn btn-primary" type="submit"><?= e(admin_t('save_settings')) ?></button>
            </div>
        </form>
    </div>

    <div class="admin-panel">
        <h3><?= e(admin_t('change_admin_password')) ?></h3>
        <form method="post" class="form-grid two">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="change_password">
            <div>
                <label><?= e(admin_t('current_password')) ?></label>
                <div class="password-toggle-wrap">
                    <input type="password" name="current_password" required autocomplete="current-password" data-password-input>
                    <button type="button" class="password-toggle-btn" data-password-toggle hidden>Show</button>
                </div>
            </div>
            <div>
                <label><?= e(admin_t('new_password')) ?></label>
                <div class="password-toggle-wrap">
                    <input type="password" name="new_password" required minlength="8" autocomplete="new-password" data-password-input>
                    <button type="button" class="password-toggle-btn" data-password-toggle hidden>Show</button>
                </div>
            </div>
            <div>
                <label><?= e(admin_t('confirm_new_password')) ?></label>
                <div class="password-toggle-wrap">
                    <input type="password" name="confirm_new_password" required minlength="8" autocomplete="new-password" data-password-input>
                    <button type="button" class="password-toggle-btn" data-password-toggle hidden>Show</button>
                </div>
            </div>
            <div>
                <button class="btn btn-primary" type="submit"><?= e(admin_t('update_password')) ?></button>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
