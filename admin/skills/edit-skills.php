<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$skillId = (int) ($_GET['id'] ?? 0);
$skill = get_skill($skillId);

if (!$skill) {
    set_flash('error', 'Skill not found.');
    redirect_to('admin/skills/manage-skills.php');
}

$activeAdminPage = 'admin/skills/manage-skills.php';
$pageTitle = 'Edit Skill';
require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-form-card">
    <p class="admin-eyebrow">Edit skill</p>
    <h2><?= e($skill['skill_name']) ?></h2>
    <form method="post" action="<?= e(base_url('admin/skills/update-skills.php?id=' . $skillId)) ?>">
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="skill_name">Skill name</label>
                <input id="skill_name" name="skill_name" type="text" value="<?= e($skill['skill_name']) ?>" required>
            </div>
            <div class="admin-field">
                <label for="skill_level">Skill level</label>
                <input id="skill_level" name="skill_level" type="text" value="<?= e($skill['skill_level']) ?>" required>
            </div>
        </div>
        <button class="button button--dark" type="submit">Update skill</button>
    </form>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
