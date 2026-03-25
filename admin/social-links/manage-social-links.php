<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$activeAdminPage = 'admin/social-links/manage-social-links.php';
$pageTitle = 'Manage Social Links';
$links = get_social_links();

require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-table-wrap">
    <div class="admin-panel-bar">
        <div>
            <p class="admin-eyebrow">Social links</p>
            <h2>Manage contact destinations</h2>
        </div>
        <a class="button button--dark" href="<?= e(base_url('admin/social-links/add-social-links.php')) ?>">Add link</a>
    </div>
    <?php if ($links): ?>
        <table class="admin-table">
            <thead>
            <tr>
                <th>Platform</th>
                <th>URL</th>
                <th>Icon text</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($links as $link): ?>
                <tr>
                    <td><?= e($link['platform']) ?></td>
                    <td><?= e($link['url']) ?></td>
                    <td><?= e($link['icon']) ?></td>
                    <td>
                        <div class="admin-actions">
                            <a class="button button--light" href="<?= e(base_url('admin/social-links/edit-social-links.php?id=' . (int) $link['id'])) ?>">Edit</a>
                            <a class="button button--danger" href="<?= e(base_url('admin/social-links/delete-social-links.php?id=' . (int) $link['id'])) ?>" data-confirm="Delete this social link?">Delete</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="admin-empty">No social links added yet.</div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
