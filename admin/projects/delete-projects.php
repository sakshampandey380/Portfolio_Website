<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$projectId = (int) ($_GET['id'] ?? 0);
$project = get_project($projectId);

if ($project) {
    delete_uploaded_file($project['image']);
    execute_query('DELETE FROM projects WHERE id = ?', 'i', [$projectId]);
    set_flash('success', 'Project deleted.');
}

redirect_to('admin/projects/manage-projects.php');
