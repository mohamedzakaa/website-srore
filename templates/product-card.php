<?php
declare(strict_types=1);

$name = locale_field($product, 'name');
$shortDesc = locale_field($product, 'short_description');
$productUrl = url('product.php?id=' . (int)$product['id']);
$image = abs_upload_url('products', $product['main_image']);
$price = (float)$product['price'];
$oldPrice = (float)$product['old_price'];
$hasDiscount = $oldPrice > $price && $oldPrice > 0;
$discountPercent = $hasDiscount ? (int)round((($oldPrice - $price) / $oldPrice) * 100) : 0;
?>
<article class="product-card">
    <a href="<?= e($productUrl) ?>" class="product-image-wrap">
        <?php if ($hasDiscount): ?>
            <span class="discount-badge">-<?= $discountPercent ?>%</span>
        <?php endif; ?>
        <img src="<?= e($image) ?>" alt="<?= e($name) ?>" loading="lazy">
    </a>
    <div class="product-body">
        <h3><a href="<?= e($productUrl) ?>"><?= e($name) ?></a></h3>
        <p class="product-desc"><?= e(mb_strimwidth($shortDesc, 0, 120, '...')) ?></p>
        <div class="price-wrap">
            <strong><?= e(money($price)) ?></strong>
            <?php if ($hasDiscount): ?>
                <span><?= e(money($oldPrice)) ?></span>
            <?php endif; ?>
        </div>
        <div class="product-actions">
            <form method="post" action="<?= e(url('cart.php')) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                <button type="submit" class="btn btn-primary btn-sm"><?= e(t('add_to_cart')) ?></button>
            </form>
            <a href="<?= e($productUrl) ?>" class="btn btn-outline btn-sm"><?= e(t('view_details')) ?></a>
        </div>
    </div>
</article>

