<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$pageTitle = admin_t('dashboard');

$counts = [
    'products' => (int)Database::query('SELECT COUNT(*) AS c FROM products')->fetch()['c'],
    'categories' => (int)Database::query('SELECT COUNT(*) AS c FROM categories')->fetch()['c'],
    'orders' => (int)Database::query('SELECT COUNT(*) AS c FROM orders')->fetch()['c'],
    'users' => (int)Database::query('SELECT COUNT(*) AS c FROM users')->fetch()['c'],
];

$latestOrders = Database::query(
    'SELECT id, order_number, full_name, total, status, created_at
     FROM orders
     ORDER BY id DESC
     LIMIT 8'
)->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<div class="stack">
    <div class="admin-grid">
        <div class="admin-card"><h3><?= e(admin_t('products')) ?></h3><strong><?= $counts['products'] ?></strong></div>
        <div class="admin-card"><h3><?= e(admin_t('categories')) ?></h3><strong><?= $counts['categories'] ?></strong></div>
        <div class="admin-card"><h3><?= e(admin_t('orders')) ?></h3><strong><?= $counts['orders'] ?></strong></div>
        <div class="admin-card"><h3><?= e(admin_t('users')) ?></h3><strong><?= $counts['users'] ?></strong></div>
    </div>

    <div class="admin-panel">
        <h3><?= e(admin_t('recent_orders')) ?></h3>
        <table class="admin-table">
            <thead>
            <tr>
                <th>#</th>
                <th><?= e(admin_t('order_number')) ?></th>
                <th><?= e(admin_t('customer')) ?></th>
                <th><?= e(admin_t('total')) ?></th>
                <th><?= e(admin_t('status')) ?></th>
                <th><?= e(admin_t('date')) ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($latestOrders as $order): ?>
                <tr>
                    <td><?= (int)$order['id'] ?></td>
                    <td><?= e($order['order_number']) ?></td>
                    <td><?= e($order['full_name']) ?></td>
                    <td><?= e(money((float)$order['total'])) ?></td>
                    <td><span class="status <?= e($order['status']) ?>"><?= e(admin_status_label($order['status'])) ?></span></td>
                    <td><?= e((string)$order['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
