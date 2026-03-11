<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$pageTitle = t('products');
$categories = Database::query('SELECT id, name_en, name_ar FROM categories WHERE is_active = 1 ORDER BY sort_order ASC, id DESC')->fetchAll();

$categoryId = (int)($_GET['category'] ?? 0);
$minPrice = trim((string)($_GET['min_price'] ?? ''));
$maxPrice = trim((string)($_GET['max_price'] ?? ''));
$search = trim((string)($_GET['search'] ?? ''));
$offersOnly = (int)($_GET['offers'] ?? 0) === 1;
$sort = trim((string)($_GET['sort'] ?? 'latest'));

$allowedSort = [
    'latest' => 'p.created_at DESC',
    'price_asc' => 'p.price ASC',
    'price_desc' => 'p.price DESC',
    'best_selling' => 'p.sold_count DESC, p.id DESC',
];
$sortSql = $allowedSort[$sort] ?? $allowedSort['latest'];

$where = ['p.is_active = 1'];
$params = [];

if ($categoryId > 0) {
    $where[] = 'p.category_id = ?';
    $params[] = $categoryId;
}

if ($minPrice !== '' && is_numeric($minPrice)) {
    $where[] = 'p.price >= ?';
    $params[] = (float)$minPrice;
}

if ($maxPrice !== '' && is_numeric($maxPrice)) {
    $where[] = 'p.price <= ?';
    $params[] = (float)$maxPrice;
}

if ($offersOnly) {
    $where[] = 'p.old_price > p.price AND p.old_price > 0';
}

if ($search !== '') {
    $where[] = '(p.name_en LIKE ? OR p.name_ar LIKE ? OR p.short_description_en LIKE ? OR p.short_description_ar LIKE ?)';
    $keyword = '%' . $search . '%';
    array_push($params, $keyword, $keyword, $keyword, $keyword);
}

$whereSql = implode(' AND ', $where);
$total = (int)Database::query(
    "SELECT COUNT(*) AS cnt FROM products p WHERE $whereSql",
    $params
)->fetch()['cnt'];

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = ITEMS_PER_PAGE;
$offset = ($page - 1) * $perPage;
$totalPages = (int)max(1, ceil($total / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$sql = "SELECT p.*, c.name_en AS category_name_en, c.name_ar AS category_name_ar
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE $whereSql
        ORDER BY $sortSql
        LIMIT ? OFFSET ?";

$stmt = Database::connection()->prepare($sql);
$index = 1;
foreach ($params as $param) {
    $stmt->bindValue($index, $param);
    $index++;
}
$stmt->bindValue($index++, $perPage, PDO::PARAM_INT);
$stmt->bindValue($index, $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();

$from = $total > 0 ? $offset + 1 : 0;
$to = min($offset + $perPage, $total);

require __DIR__ . '/templates/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2><?= e(t('products')) ?></h2>
            <p><?= e(t('showing')) ?> <?= (int)$from ?> <?= e(t('to')) ?> <?= (int)$to ?> <?= e(t('of')) ?> <?= (int)$total ?></p>
        </div>
        <?php if ($search !== ''): ?>
            <p><?= e(t('search_results_for')) ?>: <strong><?= e($search) ?></strong></p>
        <?php endif; ?>
    </div>
    <div class="container page-grid">
        <aside class="panel">
            <h3><?= e(t('filters')) ?></h3>
            <form method="get" class="filter-form form-grid">
                <div>
                    <label><?= e(t('categories')) ?></label>
                    <select name="category">
                        <option value="0">--</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>" <?= $categoryId === (int)$cat['id'] ? 'selected' : '' ?>>
                                <?= e(locale_field($cat, 'name')) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label><?= e(t('min_price')) ?></label>
                    <input type="number" step="0.01" name="min_price" value="<?= e($minPrice) ?>">
                </div>
                <div>
                    <label><?= e(t('max_price')) ?></label>
                    <input type="number" step="0.01" name="max_price" value="<?= e($maxPrice) ?>">
                </div>
                <div>
                    <label><?= e(t('sort_by')) ?></label>
                    <select name="sort">
                        <option value="latest" <?= $sort === 'latest' ? 'selected' : '' ?>><?= e(t('latest')) ?></option>
                        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>><?= e(t('price_low_high')) ?></option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>><?= e(t('price_high_low')) ?></option>
                        <option value="best_selling" <?= $sort === 'best_selling' ? 'selected' : '' ?>><?= e(t('best_selling_sort')) ?></option>
                    </select>
                </div>
                <div>
                    <label><?= e(t('search')) ?></label>
                    <input type="text" name="search" value="<?= e($search) ?>">
                </div>
                <label>
                    <input type="checkbox" name="offers" value="1" <?= $offersOnly ? 'checked' : '' ?>>
                    <?= e(t('offers_only')) ?>
                </label>
                <div class="cart-actions">
                    <button class="btn btn-primary" type="submit"><?= e(t('apply_filters')) ?></button>
                    <a class="btn btn-outline" href="<?= e(url('products.php')) ?>"><?= e(t('clear')) ?></a>
                </div>
            </form>
        </aside>
        <div>
            <?php if (!$products): ?>
                <div class="panel"><?= e(t('no_products')) ?></div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <?php require __DIR__ . '/templates/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                            <a class="<?= $p === $page ? 'active' : '' ?>" href="<?= e(current_url_with(['page' => $p])) ?>"><?= (int)$p ?></a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>
