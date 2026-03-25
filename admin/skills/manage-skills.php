<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$activeAdminPage = 'admin/skills/manage-skills.php';
$pageTitle = 'Manage Skills';
$skills = get_skills();

require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-table-wrap">
    <div class="admin-panel-bar">
        <div>
            <p class="admin-eyebrow">Skills</p>
            <h2>Manage your skills section</h2>
        </div>
        <a class="button button--dark" href="<?= e(base_url('admin/skills/add-skills.php')) ?>">Add skill</a>
    </div>
    <?php if ($skills): ?>
        <table class="admin-table">
            <thead>
            <tr>
                <th>Skill</th>
                <th>Level</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($skills as $skill): ?>
                <tr>
                    <td><?= e($skill['skill_name']) ?></td>
                    <td><?= e($skill['skill_level']) ?></td>
                    <td><?= e(format_date($skill['created_at'])) ?></td>
                    <td>
                        <div class="admin-actions">
                            <a class="button button--light" href="<?= e(base_url('admin/skills/edit-skills.php?id=' . (int) $skill['id'])) ?>">Edit</a>
                            <a class="button button--danger" href="<?= e(base_url('admin/skills/delete-skills.php?id=' . (int) $skill['id'])) ?>" data-confirm="Delete this skill?">Delete</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="admin-empty">No skills added yet.</div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
