<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$linkId = (int) ($_GET['id'] ?? 0);
$link = get_social_link($linkId);

if (!$link) {
    set_flash('error', 'Social link not found.');
    redirect_to('admin/social-links/manage-social-links.php');
}

$activeAdminPage = 'admin/social-links/manage-social-links.php';
$pageTitle = 'Edit Social Link';
require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-form-card">
    <p class="admin-eyebrow">Edit social link</p>
    <h2><?= e($link['platform']) ?></h2>
    <form method="post" action="<?= e(base_url('admin/social-links/update-social-links.php?id=' . $linkId)) ?>">
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="platform">Platform</label>
                <input id="platform" name="platform" type="text" value="<?= e($link['platform']) ?>" required>
            </div>
            <div class="admin-field">
                <label for="icon">Icon text</label>
                <input id="icon" name="icon" type="text" value="<?= e($link['icon']) ?>">
            </div>
        </div>
        <div class="admin-field">
            <label for="url">URL</label>
            <input id="url" name="url" type="text" value="<?= e($link['url']) ?>" required>
        </div>
        <button class="button button--dark" type="submit">Update link</button>
    </form>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
