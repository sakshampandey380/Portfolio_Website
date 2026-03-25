<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$activeAdminPage = 'admin/ai/manage-ai.php';
$pageTitle = 'Manage AI';
$aiItems = get_ai_items();

require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-table-wrap">
    <div class="admin-panel-bar">
        <div>
            <p class="admin-eyebrow">AI</p>
            <h2>Manage AI items</h2>
        </div>
        <a class="button button--dark" href="<?= e(base_url('admin/ai/add-ai.php')) ?>">Add AI item</a>
    </div>
    <?php if ($aiItems): ?>
        <table class="admin-table">
            <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($aiItems as $item): ?>
                <tr>
                    <td>
                        <strong><?= e($item['title']) ?></strong>
                        <p><?= e(truncate_text($item['description'], 70)) ?></p>
                    </td>
                    <td><?= e($item['category']) ?></td>
                    <td><?= e(format_date($item['created_at'])) ?></td>
                    <td>
                        <div class="admin-actions">
                            <a class="button button--light" href="<?= e(base_url('admin/ai/edit-ai.php?id=' . (int) $item['id'])) ?>">Edit</a>
                            <a class="button button--danger" href="<?= e(base_url('admin/ai/delete-ai.php?id=' . (int) $item['id'])) ?>" data-confirm="Delete this AI item?">Delete</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="admin-empty">No AI items.</div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
