<?php
declare(strict_types=1);

mb_internal_encoding('UTF-8');
date_default_timezone_set('Africa/Cairo');

define('APP_NAME', 'Nile Store');
define('APP_VERSION', '1.0.0');
define('BASE_PATH', realpath(__DIR__ . '/..'));
define('BASE_URL', rtrim((string)($_ENV['APP_BASE_URL'] ?? '/store'), '/'));
define('DEFAULT_LANG', 'en');
define('ITEMS_PER_PAGE', 12);
define('UPLOAD_PRODUCTS_DIR', BASE_PATH . '/uploads/products/');
define('UPLOAD_SLIDERS_DIR', BASE_PATH . '/uploads/sliders/');
define('UPLOAD_BANNERS_DIR', BASE_PATH . '/uploads/banners/');
define('CURRENCY_CODE', 'EGP');
define('CURRENCY_SYMBOL', 'EGP');

if (BASE_URL === '') {
    define('APP_BASE_URL', '/');
} else {
    define('APP_BASE_URL', BASE_URL);
}

