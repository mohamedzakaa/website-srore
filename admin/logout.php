<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

logout_admin();
set_flash('success', admin_t('logged_out'));
redirect('admin/login.php');
