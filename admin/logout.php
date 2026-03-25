<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/function.php';

unset($_SESSION['admin_id']);
session_regenerate_id(true);
set_flash('info', 'You have been logged out.');
redirect_to('admin/login.php');
