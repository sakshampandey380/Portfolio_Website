<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$projectId = (int) ($_GET['id'] ?? 0);
$project = get_project($projectId);

if (!$project) {
    set_flash('error', 'Project not found.');
    redirect_to('admin/projects/manage-projects.php');
}

$activeAdminPage = 'admin/projects/manage-projects.php';
$pageTitle = 'View Project';
require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-form-card">
    <div class="admin-panel-bar">
        <div>
            <p class="admin-eyebrow">Project details</p>
            <h2><?= e($project['title']) ?></h2>
        </div>
        <a class="button button--light" href="<?= e(base_url('admin/projects/edit-projects.php?id=' . $projectId)) ?>">Edit</a>
    </div>
    <div class="admin-media-preview">
        <img src="<?= e(base_url($project['image'] ?: 'uploads/projects/project-placeholder.svg')) ?>" alt="<?= e($project['title']) ?>">
    </div>
    <p><?= e($project['description']) ?></p>
    <div class="admin-meta">
        <span><strong>Tech:</strong> <?= e($project['technologies']) ?></span>
        <span><strong>Created:</strong> <?= e(format_date($project['created_at'])) ?></span>
    </div>
    <div class="admin-actions" style="margin-top: 18px;">
        <?php if (!empty($project['project_link'])): ?>
            <a class="button button--light" href="<?= e($project['project_link']) ?>" target="_blank" rel="noreferrer">Open project</a>
        <?php endif; ?>
        <?php if (!empty($project['github_link'])): ?>
            <a class="button button--dark" href="<?= e($project['github_link']) ?>" target="_blank" rel="noreferrer">Open GitHub</a>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
