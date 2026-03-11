<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$pageTitle = t('categories');
$categories = Database::query(
    'SELECT c.*,
            (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1) AS product_count
     FROM categories c
     WHERE c.is_active = 1
     ORDER BY c.sort_order ASC, c.id DESC'
)->fetchAll();

require __DIR__ . '/templates/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2><?= e(t('categories')) ?></h2>
        </div>
        <div class="category-grid">
            <?php foreach ($categories as $cat): ?>
                <a class="category-card" href="<?= e(url('products.php?category=' . (int)$cat['id'])) ?>">
                    <div class="category-icon"><?= e(mb_substr(locale_field($cat, 'name'), 0, 1)) ?></div>
                    <h3><?= e(locale_field($cat, 'name')) ?></h3>
                    <p><?= e(locale_field($cat, 'description')) ?></p>
                    <small><?= (int)$cat['product_count'] ?> <?= e(t('products')) ?></small>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>

