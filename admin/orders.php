<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$pageTitle = admin_t('orders');
$statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];

if (is_post()) {
    if (!verify_csrf()) {
        set_flash('error', admin_t('invalid_request_token'));
        redirect('admin/orders.php');
    }

    $action = trim((string)($_POST['action'] ?? ''));
    if ($action === 'update_status') {
        $id = (int)($_POST['id'] ?? 0);
        $status = trim((string)($_POST['status'] ?? 'pending'));
        if ($id > 0 && in_array($status, $statuses, true)) {
            Database::query(
                'UPDATE orders SET status = :status WHERE id = :id',
                ['status' => $status, 'id' => $id]
            );
            set_flash('success', admin_t('order_status_updated'));
        }
        redirect('admin/orders.php' . (isset($_GET['view']) ? '?view=' . (int)$_GET['view'] : ''));
    }
}

$filter = trim((string)($_GET['status'] ?? ''));
$params = [];
$where = '';
if ($filter !== '' && in_array($filter, $statuses, true)) {
    $where = 'WHERE status = ?';
    $params[] = $filter;
}

$stmt = Database::connection()->prepare(
    "SELECT * FROM orders $where ORDER BY id DESC"
);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$viewOrder = null;
$viewItems = [];
$viewId = (int)($_GET['view'] ?? 0);
if ($viewId > 0) {
    $viewOrder = Database::query('SELECT * FROM orders WHERE id = :id LIMIT 1', ['id' => $viewId])->fetch();
    if ($viewOrder) {
        $viewItems = Database::query(
            'SELECT * FROM order_items WHERE order_id = :oid ORDER BY id ASC',
            ['oid' => $viewId]
        )->fetchAll();
    }
}

require __DIR__ . '/includes/header.php';
?>
<div class="stack">
    <div class="admin-panel">
        <form method="get" class="form-grid" style="max-width:280px;">
            <label><?= e(admin_t('filter_by_status')) ?></label>
            <select name="status">
                <option value=""><?= e(admin_t('all')) ?></option>
                <?php foreach ($statuses as $s): ?>
                    <option value="<?= e($s) ?>" <?= $filter === $s ? 'selected' : '' ?>><?= e(admin_status_label($s)) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-outline" type="submit"><?= e(admin_t('apply')) ?></button>
        </form>
    </div>

    <div class="admin-panel">
        <h3><?= e(admin_t('orders_list')) ?></h3>
        <table class="admin-table">
            <thead>
            <tr>
                <th><?= e(admin_t('id')) ?></th>
                <th><?= e(admin_t('order_number')) ?></th>
                <th><?= e(admin_t('customer')) ?></th>
                <th><?= e(admin_t('payment')) ?></th>
                <th><?= e(admin_t('total')) ?></th>
                <th><?= e(admin_t('status')) ?></th>
                <th><?= e(admin_t('date')) ?></th>
                <th><?= e(admin_t('actions')) ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><?= (int)$o['id'] ?></td>
                    <td><?= e($o['order_number']) ?></td>
                    <td><?= e($o['full_name']) ?><br><small><?= e($o['phone']) ?></small></td>
                    <td><?= e($o['payment_method']) ?><br><small><?= e($o['payment_status']) ?></small></td>
                    <td><?= e(money((float)$o['total'])) ?></td>
                    <td><span class="status <?= e($o['status']) ?>"><?= e(admin_status_label($o['status'])) ?></span></td>
                    <td><?= e((string)$o['created_at']) ?></td>
                    <td>
                        <form method="post" style="display:flex;gap:.4rem;align-items:center;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
                            <select name="status">
                                <?php foreach ($statuses as $status): ?>
                                    <option value="<?= e($status) ?>" <?= $status === $o['status'] ? 'selected' : '' ?>><?= e(admin_status_label($status)) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-accent" type="submit"><?= e(admin_t('save')) ?></button>
                        </form>
                        <a class="btn btn-outline" href="<?= e(url('admin/orders.php?view=' . (int)$o['id'])) ?>"><?= e(admin_t('view')) ?></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($viewOrder): ?>
        <div class="admin-panel">
            <h3><?= e(admin_t('order_details')) ?>: <?= e($viewOrder['order_number']) ?></h3>
            <p><strong><?= e(admin_t('customer')) ?>:</strong> <?= e($viewOrder['full_name']) ?> - <?= e($viewOrder['phone']) ?></p>
            <p><strong><?= e(admin_t('contact_address')) ?>:</strong> <?= e($viewOrder['address']) ?>, <?= e($viewOrder['city']) ?></p>
            <p><strong><?= e(admin_t('payment')) ?>:</strong> <?= e($viewOrder['payment_method']) ?> (<?= e($viewOrder['payment_status']) ?>)</p>
            <?php if ($viewOrder['payment_method'] === 'vodafone_cash'): ?>
                <p><strong><?= e(t('sender_phone')) ?>:</strong> <?= e($viewOrder['vodafone_sender_phone'] ?? '-') ?></p>
                <p><strong><?= e(t('transaction_ref')) ?>:</strong> <?= e($viewOrder['vodafone_reference'] ?? '-') ?></p>
            <?php endif; ?>
            <table class="admin-table">
                <thead>
                <tr>
                    <th><?= e(admin_t('name_en')) ?></th>
                    <th><?= e(admin_t('name_ar')) ?></th>
                    <th><?= e(admin_t('qty')) ?></th>
                    <th><?= e(admin_t('unit_price')) ?></th>
                    <th><?= e(admin_t('total')) ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($viewItems as $item): ?>
                    <tr>
                        <td><?= e($item['product_name_en']) ?></td>
                        <td><?= e($item['product_name_ar']) ?></td>
                        <td><?= (int)$item['quantity'] ?></td>
                        <td><?= e(money((float)$item['unit_price'])) ?></td>
                        <td><?= e(money((float)$item['line_total'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

