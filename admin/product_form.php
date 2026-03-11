<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$id = (int)($_GET['id'] ?? 0);
$product = null;
if ($id > 0) {
    $product = Database::query('SELECT * FROM products WHERE id = :id LIMIT 1', ['id' => $id])->fetch();
    if (!$product) {
        set_flash('error', admin_t('product_not_found'));
        redirect('admin/products.php');
    }
}

$pageTitle = $product ? admin_t('edit_product') : admin_t('add_product');

if (is_post()) {
    if (!verify_csrf()) {
        set_flash('error', admin_t('invalid_request_token'));
        redirect('admin/products.php');
    }

    $postAction = trim((string)($_POST['action'] ?? 'save'));
    if ($postAction === 'remove_image') {
        $productId = (int)($_POST['product_id'] ?? 0);
        $removeImageId = (int)($_POST['remove_image_id'] ?? 0);
        if ($productId > 0 && $removeImageId > 0) {
            Database::query(
                'DELETE FROM product_images WHERE id = :id AND product_id = :pid',
                ['id' => $removeImageId, 'pid' => $productId]
            );
            set_flash('success', admin_t('gallery_image_removed'));
        }
        redirect('admin/product_form.php?id=' . $productId);
    }

    $productId = (int)($_POST['id'] ?? 0);
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $nameEn = trim((string)($_POST['name_en'] ?? ''));
    $nameAr = trim((string)($_POST['name_ar'] ?? ''));
    $slug = trim((string)($_POST['slug'] ?? ''));
    $shortEn = trim((string)($_POST['short_description_en'] ?? ''));
    $shortAr = trim((string)($_POST['short_description_ar'] ?? ''));
    $descEn = trim((string)($_POST['description_en'] ?? ''));
    $descAr = trim((string)($_POST['description_ar'] ?? ''));
    $price = (float)($_POST['price'] ?? 0);
    $oldPrice = (float)($_POST['old_price'] ?? 0);
    $stock = max(0, (int)($_POST['stock'] ?? 0));
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $isBestSeller = isset($_POST['is_best_seller']) ? 1 : 0;
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    if ($nameEn === '' || $nameAr === '' || $categoryId <= 0 || $price <= 0) {
        set_flash('error', admin_t('required_category_names_price'));
        redirect($productId ? 'admin/product_form.php?id=' . $productId : 'admin/product_form.php');
    }

    if ($slug === '') {
        $slug = slugify($nameEn);
    }

    $newMainImage = save_uploaded_file('main_image', UPLOAD_PRODUCTS_DIR);

    if ($productId > 0) {
        $existing = Database::query('SELECT main_image FROM products WHERE id = :id LIMIT 1', ['id' => $productId])->fetch();
        Database::query(
            'UPDATE products
             SET category_id=:category_id, name_en=:name_en, name_ar=:name_ar, slug=:slug,
                 short_description_en=:short_description_en, short_description_ar=:short_description_ar,
                 description_en=:description_en, description_ar=:description_ar,
                 price=:price, old_price=:old_price, stock=:stock, main_image=:main_image,
                 is_featured=:is_featured, is_best_seller=:is_best_seller, is_active=:is_active
             WHERE id=:id',
            [
                'category_id' => $categoryId,
                'name_en' => $nameEn,
                'name_ar' => $nameAr,
                'slug' => $slug,
                'short_description_en' => $shortEn ?: null,
                'short_description_ar' => $shortAr ?: null,
                'description_en' => $descEn ?: null,
                'description_ar' => $descAr ?: null,
                'price' => $price,
                'old_price' => $oldPrice > 0 ? $oldPrice : null,
                'stock' => $stock,
                'main_image' => $newMainImage ?: ($existing['main_image'] ?? null),
                'is_featured' => $isFeatured,
                'is_best_seller' => $isBestSeller,
                'is_active' => $isActive,
                'id' => $productId,
            ]
        );
        $savedId = $productId;
        set_flash('success', admin_t('product_updated'));
    } else {
        Database::query(
            'INSERT INTO products
             (category_id, name_en, name_ar, slug, short_description_en, short_description_ar, description_en, description_ar, price, old_price, stock, main_image, is_featured, is_best_seller, is_active)
             VALUES
             (:category_id, :name_en, :name_ar, :slug, :short_description_en, :short_description_ar, :description_en, :description_ar, :price, :old_price, :stock, :main_image, :is_featured, :is_best_seller, :is_active)',
            [
                'category_id' => $categoryId,
                'name_en' => $nameEn,
                'name_ar' => $nameAr,
                'slug' => $slug,
                'short_description_en' => $shortEn ?: null,
                'short_description_ar' => $shortAr ?: null,
                'description_en' => $descEn ?: null,
                'description_ar' => $descAr ?: null,
                'price' => $price,
                'old_price' => $oldPrice > 0 ? $oldPrice : null,
                'stock' => $stock,
                'main_image' => $newMainImage ?: null,
                'is_featured' => $isFeatured,
                'is_best_seller' => $isBestSeller,
                'is_active' => $isActive,
            ]
        );
        $savedId = (int)Database::connection()->lastInsertId();
        set_flash('success', admin_t('product_created'));
    }

    $galleryImages = save_multiple_uploaded_files('gallery_images', UPLOAD_PRODUCTS_DIR);
    if ($galleryImages) {
        $sort = 1;
        foreach ($galleryImages as $imageName) {
            Database::query(
                'INSERT INTO product_images (product_id, image_path, sort_order) VALUES (:product_id, :image_path, :sort_order)',
                [
                    'product_id' => $savedId,
                    'image_path' => $imageName,
                    'sort_order' => $sort++,
                ]
            );
        }
    }

    redirect('admin/product_form.php?id=' . $savedId);
}

$categories = Database::query('SELECT id, name_en, name_ar FROM categories WHERE is_active = 1 ORDER BY sort_order ASC')->fetchAll();
$gallery = [];
if ($id > 0) {
    $gallery = Database::query('SELECT id, image_path FROM product_images WHERE product_id = :id ORDER BY sort_order ASC, id ASC', ['id' => $id])->fetchAll();
}

require __DIR__ . '/includes/header.php';
?>
<div class="stack">
    <div class="admin-panel">
        <h3><?= e($pageTitle) ?></h3>
        <form method="post" enctype="multipart/form-data" class="form-grid">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int)($product['id'] ?? 0) ?>">
            <div class="form-grid two">
                <div>
                    <label><?= e(admin_t('category')) ?></label>
                    <select name="category_id" required>
                        <option value=""><?= e(admin_t('select')) ?></option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>" <?= (int)($product['category_id'] ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>>
                                <?= e($cat['name_en']) ?> / <?= e($cat['name_ar']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label><?= e(admin_t('slug')) ?></label>
                    <input type="text" name="slug" value="<?= e($product['slug'] ?? '') ?>">
                </div>
                <div>
                    <label><?= e(admin_t('name_en')) ?></label>
                    <input type="text" name="name_en" value="<?= e($product['name_en'] ?? '') ?>" required>
                </div>
                <div>
                    <label><?= e(admin_t('name_ar')) ?></label>
                    <input type="text" name="name_ar" value="<?= e($product['name_ar'] ?? '') ?>" required>
                </div>
                <div>
                    <label><?= e(admin_t('short_description_en')) ?></label>
                    <input type="text" name="short_description_en" value="<?= e($product['short_description_en'] ?? '') ?>">
                </div>
                <div>
                    <label><?= e(admin_t('short_description_ar')) ?></label>
                    <input type="text" name="short_description_ar" value="<?= e($product['short_description_ar'] ?? '') ?>">
                </div>
                <div>
                    <label><?= e(admin_t('price')) ?></label>
                    <input type="number" step="0.01" name="price" value="<?= e((string)($product['price'] ?? '')) ?>" required>
                </div>
                <div>
                    <label><?= e(admin_t('old_price')) ?></label>
                    <input type="number" step="0.01" name="old_price" value="<?= e((string)($product['old_price'] ?? '')) ?>">
                </div>
                <div>
                    <label><?= e(admin_t('stock')) ?></label>
                    <input type="number" name="stock" value="<?= e((string)($product['stock'] ?? '0')) ?>">
                </div>
                <div>
                    <label><?= e(admin_t('main_image')) ?></label>
                    <input type="file" name="main_image" accept="image/*">
                </div>
            </div>

            <div class="form-grid two">
                <div>
                    <label><?= e(admin_t('description_en')) ?></label>
                    <textarea name="description_en"><?= e($product['description_en'] ?? '') ?></textarea>
                </div>
                <div>
                    <label><?= e(admin_t('description_ar')) ?></label>
                    <textarea name="description_ar"><?= e($product['description_ar'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-grid two">
                <label><input type="checkbox" name="is_featured" <?= (int)($product['is_featured'] ?? 0) === 1 ? 'checked' : '' ?>> <?= e(admin_t('featured')) ?></label>
                <label><input type="checkbox" name="is_best_seller" <?= (int)($product['is_best_seller'] ?? 0) === 1 ? 'checked' : '' ?>> <?= e(admin_t('best_seller')) ?></label>
                <label><input type="checkbox" name="is_active" <?= !isset($product['is_active']) || (int)$product['is_active'] === 1 ? 'checked' : '' ?>> <?= e(admin_t('active')) ?></label>
            </div>

            <div>
                <label><?= e(admin_t('gallery_images')) ?></label>
                <input type="file" name="gallery_images[]" accept="image/*" multiple>
            </div>

            <?php if (!empty($product['main_image'])): ?>
                <div>
                    <p><?= e(admin_t('current_main_image')) ?>:</p>
                    <img src="<?= e(abs_upload_url('products', $product['main_image'])) ?>" alt="" width="120" style="border-radius:8px;">
                </div>
            <?php endif; ?>

            <?php if ($gallery): ?>
                <div>
                    <p><?= e(admin_t('gallery')) ?>:</p>
                    <div style="display:flex;gap:.6rem;flex-wrap:wrap;">
                        <?php foreach ($gallery as $img): ?>
                            <div style="position:relative;">
                                <img src="<?= e(abs_upload_url('products', $img['image_path'])) ?>" width="90" height="90" style="object-fit:cover;border-radius:8px;" alt="">
                                <form method="post" style="position:absolute;top:4px;right:4px;" onsubmit="return confirm('Remove this image?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="remove_image">
                                    <input type="hidden" name="product_id" value="<?= (int)$id ?>">
                                    <input type="hidden" name="remove_image_id" value="<?= (int)$img['id'] ?>">
                                    <button class="btn btn-danger" style="padding:.2rem .4rem;" type="submit">x</button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div>
                <button class="btn btn-primary" type="submit"><?= e($product ? admin_t('update') : admin_t('create')) ?></button>
                <a class="btn btn-outline" href="<?= e(url('admin/products.php')) ?>"><?= e(admin_t('back')) ?></a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

