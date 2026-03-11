<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$pageTitle = admin_t('products');

if (is_post()) {
    if (!verify_csrf()) {
        set_flash('error', admin_t('invalid_request_token'));
        redirect('admin/products.php');
    }

    $action = trim((string)($_POST['action'] ?? ''));
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            Database::query('DELETE FROM products WHERE id = :id', ['id' => $id]);
            set_flash('success', admin_t('product_deleted'));
        }
        redirect('admin/products.php');
    }
}

$search = trim((string)($_GET['search'] ?? ''));
$params = [];
$where = '1=1';
if ($search !== '') {
    $where = '(p.name_en LIKE ? OR p.name_ar LIKE ?)';
    $keyword = '%' . $search . '%';
    $params = [$keyword, $keyword];
}

$stmt = Database::connection()->prepare(
    "SELECT p.*, c.name_en AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE $where
     ORDER BY p.id DESC"
);
$stmt->execute($params);
$products = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<div class="stack">
    <div class="admin-panel">
        <div class="admin-topbar">
            <h3><?= e(admin_t('products')) ?></h3>
            <a class="btn btn-primary" href="<?= e(url('admin/product_form.php')) ?>">+ <?= e(admin_t('add_product')) ?></a>
        </div>
        <form method="get" class="form-grid" style="max-width:320px;">
            <input type="text" name="search" placeholder="<?= e(admin_t('search')) ?>..." value="<?= e($search) ?>">
            <button class="btn btn-outline" type="submit"><?= e(admin_t('search')) ?></button>
        </form>
        <table class="admin-table">
            <thead>
            <tr>
                <th><?= e(admin_t('id')) ?></th>
                <th><?= e(admin_t('image')) ?></th>
                <th><?= e(admin_t('name_en')) ?></th>
                <th><?= e(admin_t('name_ar')) ?></th>
                <th><?= e(admin_t('category')) ?></th>
                <th><?= e(admin_t('price')) ?></th>
                <th><?= e(admin_t('stock')) ?></th>
                <th><?= e(admin_t('status')) ?></th>
                <th><?= e(admin_t('actions')) ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= (int)$p['id'] ?></td>
                    <td><img src="<?= e(abs_upload_url('products', $p['main_image'])) ?>" width="48" height="48" style="border-radius:8px;object-fit:cover;" alt=""></td>
                    <td><?= e($p['name_en']) ?></td>
                    <td><?= e($p['name_ar']) ?></td>
                    <td><?= e($p['category_name'] ?? '-') ?></td>
                    <td><?= e(money((float)$p['price'])) ?></td>
                    <td><?= (int)$p['stock'] ?></td>
                    <td><?= (int)$p['is_active'] ? e(admin_t('active')) : e(admin_t('inactive')) ?></td>
                    <td>
                        <a class="btn btn-outline" href="<?= e(url('admin/product_form.php?id=' . (int)$p['id'])) ?>"><?= e(admin_t('edit')) ?></a>
                        <form method="post" style="display:inline-block;" onsubmit="return confirm('Delete this product?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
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

