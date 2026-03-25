<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$projectId = (int) ($_GET['id'] ?? 0);
$project = get_project($projectId);

if (!$project || !is_post()) {
    redirect_to('admin/projects/manage-projects.php');
}

$title = request_value('title');
$description = request_value('description');
$projectLink = request_value('project_link');
$githubLink = request_value('github_link');
$technologies = request_value('technologies');
$image = upload_file('image', 'uploads/projects', request_value('current_image'));

execute_query(
    'UPDATE projects SET title = ?, description = ?, image = ?, project_link = ?, github_link = ?, technologies = ? WHERE id = ?',
    'ssssssi',
    [$title, $description, (string) $image, $projectLink, $githubLink, $technologies, $projectId]
);

set_flash('success', 'Project updated successfully.');
redirect_to('admin/projects/manage-projects.php');
