<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$pageTitle = t('checkout');
$items = cart_items();
if (!$items) {
    set_flash('warning', t('empty_checkout'));
    redirect('cart.php');
}

$user = current_user();
$subtotal = cart_subtotal();
$vodafoneNumber = get_setting('vodafone_cash_number', '01012345678');

if (is_post()) {
    if (!verify_csrf()) {
        set_flash('error', 'Invalid request token.');
        redirect('checkout.php');
    }

    $fullName = trim((string)($_POST['full_name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));
    $city = trim((string)($_POST['city'] ?? ''));
    $notes = trim((string)($_POST['order_notes'] ?? ''));
    $paymentMethod = trim((string)($_POST['payment_method'] ?? 'cod'));
    $senderPhone = trim((string)($_POST['sender_phone'] ?? ''));
    $transactionRef = trim((string)($_POST['transaction_ref'] ?? ''));

    $errors = [];
    if ($fullName === '') $errors[] = 'Full name is required.';
    if ($phone === '') $errors[] = 'Phone is required.';
    if ($address === '') $errors[] = 'Address is required.';
    if ($city === '') $errors[] = 'City is required.';
    if (!in_array($paymentMethod, ['vodafone_cash', 'cod'], true)) $errors[] = 'Invalid payment method.';

    if ($paymentMethod === 'vodafone_cash') {
        if ($senderPhone === '') $errors[] = 'Sender phone is required for Vodafone Cash.';
        if ($transactionRef === '') $errors[] = 'Transaction reference is required for Vodafone Cash.';
    }

    foreach ($items as $item) {
        $stock = (int)$item['product']['stock'];
        if ($item['qty'] > $stock) {
            $errors[] = 'Some product quantities exceed available stock.';
            break;
        }
    }

    if ($errors) {
        foreach ($errors as $error) {
            set_flash('error', $error);
        }
        redirect('checkout.php');
    }

    $conn = Database::connection();
    $orderNumber = 'ORD-' . date('YmdHis') . '-' . random_int(1000, 9999);
    // Use a safe default that works across schema variants.
    $paymentStatus = 'pending';

    try {
        $conn->beginTransaction();

        $orderStmt = $conn->prepare(
            'INSERT INTO orders
             (order_number, user_id, full_name, phone, address, city, order_notes, payment_method, payment_status, status, subtotal, total, currency, vodafone_sender_phone, vodafone_reference)
             VALUES
             (:order_number, :user_id, :full_name, :phone, :address, :city, :order_notes, :payment_method, :payment_status, :status, :subtotal, :total, :currency, :vodafone_sender_phone, :vodafone_reference)'
        );

        $orderStmt->execute([
            'order_number' => $orderNumber,
            'user_id' => $user['id'] ?? null,
            'full_name' => $fullName,
            'phone' => $phone,
            'address' => $address,
            'city' => $city,
            'order_notes' => $notes ?: null,
            'payment_method' => $paymentMethod,
            'payment_status' => $paymentStatus,
            'status' => 'pending',
            'subtotal' => $subtotal,
            'total' => $subtotal,
            'currency' => CURRENCY_CODE,
            'vodafone_sender_phone' => $paymentMethod === 'vodafone_cash' ? $senderPhone : null,
            'vodafone_reference' => $paymentMethod === 'vodafone_cash' ? $transactionRef : null,
        ]);

        $orderId = (int)$conn->lastInsertId();

        $itemStmt = $conn->prepare(
            'INSERT INTO order_items (order_id, product_id, product_name_en, product_name_ar, unit_price, quantity, line_total)
             VALUES (:order_id, :product_id, :product_name_en, :product_name_ar, :unit_price, :quantity, :line_total)'
        );
        $stockStmt = $conn->prepare(
            'UPDATE products
             SET stock = GREATEST(stock - :qty_decrease, 0), sold_count = sold_count + :qty_increase
             WHERE id = :id'
        );

        foreach ($items as $item) {
            $p = $item['product'];
            $qty = (int)$item['qty'];
            $lineTotal = (float)$item['line_total'];

            $itemStmt->execute([
                'order_id' => $orderId,
                'product_id' => (int)$p['id'],
                'product_name_en' => $p['name_en'],
                'product_name_ar' => $p['name_ar'],
                'unit_price' => (float)$p['price'],
                'quantity' => $qty,
                'line_total' => $lineTotal,
            ]);

            $stockStmt->execute([
                'qty_decrease' => $qty,
                'qty_increase' => $qty,
                'id' => (int)$p['id'],
            ]);
        }

        $paymentStmt = $conn->prepare(
            'INSERT INTO payments
             (order_id, method, amount, status, sender_phone, transaction_reference, payment_note)
             VALUES
             (:order_id, :method, :amount, :status, :sender_phone, :transaction_reference, :payment_note)'
        );
        $paymentStmt->execute([
            'order_id' => $orderId,
            'method' => $paymentMethod,
            'amount' => $subtotal,
            'status' => $paymentStatus,
            'sender_phone' => $paymentMethod === 'vodafone_cash' ? $senderPhone : null,
            'transaction_reference' => $paymentMethod === 'vodafone_cash' ? $transactionRef : null,
            'payment_note' => $paymentMethod === 'vodafone_cash'
                ? 'Transfer sent to ' . $vodafoneNumber
                : 'Cash will be collected on delivery.',
        ]);

        $conn->commit();
        cart_clear();

        set_flash('success', t('order_success') . ' ' . t('order_number') . ': ' . $orderNumber);
        redirect('checkout.php?success=' . urlencode($orderNumber));
    } catch (Throwable $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        error_log('Order creation failed: ' . $e->getMessage());
        set_flash('error', 'Unable to create order. Please try again.');
        redirect('checkout.php');
    }
}

require __DIR__ . '/templates/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2><?= e(t('checkout')) ?></h2>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="panel">
                <h3><?= e(t('order_success')) ?></h3>
                <p><?= e(t('order_number')) ?>: <strong><?= e((string)$_GET['success']) ?></strong></p>
                <a class="btn btn-primary" href="<?= e(url('products.php')) ?>"><?= e(t('continue_shopping')) ?></a>
            </div>
        <?php else: ?>
            <p><?= e(t('need_account_checkout')) ?></p>
            <div class="checkout-layout">
                <form method="post" class="panel form-grid">
                    <?= csrf_field() ?>
                    <div class="form-grid two">
                        <div>
                            <label><?= e(t('full_name')) ?></label>
                            <input type="text" name="full_name" value="<?= e(old('full_name', $user['full_name'] ?? '')) ?>" required>
                        </div>
                        <div>
                            <label><?= e(t('phone')) ?></label>
                            <input type="text" name="phone" value="<?= e(old('phone', $user['phone'] ?? '')) ?>" placeholder="<?= e(t('phone_hint')) ?>" required>
                        </div>
                    </div>
                    <div>
                        <label><?= e(t('address')) ?></label>
                        <input type="text" name="address" value="<?= e(old('address', $user['address'] ?? '')) ?>" placeholder="<?= e(t('address_hint')) ?>" required>
                    </div>
                    <div>
                        <label><?= e(t('city')) ?></label>
                        <input type="text" name="city" value="<?= e(old('city', $user['city'] ?? '')) ?>" placeholder="<?= e(t('city_hint')) ?>" required>
                    </div>
                    <div>
                        <label><?= e(t('order_notes')) ?></label>
                        <textarea name="order_notes" placeholder="<?= e(t('notes_hint')) ?>"><?= e(old('order_notes')) ?></textarea>
                    </div>
                    <div>
                        <label><?= e(t('payment_method')) ?></label>
                        <label><input type="radio" name="payment_method" value="vodafone_cash" <?= old('payment_method', 'cod') === 'vodafone_cash' ? 'checked' : '' ?>> <?= e(t('vodafone_cash')) ?></label>
                        <label><input type="radio" name="payment_method" value="cod" <?= old('payment_method', 'cod') === 'cod' ? 'checked' : '' ?>> <?= e(t('cash_on_delivery')) ?></label>
                    </div>
                    <div class="panel" data-vodafone-fields style="display:none;">
                        <p><strong><?= e(t('vodafone_number')) ?>:</strong> <?= e($vodafoneNumber) ?></p>
                        <div>
                            <label><?= e(t('sender_phone')) ?></label>
                            <input type="text" name="sender_phone" value="<?= e(old('sender_phone')) ?>">
                        </div>
                        <div>
                            <label><?= e(t('transaction_ref')) ?></label>
                            <input type="text" name="transaction_ref" value="<?= e(old('transaction_ref')) ?>">
                        </div>
                    </div>
                    <button class="btn btn-primary" type="submit"><?= e(t('confirm_order')) ?></button>
                </form>

                <aside class="summary-card">
                    <h3><?= e(t('order_summary')) ?></h3>
                    <?php foreach ($items as $item): ?>
                        <div style="display:flex;justify-content:space-between;gap:.7rem;margin-bottom:.5rem;">
                            <span><?= e(locale_field($item['product'], 'name')) ?> x <?= (int)$item['qty'] ?></span>
                            <strong><?= e(money((float)$item['line_total'])) ?></strong>
                        </div>
                    <?php endforeach; ?>
                    <hr>
                    <p><?= e(t('subtotal')) ?>: <strong><?= e(money($subtotal)) ?></strong></p>
                    <p><?= e(t('order_total')) ?>: <strong><?= e(money($subtotal)) ?></strong></p>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>
