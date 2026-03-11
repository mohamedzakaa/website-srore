<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/i18n_admin.php';

$adminFreePages = ['login.php'];
$currentAdminPage = basename($_SERVER['PHP_SELF'] ?? '');
if (!in_array($currentAdminPage, $adminFreePages, true)) {
    require_admin_login();
}
