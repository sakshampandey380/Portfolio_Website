<?php

declare(strict_types=1);

require_once __DIR__ . '/function.php';

$portfolio = get_portfolio_info();
$pageTitle = $pageTitle ?? ($portfolio['site_title'] ?? 'Portfolio');
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($portfolio['tagline'] ?? 'Premium portfolio') ?>">
    <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(base_url('assets/css/responsive.css')) ?>">
</head>
<body class="<?= e($bodyClass) ?>">
<div class="site-shell">
