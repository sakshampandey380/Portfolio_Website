<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$activeAdminPage = 'admin/projects/manage-projects.php';
$pageTitle = 'Manage Projects';
$projects = get_projects();

require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-table-wrap">
    <div class="admin-panel-bar">
        <div>
            <p class="admin-eyebrow">Projects</p>
            <h2>Manage your portfolio projects</h2>
        </div>
        <a class="button button--dark" href="<?= e(base_url('admin/projects/add-projects.php')) ?>">Add project</a>
    </div>
    <?php if ($projects): ?>
        <table class="admin-table">
            <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Technologies</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($projects as $project): ?>
                <tr>
                    <td><img src="<?= e(base_url($project['image'] ?: 'uploads/projects/project-placeholder.svg')) ?>" alt="<?= e($project['title']) ?>"></td>
                    <td>
                        <strong><?= e($project['title']) ?></strong>
                        <p><?= e(truncate_text($project['description'], 70)) ?></p>
                    </td>
                    <td><?= e($project['technologies']) ?></td>
                    <td><?= e(format_date($project['created_at'])) ?></td>
                    <td>
                        <div class="admin-actions">
                            <a class="button button--light" href="<?= e(base_url('admin/projects/view-projects.php?id=' . (int) $project['id'])) ?>">View</a>
                            <a class="button button--light" href="<?= e(base_url('admin/projects/edit-projects.php?id=' . (int) $project['id'])) ?>">Edit</a>
                            <a class="button button--danger" href="<?= e(base_url('admin/projects/delete-projects.php?id=' . (int) $project['id'])) ?>" data-confirm="Delete this project?">Delete</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="admin-empty">No projects yet. Add your first project to make the portfolio feel complete.</div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
