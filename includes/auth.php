<?php
declare(strict_types=1);

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $user = Database::query(
        'SELECT id, full_name, email, phone, created_at FROM users WHERE id = :id LIMIT 1',
        ['id' => (int)$_SESSION['user_id']]
    )->fetch();

    return $user ?: null;
}

function current_admin(): ?array
{
    if (empty($_SESSION['admin_id'])) {
        return null;
    }

    $admin = Database::query(
        'SELECT id, username, full_name FROM admins WHERE id = :id LIMIT 1',
        ['id' => (int)$_SESSION['admin_id']]
    )->fetch();

    return $admin ?: null;
}

function user_is_logged_in(): bool
{
    return current_user() !== null;
}

function admin_is_logged_in(): bool
{
    return current_admin() !== null;
}

function require_user_login(): void
{
    if (!user_is_logged_in()) {
        set_flash('error', 'Please login first.');
        redirect('login.php');
    }
}

function require_admin_login(): void
{
    if (!admin_is_logged_in()) {
        redirect('admin/login.php');
    }
}

function login_user(string $email, string $password): bool
{
    $user = Database::query(
        'SELECT id, password_hash FROM users WHERE email = :email LIMIT 1',
        ['email' => strtolower(trim($email))]
    )->fetch();

    if (!$user) {
        return false;
    }

    if (!password_matches_and_upgrade('users', (int)$user['id'], $user['password_hash'], $password)) {
        return false;
    }

    $_SESSION['user_id'] = (int)$user['id'];
    sync_cart_from_database((int)$user['id']);
    return true;
}

function logout_user(): void
{
    unset($_SESSION['user_id']);
}

function login_admin(string $username, string $password): bool
{
    $admin = Database::query(
        'SELECT id, password_hash FROM admins WHERE username = :username LIMIT 1',
        ['username' => trim($username)]
    )->fetch();

    if (!$admin || !password_matches_and_upgrade('admins', (int)$admin['id'], $admin['password_hash'], $password)) {
        return false;
    }

    $_SESSION['admin_id'] = (int)$admin['id'];
    return true;
}

function logout_admin(): void
{
    unset($_SESSION['admin_id']);
}

function password_matches_and_upgrade(string $table, int $id, string $stored, string $input): bool
{
    if (!in_array($table, ['users', 'admins'], true)) {
        return false;
    }

    $info = password_get_info($stored);
    if (($info['algo'] ?? null) !== null && (int)$info['algo'] !== 0) {
        return password_verify($input, $stored);
    }

    if (!hash_equals($stored, $input)) {
        return false;
    }

    Database::query(
        "UPDATE {$table} SET password_hash = :hash WHERE id = :id",
        [
            'hash' => password_hash($input, PASSWORD_DEFAULT),
            'id' => $id,
        ]
    );
    return true;
}
