<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

if (is_post()) {
    execute_query(
        'INSERT INTO social_links (platform, url, icon) VALUES (?, ?, ?)',
        'sss',
        [request_value('platform'), request_value('url'), request_value('icon')]
    );
    set_flash('success', 'Social link added.');
    redirect_to('admin/social-links/manage-social-links.php');
}

$activeAdminPage = 'admin/social-links/manage-social-links.php';
$pageTitle = 'Add Social Link';
require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-form-card">
    <p class="admin-eyebrow">Add social link</p>
    <h2>Add a new platform</h2>
    <form method="post">
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="platform">Platform</label>
                <input id="platform" name="platform" type="text" placeholder="LinkedIn" required>
            </div>
            <div class="admin-field">
                <label for="icon">Icon text</label>
                <input id="icon" name="icon" type="text" placeholder="in">
            </div>
        </div>
        <div class="admin-field">
            <label for="url">URL</label>
            <input id="url" name="url" type="text" placeholder="https://linkedin.com/in/username" required>
        </div>
        <button class="button button--dark" type="submit">Save social link</button>
    </form>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
