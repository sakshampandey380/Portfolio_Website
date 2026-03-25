<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$itemId = (int) ($_GET['id'] ?? 0);
$item = get_ai_item($itemId);

if (!$item) {
    set_flash('error', 'AI item not found.');
    redirect_to('admin/ai/manage-ai.php');
}

$activeAdminPage = 'admin/ai/manage-ai.php';
$pageTitle = 'Edit AI';
require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-form-card">
    <p class="admin-eyebrow">Edit AI item</p>
    <h2><?= e($item['title']) ?></h2>
    <form method="post" action="<?= e(base_url('admin/ai/update-ai.php?id=' . $itemId)) ?>">
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="title">Title</label>
                <input id="title" name="title" type="text" value="<?= e($item['title']) ?>" required>
            </div>
            <div class="admin-field">
                <label for="category">Category</label>
                <input id="category" name="category" type="text" value="<?= e($item['category']) ?>">
            </div>
        </div>
        <div class="admin-field">
            <label for="link">Link</label>
            <input id="link" name="link" type="url" value="<?= e($item['link']) ?>">
        </div>
        <div class="admin-field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="7" required><?= e($item['description']) ?></textarea>
        </div>
        <button class="button button--dark" type="submit">Update AI item</button>
    </form>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
