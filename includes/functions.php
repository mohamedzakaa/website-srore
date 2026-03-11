<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    $base = APP_BASE_URL === '/' ? '' : APP_BASE_URL;
    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }
    return $base . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function redirect(string $path): void
{
    header('Location: ' . (str_starts_with($path, 'http') ? $path : url($path)));
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function old(string $key, string $fallback = ''): string
{
    return isset($_POST[$key]) ? trim((string)$_POST[$key]) : $fallback;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function pull_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

function money(float $value): string
{
    return number_format($value, 2) . ' ' . CURRENCY_SYMBOL;
}

function slugify(string $text): string
{
    $text = trim($text);
    if ($text === '') {
        return '';
    }

    $text = preg_replace('/[^\p{L}\p{N}\s-]/u', '', $text) ?? '';
    $text = preg_replace('/[\s-]+/u', '-', $text) ?? '';
    return strtolower(trim($text, '-'));
}

function current_url_with(array $changes = []): string
{
    $params = $_GET;
    foreach ($changes as $k => $v) {
        if ($v === null || $v === '') {
            unset($params[$k]);
        } else {
            $params[$k] = $v;
        }
    }

    $query = http_build_query($params);
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/';
    return $path . ($query ? '?' . $query : '');
}

function language_switch_url(string $targetLang): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/';
    $params = $_GET;
    $params['lang'] = $targetLang;
    return $uri . '?' . http_build_query($params);
}

function load_settings(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $cache = [];
    $rows = Database::query('SELECT setting_key, setting_value FROM settings')->fetchAll();
    foreach ($rows as $row) {
        $cache[$row['setting_key']] = $row['setting_value'];
    }
    return $cache;
}

function get_setting(string $key, string $default = ''): string
{
    $settings = load_settings();
    return $settings[$key] ?? $default;
}

function set_setting(string $key, string $value): void
{
    Database::query(
        'INSERT INTO settings (setting_key, setting_value) VALUES (:k, :v)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
        ['k' => $key, 'v' => $value]
    );
}

function ensure_upload_dir(string $dir): void
{
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

function save_uploaded_file(string $fieldName, string $targetDir, array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp']): ?string
{
    if (!isset($_FILES[$fieldName]) || (int)$_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $original = (string)$_FILES[$fieldName]['name'];
    $tmpPath = (string)$_FILES[$fieldName]['tmp_name'];
    $size = (int)$_FILES[$fieldName]['size'];

    if ($size <= 0 || $size > 5 * 1024 * 1024) {
        return null;
    }

    $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    if (!in_array($extension, $allowedExtensions, true)) {
        return null;
    }

    $mime = mime_content_type($tmpPath) ?: '';
    if (!str_starts_with($mime, 'image/')) {
        return null;
    }

    ensure_upload_dir($targetDir);
    $newName = bin2hex(random_bytes(8)) . '.' . $extension;
    $destination = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $newName;

    if (!move_uploaded_file($tmpPath, $destination)) {
        return null;
    }

    return $newName;
}

function save_multiple_uploaded_files(string $fieldName, string $targetDir): array
{
    if (!isset($_FILES[$fieldName]) || !is_array($_FILES[$fieldName]['name'])) {
        return [];
    }

    $saved = [];
    $total = count($_FILES[$fieldName]['name']);
    for ($i = 0; $i < $total; $i++) {
        if ((int)$_FILES[$fieldName]['error'][$i] !== UPLOAD_ERR_OK) {
            continue;
        }

        $tmp = $_FILES[$fieldName]['tmp_name'][$i];
        $name = $_FILES[$fieldName]['name'][$i];
        $size = (int)$_FILES[$fieldName]['size'][$i];
        $ext = strtolower(pathinfo((string)$name, PATHINFO_EXTENSION));

        if ($size <= 0 || $size > 5 * 1024 * 1024) {
            continue;
        }
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            continue;
        }
        $mime = mime_content_type((string)$tmp) ?: '';
        if (!str_starts_with($mime, 'image/')) {
            continue;
        }

        ensure_upload_dir($targetDir);
        $newName = bin2hex(random_bytes(8)) . '.' . $ext;
        $destination = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $newName;
        if (move_uploaded_file((string)$tmp, $destination)) {
            $saved[] = $newName;
        }
    }

    return $saved;
}

function abs_upload_url(string $folder, ?string $fileName): string
{
    if (!$fileName) {
        return asset('images/placeholder.svg');
    }
    return url('uploads/' . trim($folder, '/\\') . '/' . ltrim($fileName, '/\\'));
}

function smart_link(?string $path): string
{
    $path = trim((string)$path);
    if ($path === '') {
        return '#';
    }
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '#')) {
        return $path;
    }
    return url($path);
}
