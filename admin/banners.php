<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$pageTitle = admin_t('banners');

if (is_post()) {
    if (!verify_csrf()) {
        set_flash('error', admin_t('invalid_request_token'));
        redirect('admin/banners.php');
    }

    $action = trim((string)($_POST['action'] ?? ''));
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $titleEn = trim((string)($_POST['title_en'] ?? ''));
        $titleAr = trim((string)($_POST['title_ar'] ?? ''));
        $linkUrl = trim((string)($_POST['link_url'] ?? ''));
        $position = (int)($_POST['position'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $image = save_uploaded_file('image', UPLOAD_BANNERS_DIR);

        if ($titleEn === '' || $titleAr === '') {
            set_flash('error', admin_t('both_titles_required'));
            redirect('admin/banners.php' . ($id ? '?edit=' . $id : ''));
        }

        if ($id > 0) {
            $existing = Database::query('SELECT image FROM banners WHERE id = :id', ['id' => $id])->fetch();
            Database::query(
                'UPDATE banners
                 SET title_en=:title_en, title_ar=:title_ar, image=:image, link_url=:link_url, position=:position, is_active=:is_active
                 WHERE id=:id',
                [
                    'title_en' => $titleEn,
                    'title_ar' => $titleAr,
                    'image' => $image ?: ($existing['image'] ?? null),
                    'link_url' => $linkUrl ?: null,
                    'position' => $position,
                    'is_active' => $isActive,
                    'id' => $id,
                ]
            );
            set_flash('success', admin_t('banner_updated'));
        } else {
            Database::query(
                'INSERT INTO banners (title_en, title_ar, image, link_url, position, is_active)
                 VALUES (:title_en, :title_ar, :image, :link_url, :position, :is_active)',
                [
                    'title_en' => $titleEn,
                    'title_ar' => $titleAr,
                    'image' => $image ?: null,
                    'link_url' => $linkUrl ?: null,
                    'position' => $position,
                    'is_active' => $isActive,
                ]
            );
            set_flash('success', admin_t('banner_created'));
        }
        redirect('admin/banners.php');
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            Database::query('DELETE FROM banners WHERE id = :id', ['id' => $id]);
            set_flash('success', admin_t('banner_deleted'));
        }
        redirect('admin/banners.php');
    }
}

$editId = (int)($_GET['edit'] ?? 0);
$editRow = null;
if ($editId > 0) {
    $editRow = Database::query('SELECT * FROM banners WHERE id = :id LIMIT 1', ['id' => $editId])->fetch();
}

$rows = Database::query('SELECT * FROM banners ORDER BY position ASC, id DESC')->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<div class="stack">
    <div class="admin-panel">
        <h3><?= e($editRow ? admin_t('edit_banner') : admin_t('add_banner')) ?></h3>
        <form method="post" enctype="multipart/form-data" class="form-grid two">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int)($editRow['id'] ?? 0) ?>">
            <div>
                <label><?= e(admin_t('title_en')) ?></label>
                <input type="text" name="title_en" value="<?= e($editRow['title_en'] ?? '') ?>" required>
            </div>
            <div>
                <label><?= e(admin_t('title_ar')) ?></label>
                <input type="text" name="title_ar" value="<?= e($editRow['title_ar'] ?? '') ?>" required>
            </div>
            <div>
                <label><?= e(admin_t('link_url')) ?></label>
                <input type="text" name="link_url" value="<?= e($editRow['link_url'] ?? '') ?>">
            </div>
            <div>
                <label><?= e(admin_t('position')) ?></label>
                <input type="number" name="position" value="<?= (int)($editRow['position'] ?? 0) ?>">
            </div>
            <div>
                <label><?= e(admin_t('image')) ?></label>
                <input type="file" name="image" accept="image/*">
            </div>
            <label><input type="checkbox" name="is_active" <?= !isset($editRow['is_active']) || (int)$editRow['is_active'] === 1 ? 'checked' : '' ?>> <?= e(admin_t('active')) ?></label>
            <?php if (!empty($editRow['image'])): ?>
                <div><img src="<?= e(abs_upload_url('banners', $editRow['image'])) ?>" alt="" width="150" style="border-radius:8px;"></div>
            <?php endif; ?>
            <div>
                <button class="btn btn-primary" type="submit"><?= e($editRow ? admin_t('update') : admin_t('create')) ?></button>
                <a class="btn btn-outline" href="<?= e(url('admin/banners.php')) ?>"><?= e(admin_t('reset')) ?></a>
            </div>
        </form>
    </div>
    <div class="admin-panel">
        <h3><?= e(admin_t('all_banners')) ?></h3>
        <table class="admin-table">
            <thead>
            <tr>
                <th><?= e(admin_t('id')) ?></th>
                <th><?= e(admin_t('preview')) ?></th>
                <th><?= e(admin_t('title_en')) ?></th>
                <th><?= e(admin_t('title_ar')) ?></th>
                <th><?= e(admin_t('position')) ?></th>
                <th><?= e(admin_t('status')) ?></th>
                <th><?= e(admin_t('actions')) ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= (int)$row['id'] ?></td>
                    <td><img src="<?= e(abs_upload_url('banners', $row['image'])) ?>" alt="" width="80" style="border-radius:8px;"></td>
                    <td><?= e($row['title_en']) ?></td>
                    <td><?= e($row['title_ar']) ?></td>
                    <td><?= (int)$row['position'] ?></td>
                    <td><?= (int)$row['is_active'] ? e(admin_t('active')) : e(admin_t('inactive')) ?></td>
                    <td>
                        <a class="btn btn-outline" href="<?= e(url('admin/banners.php?edit=' . (int)$row['id'])) ?>"><?= e(admin_t('edit')) ?></a>
                        <form method="post" style="display:inline-block;" onsubmit="return confirm('Delete this banner?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                            <button class="btn btn-danger" type="submit"><?= e(admin_t('delete')) ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

