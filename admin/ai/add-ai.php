<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

if (is_post()) {
    execute_query(
        'INSERT INTO ai_items (title, description, category, link) VALUES (?, ?, ?, ?)',
        'ssss',
        [request_value('title'), request_value('description'), request_value('category'), request_value('link')]
    );
    set_flash('success', 'AI item added.');
    redirect_to('admin/ai/manage-ai.php');
}

$activeAdminPage = 'admin/ai/manage-ai.php';
$pageTitle = 'Add AI';
require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-form-card">
    <p class="admin-eyebrow">Add AI item</p>
    <h2>Create a new AI section item</h2>
    <form method="post">
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="title">Title</label>
                <input id="title" name="title" type="text" required>
            </div>
            <div class="admin-field">
                <label for="category">Category</label>
                <input id="category" name="category" type="text" placeholder="Tool, Project, Service">
            </div>
        </div>
        <div class="admin-field">
            <label for="link">Link</label>
            <input id="link" name="link" type="url" placeholder="https://example.com">
        </div>
        <div class="admin-field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="7" required></textarea>
        </div>
        <button class="button button--dark" type="submit">Save AI item</button>
    </form>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
