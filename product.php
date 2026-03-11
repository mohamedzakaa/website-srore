<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$productId = (int)($_GET['id'] ?? 0);
if ($productId <= 0) {
    set_flash('error', 'Invalid product.');
    redirect('products.php');
}

$product = Database::query(
    'SELECT p.*, c.id AS category_id, c.name_en AS category_name_en, c.name_ar AS category_name_ar
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.id = :id AND p.is_active = 1
     LIMIT 1',
    ['id' => $productId]
)->fetch();

if (!$product) {
    set_flash('error', 'Product not found.');
    redirect('products.php');
}

if (is_post()) {
    if (!verify_csrf()) {
        set_flash('error', 'Invalid request token.');
        redirect('product.php?id=' . $productId);
    }
    $qty = max(1, (int)($_POST['quantity'] ?? 1));
    if ((int)$product['stock'] < $qty) {
        set_flash('error', 'Requested quantity exceeds stock.');
    } else {
        cart_add($productId, $qty);
        set_flash('success', t('add_to_cart') . ' ✓');
    }
    redirect('product.php?id=' . $productId);
}

$gallery = Database::query(
    'SELECT image_path FROM product_images WHERE product_id = :id ORDER BY sort_order ASC, id ASC',
    ['id' => $productId]
)->fetchAll();

$images = [];
if (!empty($product['main_image'])) {
    $images[] = abs_upload_url('products', $product['main_image']);
}
foreach ($gallery as $row) {
    $images[] = str_contains($row['image_path'], '.svg')
        ? asset('images/placeholder.svg')
        : abs_upload_url('products', $row['image_path']);
}
if (!$images) {
    $images[] = asset('images/placeholder.svg');
}

$related = Database::query(
    'SELECT * FROM products
     WHERE is_active = 1 AND category_id = :cid AND id != :id
     ORDER BY created_at DESC
     LIMIT 4',
    ['cid' => (int)$product['category_id'], 'id' => $productId]
)->fetchAll();

$pageTitle = locale_field($product, 'name');
require __DIR__ . '/templates/header.php';

$price = (float)$product['price'];
$oldPrice = (float)$product['old_price'];
$hasDiscount = $oldPrice > $price && $oldPrice > 0;
?>
<section class="section">
    <div class="container">
        <div class="breadcrumbs">
            <a href="<?= e(url('index.php')) ?>"><?= e(t('home')) ?></a> /
            <a href="<?= e(url('categories.php')) ?>"><?= e(t('categories')) ?></a> /
            <a href="<?= e(url('products.php?category=' . (int)$product['category_id'])) ?>"><?= e(locale_field($product, 'category_name')) ?></a> /
            <span><?= e(locale_field($product, 'name')) ?></span>
        </div>
        <div class="product-details">
            <div>
                <div class="gallery-main">
                    <img src="<?= e($images[0]) ?>" alt="<?= e(locale_field($product, 'name')) ?>" data-gallery-main>
                </div>
                <div class="gallery-thumbs">
                    <?php foreach ($images as $img): ?>
                        <button type="button" data-gallery-thumb="<?= e($img) ?>">
                            <img src="<?= e($img) ?>" alt="thumb">
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="panel">
                <h1><?= e(locale_field($product, 'name')) ?></h1>
                <p><?= e(locale_field($product, 'short_description')) ?></p>
                <div class="price-wrap">
                    <strong><?= e(money($price)) ?></strong>
                    <?php if ($hasDiscount): ?>
                        <span><?= e(money($oldPrice)) ?></span>
                    <?php endif; ?>
                </div>
                <p>
                    <strong><?= e(t('availability')) ?>:</strong>
                    <?php if ((int)$product['stock'] > 0): ?>
                        <span class="status-pill in-stock"><?= e(t('in_stock')) ?></span>
                    <?php else: ?>
                        <span class="status-pill out-stock"><?= e(t('out_of_stock')) ?></span>
                    <?php endif; ?>
                </p>
                <p><strong><?= e(t('category')) ?>:</strong> <?= e(locale_field($product, 'category_name')) ?></p>
                <form method="post" class="form-grid">
                    <?= csrf_field() ?>
                    <div>
                        <label><?= e(t('quantity')) ?></label>
                        <input type="number" name="quantity" min="1" max="<?= (int)max(1, (int)$product['stock']) ?>" value="1">
                    </div>
                    <button class="btn btn-primary" type="submit" <?= (int)$product['stock'] <= 0 ? 'disabled' : '' ?>>
                        <?= e(t('add_to_cart')) ?>
                    </button>
                </form>
                <hr>
                <div>
                    <h3><?= e(t('description')) ?></h3>
                    <p><?= nl2br(e(locale_field($product, 'description'))) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($related): ?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2><?= e(t('related_products')) ?></h2>
        </div>
        <div class="products-grid">
            <?php foreach ($related as $product): ?>
                <?php require __DIR__ . '/templates/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<?php require __DIR__ . '/templates/footer.php'; ?>

