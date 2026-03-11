<?php
declare(strict_types=1);

function cart_state(): array
{
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    return $_SESSION['cart'];
}

function cart_count(): int
{
    return array_sum(cart_state());
}

function cart_add(int $productId, int $qty = 1): void
{
    if ($productId <= 0 || $qty <= 0) {
        return;
    }

    $cart = cart_state();
    $cart[$productId] = ($cart[$productId] ?? 0) + $qty;
    $_SESSION['cart'] = $cart;
    sync_cart_to_database_if_user();
}

function cart_update(int $productId, int $qty): void
{
    $cart = cart_state();
    if ($qty <= 0) {
        unset($cart[$productId]);
    } else {
        $cart[$productId] = $qty;
    }
    $_SESSION['cart'] = $cart;
    sync_cart_to_database_if_user();
}

function cart_remove(int $productId): void
{
    $cart = cart_state();
    unset($cart[$productId]);
    $_SESSION['cart'] = $cart;
    sync_cart_to_database_if_user();
}

function cart_clear(): void
{
    $_SESSION['cart'] = [];
    sync_cart_to_database_if_user(true);
}

function cart_items(): array
{
    $cart = cart_state();
    if (empty($cart)) {
        return [];
    }

    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = Database::connection()->prepare(
        "SELECT p.*, c.name_en AS category_name_en, c.name_ar AS category_name_ar
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         WHERE p.id IN ($placeholders)"
    );
    $stmt->execute(array_map('intval', $ids));
    $products = $stmt->fetchAll();

    $items = [];
    foreach ($products as $product) {
        $pid = (int)$product['id'];
        $qty = (int)($cart[$pid] ?? 0);
        if ($qty <= 0) {
            continue;
        }
        $price = (float)$product['price'];
        $lineTotal = $price * $qty;
        $items[] = [
            'product' => $product,
            'qty' => $qty,
            'line_total' => $lineTotal,
        ];
    }

    return $items;
}

function cart_subtotal(): float
{
    $total = 0.0;
    foreach (cart_items() as $item) {
        $total += (float)$item['line_total'];
    }
    return $total;
}

function sync_cart_to_database_if_user(bool $forceClear = false): void
{
    if (empty($_SESSION['user_id'])) {
        return;
    }
    $userId = (int)$_SESSION['user_id'];
    Database::query('DELETE FROM cart WHERE user_id = :uid', ['uid' => $userId]);

    if ($forceClear) {
        return;
    }

    $cart = cart_state();
    foreach ($cart as $productId => $qty) {
        if ($qty <= 0) {
            continue;
        }
        Database::query(
            'INSERT INTO cart (user_id, product_id, quantity) VALUES (:uid, :pid, :qty)',
            ['uid' => $userId, 'pid' => (int)$productId, 'qty' => (int)$qty]
        );
    }
}

function sync_cart_from_database(int $userId): void
{
    $sessionCart = cart_state();
    $rows = Database::query(
        'SELECT product_id, quantity FROM cart WHERE user_id = :uid',
        ['uid' => $userId]
    )->fetchAll();

    $dbCart = [];
    foreach ($rows as $row) {
        $dbCart[(int)$row['product_id']] = (int)$row['quantity'];
    }

    foreach ($sessionCart as $pid => $qty) {
        $dbCart[(int)$pid] = ($dbCart[(int)$pid] ?? 0) + (int)$qty;
    }

    $_SESSION['cart'] = $dbCart;
    sync_cart_to_database_if_user();
}

