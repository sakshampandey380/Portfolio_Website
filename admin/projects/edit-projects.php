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
$pageTitle = 'Edit Project';
require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-form-card">
    <p class="admin-eyebrow">Edit project</p>
    <h2><?= e($project['title']) ?></h2>
    <form method="post" action="<?= e(base_url('admin/projects/update-projects.php?id=' . $projectId)) ?>" enctype="multipart/form-data">
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="title">Title</label>
                <input id="title" name="title" type="text" value="<?= e($project['title']) ?>" required>
            </div>
            <div class="admin-field">
                <label for="technologies">Technologies</label>
                <input id="technologies" name="technologies" type="text" value="<?= e($project['technologies']) ?>">
            </div>
        </div>
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="project_link">Project link</label>
                <input id="project_link" name="project_link" type="url" value="<?= e($project['project_link']) ?>">
            </div>
            <div class="admin-field">
                <label for="github_link">GitHub link</label>
                <input id="github_link" name="github_link" type="url" value="<?= e($project['github_link']) ?>">
            </div>
        </div>
        <div class="admin-field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="7" required><?= e($project['description']) ?></textarea>
        </div>
        <div class="admin-field">
            <label for="image">Project image</label>
            <input id="image" name="image" type="file" accept="image/*">
            <input type="hidden" name="current_image" value="<?= e($project['image']) ?>">
        </div>
        <div class="admin-media-preview">
            <img src="<?= e(base_url($project['image'] ?: 'uploads/projects/project-placeholder.svg')) ?>" alt="<?= e($project['title']) ?>">
        </div>
        <button class="button button--dark" type="submit">Update project</button>
    </form>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
