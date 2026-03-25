<?php

$flash = get_flash();
$portfolioBrand = get_portfolio_info();
$adminNav = [
    ['label' => 'Dashboard', 'path' => 'admin/dashboard.php'],
    ['label' => 'Portfolio', 'path' => 'admin/portfolio/edit-portfolio.php'],
    ['label' => 'Profile', 'path' => 'admin/profile/edit-profile.php'],
    ['label' => 'AI', 'path' => 'admin/ai/manage-ai.php'],
    ['label' => 'Projects', 'path' => 'admin/projects/manage-projects.php'],
    ['label' => 'Skills', 'path' => 'admin/skills/manage-skills.php'],
    ['label' => 'Certificates', 'path' => 'admin/certificates/manage-certificates.php'],
    ['label' => 'Social Links', 'path' => 'admin/social-links/manage-social-links.php'],
    ['label' => 'Messages', 'path' => 'admin/messages/manage-messages.php'],
];
?>
<aside class="admin-sidebar">
    <a class="admin-brand" href="<?= e(base_url('admin/dashboard.php')) ?>">
        <?php if (!empty($portfolioBrand['logo_image'])): ?>
            <span class="admin-brand__image">
                <img src="<?= e(base_url($portfolioBrand['logo_image'])) ?>" alt="<?= e($portfolioBrand['site_title'] ?? 'Logo') ?>">
            </span>
        <?php else: ?>
            <span class="admin-brand__dot"></span>
        <?php endif; ?>
        <span><?= e($portfolioBrand['site_title'] ?? 'Portfolio') ?></span>
    </a>
    <div class="admin-profile-card">
        <img src="<?= e(base_url(($admin['profile_image'] ?? '') ?: 'uploads/profile/default-profile.svg')) ?>" alt="Admin profile">
        <div>
            <strong><?= e($admin['name'] ?? 'Admin') ?></strong>
            <p><?= e($admin['email'] ?? 'you@example.com') ?></p>
        </div>
    </div>
    <nav class="admin-nav">
        <?php foreach ($adminNav as $item): ?>
            <a class="<?= isset($activeAdminPage) && $activeAdminPage === $item['path'] ? 'is-active' : '' ?>" href="<?= e(base_url($item['path'])) ?>">
                <?= e($item['label']) ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="admin-sidebar__actions">
        <a class="button button--light" href="<?= e(base_url('index.php')) ?>" target="_blank" rel="noreferrer">View site</a>
        <a class="button button--dark" href="<?= e(base_url('admin/logout.php')) ?>">Logout</a>
    </div>
</aside>
<main class="admin-main">
    <header class="admin-topbar">
        <div>
            <p class="admin-eyebrow">Admin panel</p>
            <h1><?= e($pageTitle) ?></h1>
        </div>
        <a class="button button--light" href="<?= e(base_url('index.php')) ?>" target="_blank" rel="noreferrer">Open portfolio</a>
    </header>
    <?php if ($flash): ?>
        <div class="admin-alert admin-alert--<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>
