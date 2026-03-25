<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/function.php';

$admin = current_admin() ?? get_admin_account();
$pageTitle = $pageTitle ?? 'Admin Panel';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= e(base_url('assets/css/admin.css')) ?>">
</head>
<body>
<div class="admin-shell">
    <div class="admin-layout">
