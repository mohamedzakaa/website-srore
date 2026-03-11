<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$pageTitle = admin_t('categories');

if (is_post()) {
    if (!verify_csrf()) {
        set_flash('error', admin_t('invalid_request_token'));
        redirect('admin/categories.php');
    }

    $action = trim((string)($_POST['action'] ?? ''));

    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $nameEn = trim((string)($_POST['name_en'] ?? ''));
        $nameAr = trim((string)($_POST['name_ar'] ?? ''));
        $slug = trim((string)($_POST['slug'] ?? ''));
        $descriptionEn = trim((string)($_POST['description_en'] ?? ''));
        $descriptionAr = trim((string)($_POST['description_ar'] ?? ''));
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($nameEn === '' || $nameAr === '') {
            set_flash('error', admin_t('both_lang_names_required'));
            redirect('admin/categories.php' . ($id ? '?edit=' . $id : ''));
        }

        if ($slug === '') {
            $slug = slugify($nameEn);
        }

        if ($id > 0) {
            Database::query(
                'UPDATE categories
                 SET name_en=:name_en, name_ar=:name_ar, slug=:slug, description_en=:description_en,
                     description_ar=:description_ar, sort_order=:sort_order, is_active=:is_active
                 WHERE id=:id',
                [
                    'name_en' => $nameEn,
                    'name_ar' => $nameAr,
                    'slug' => $slug,
                    'description_en' => $descriptionEn ?: null,
                    'description_ar' => $descriptionAr ?: null,
                    'sort_order' => $sortOrder,
                    'is_active' => $isActive,
                    'id' => $id,
                ]
            );
            set_flash('success', admin_t('category_updated'));
        } else {
            Database::query(
                'INSERT INTO categories (name_en, name_ar, slug, description_en, description_ar, sort_order, is_active)
                 VALUES (:name_en, :name_ar, :slug, :description_en, :description_ar, :sort_order, :is_active)',
                [
                    'name_en' => $nameEn,
                    'name_ar' => $nameAr,
                    'slug' => $slug,
                    'description_en' => $descriptionEn ?: null,
                    'description_ar' => $descriptionAr ?: null,
                    'sort_order' => $sortOrder,
                    'is_active' => $isActive,
                ]
            );
            set_flash('success', admin_t('category_created'));
        }
        redirect('admin/categories.php');
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $linkedProducts = (int)Database::query(
                'SELECT COUNT(*) AS cnt FROM products WHERE category_id = :id',
                ['id' => $id]
            )->fetch()['cnt'];

            if ($linkedProducts > 0) {
                set_flash('warning', admin_t('category_linked_products'));
            } else {
                Database::query('DELETE FROM categories WHERE id = :id', ['id' => $id]);
                set_flash('success', admin_t('category_deleted'));
            }
        }
        redirect('admin/categories.php');
    }
}

$editId = (int)($_GET['edit'] ?? 0);
$editCategory = null;
if ($editId > 0) {
    $editCategory = Database::query('SELECT * FROM categories WHERE id = :id LIMIT 1', ['id' => $editId])->fetch();
}

$categories = Database::query(
    'SELECT c.*,
            (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS products_count
     FROM categories c
     ORDER BY c.sort_order ASC, c.id DESC'
)->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<div class="stack">
    <div class="admin-panel">
        <h3><?= e($editCategory ? admin_t('edit_category') : admin_t('add_category')) ?></h3>
        <form method="post" class="form-grid two">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int)($editCategory['id'] ?? 0) ?>">
            <div>
                <label><?= e(admin_t('name_en')) ?></label>
                <input type="text" name="name_en" value="<?= e($editCategory['name_en'] ?? '') ?>" required>
            </div>
            <div>
                <label><?= e(admin_t('name_ar')) ?></label>
                <input type="text" name="name_ar" value="<?= e($editCategory['name_ar'] ?? '') ?>" required>
            </div>
            <div>
                <label><?= e(admin_t('slug')) ?></label>
                <input type="text" name="slug" value="<?= e($editCategory['slug'] ?? '') ?>">
            </div>
            <div>
                <label><?= e(admin_t('sort_order')) ?></label>
                <input type="number" name="sort_order" value="<?= (int)($editCategory['sort_order'] ?? 0) ?>">
            </div>
            <div>
                <label><?= e(admin_t('description_en')) ?></label>
                <textarea name="description_en"><?= e($editCategory['description_en'] ?? '') ?></textarea>
            </div>
            <div>
                <label><?= e(admin_t('description_ar')) ?></label>
                <textarea name="description_ar"><?= e($editCategory['description_ar'] ?? '') ?></textarea>
            </div>
            <label>
                <input type="checkbox" name="is_active" <?= !isset($editCategory['is_active']) || (int)$editCategory['is_active'] === 1 ? 'checked' : '' ?>>
                <?= e(admin_t('active')) ?>
            </label>
            <div>
                <button class="btn btn-primary" type="submit"><?= e($editCategory ? admin_t('update') : admin_t('create')) ?></button>
                <a class="btn btn-outline" href="<?= e(url('admin/categories.php')) ?>"><?= e(admin_t('reset')) ?></a>
            </div>
        </form>
    </div>

    <div class="admin-panel">
        <h3><?= e(admin_t('all_categories')) ?></h3>
        <table class="admin-table">
            <thead>
            <tr>
                <th><?= e(admin_t('id')) ?></th>
                <th><?= e(admin_t('name_en')) ?></th>
                <th><?= e(admin_t('name_ar')) ?></th>
                <th><?= e(admin_t('slug')) ?></th>
                <th><?= e(admin_t('products')) ?></th>
                <th><?= e(admin_t('status')) ?></th>
                <th><?= e(admin_t('actions')) ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?= (int)$cat['id'] ?></td>
                    <td><?= e($cat['name_en']) ?></td>
                    <td><?= e($cat['name_ar']) ?></td>
                    <td><?= e($cat['slug']) ?></td>
                    <td><?= (int)$cat['products_count'] ?></td>
                    <td><?= (int)$cat['is_active'] ? e(admin_t('active')) : e(admin_t('inactive')) ?></td>
                    <td>
                        <a class="btn btn-outline" href="<?= e(url('admin/categories.php?edit=' . (int)$cat['id'])) ?>"><?= e(admin_t('edit')) ?></a>
                        <form method="post" style="display:inline-block;" onsubmit="return confirm('Delete this category?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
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

