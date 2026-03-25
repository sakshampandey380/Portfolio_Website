<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

if (is_post()) {
    $title = request_value('title');
    $description = request_value('description');
    $projectLink = request_value('project_link');
    $githubLink = request_value('github_link');
    $technologies = request_value('technologies');
    $image = upload_file('image', 'uploads/projects', 'uploads/projects/project-placeholder.svg');

    execute_query(
        'INSERT INTO projects (title, description, image, project_link, github_link, technologies) VALUES (?, ?, ?, ?, ?, ?)',
        'ssssss',
        [$title, $description, (string) $image, $projectLink, $githubLink, $technologies]
    );

    set_flash('success', 'Project added successfully.');
    redirect_to('admin/projects/manage-projects.php');
}

$activeAdminPage = 'admin/projects/manage-projects.php';
$pageTitle = 'Add Project';
require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-form-card">
    <p class="admin-eyebrow">Add project</p>
    <h2>Create a new showcase item</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="title">Title</label>
                <input id="title" name="title" type="text" required>
            </div>
            <div class="admin-field">
                <label for="technologies">Technologies</label>
                <input id="technologies" name="technologies" type="text" placeholder="PHP, MySQL, CSS">
            </div>
        </div>
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="project_link">Project link</label>
                <input id="project_link" name="project_link" type="url" placeholder="https://example.com">
            </div>
            <div class="admin-field">
                <label for="github_link">GitHub link</label>
                <input id="github_link" name="github_link" type="url" placeholder="https://github.com/username/repo">
            </div>
        </div>
        <div class="admin-field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="7" required></textarea>
        </div>
        <div class="admin-field">
            <label for="image">Project image</label>
            <input id="image" name="image" type="file" accept="image/*">
        </div>
        <button class="button button--dark" type="submit">Save project</button>
    </form>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
