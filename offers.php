<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$pageTitle = t('offers');
$products = Database::query(
    'SELECT * FROM products
     WHERE is_active = 1 AND old_price > price AND old_price > 0
     ORDER BY updated_at DESC
     LIMIT 60'
)->fetchAll();

require __DIR__ . '/templates/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2><?= e(t('discounted_products')) ?></h2>
            <a class="btn btn-outline btn-sm" href="<?= e(url('products.php?offers=1')) ?>"><?= e(t('view_details')) ?></a>
        </div>
        <?php if (!$products): ?>
            <div class="panel"><?= e(t('no_products')) ?></div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <?php require __DIR__ . '/templates/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>

