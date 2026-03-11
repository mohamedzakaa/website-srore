<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

logout_user();
set_flash('success', 'Logged out successfully.');
redirect('index.php');

