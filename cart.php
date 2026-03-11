<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

if (is_post()) {
    if (!verify_csrf()) {
        set_flash('error', 'Invalid request token.');
        redirect('cart.php');
    }

    if (isset($_POST['remove_product_id'])) {
        $removeId = (int)$_POST['remove_product_id'];
        if ($removeId > 0) {
            cart_remove($removeId);
            set_flash('success', t('remove') . ' ✓');
        }
        redirect('cart.php');
    }

    $action = trim((string)($_POST['action'] ?? ''));
    if ($action === 'add') {
        $productId = (int)($_POST['product_id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        $product = Database::query('SELECT id, stock, is_active FROM products WHERE id = :id LIMIT 1', ['id' => $productId])->fetch();
        if ($product && (int)$product['is_active'] === 1) {
            $stock = (int)$product['stock'];
            if ($stock <= 0) {
                set_flash('error', 'Product is out of stock.');
                redirect('cart.php');
            }
            if ($stock < $qty) {
                set_flash('warning', 'Quantity adjusted to available stock.');
                $qty = $stock;
            }
            if ($qty > 0) {
                cart_add($productId, $qty);
                set_flash('success', t('add_to_cart') . ' ✓');
            }
        }

        $redirectBack = trim((string)($_SERVER['HTTP_REFERER'] ?? ''));
        if ($redirectBack !== '' && str_contains($redirectBack, APP_BASE_URL)) {
            header('Location: ' . $redirectBack);
            exit;
        }
        redirect('cart.php');
    }

    if ($action === 'update') {
        $qtyMap = $_POST['qty'] ?? [];
        if (is_array($qtyMap)) {
            foreach ($qtyMap as $pid => $qty) {
                cart_update((int)$pid, max(0, (int)$qty));
            }
        }
        set_flash('success', t('update_cart') . ' ✓');
        redirect('cart.php');
    }

    if ($action === 'clear') {
        cart_clear();
        set_flash('success', 'Cart cleared.');
        redirect('cart.php');
    }
}

$pageTitle = t('cart');
$items = cart_items();
$subtotal = cart_subtotal();

require __DIR__ . '/templates/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2><?= e(t('cart')) ?></h2>
        </div>

        <?php if (!$items): ?>
            <div class="panel">
                <p><?= e(t('empty_cart')) ?></p>
                <a class="btn btn-primary" href="<?= e(url('products.php')) ?>"><?= e(t('continue_shopping')) ?></a>
            </div>
        <?php else: ?>
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="update">
                <table class="cart-table">
                    <thead>
                    <tr>
                        <th><?= e(t('product')) ?></th>
                        <th><?= e(t('price')) ?></th>
                        <th><?= e(t('quantity')) ?></th>
                        <th><?= e(t('subtotal')) ?></th>
                        <th><?= e(t('actions')) ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <?php
                        $product = $item['product'];
                        $pid = (int)$product['id'];
                        ?>
                        <tr>
                            <td>
                                <div style="display:flex;gap:.7rem;align-items:center;">
                                    <img src="<?= e(abs_upload_url('products', $product['main_image'])) ?>" alt="" width="66" height="66" style="border-radius:8px;object-fit:contain;background:#f8fbff;padding:4px;">
                                    <div>
                                        <a href="<?= e(url('product.php?id=' . $pid)) ?>"><?= e(locale_field($product, 'name')) ?></a>
                                    </div>
                                </div>
                            </td>
                            <td><?= e(money((float)$product['price'])) ?></td>
                            <td><input type="number" name="qty[<?= $pid ?>]" min="0" value="<?= (int)$item['qty'] ?>"></td>
                            <td><?= e(money((float)$item['line_total'])) ?></td>
                            <td>
                                <button class="btn btn-outline btn-sm" type="submit" name="remove_product_id" value="<?= $pid ?>"><?= e(t('remove')) ?></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="cart-actions">
                    <button class="btn btn-primary" type="submit"><?= e(t('update_cart')) ?></button>
                    <a class="btn btn-outline" href="<?= e(url('products.php')) ?>"><?= e(t('continue_shopping')) ?></a>
                    <a class="btn btn-primary" href="<?= e(url('checkout.php')) ?>"><?= e(t('proceed_checkout')) ?></a>
                </div>
            </form>
            <div class="summary-card" style="margin-top:1rem;">
                <h3><?= e(t('order_summary')) ?></h3>
                <p><?= e(t('subtotal')) ?>: <strong><?= e(money($subtotal)) ?></strong></p>
                <p><?= e(t('total')) ?>: <strong><?= e(money($subtotal)) ?></strong></p>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>
