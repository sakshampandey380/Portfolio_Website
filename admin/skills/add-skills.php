<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

if (is_post()) {
    execute_query(
        'INSERT INTO skills (skill_name, skill_level) VALUES (?, ?)',
        'ss',
        [request_value('skill_name'), request_value('skill_level')]
    );
    set_flash('success', 'Skill added.');
    redirect_to('admin/skills/manage-skills.php');
}

$activeAdminPage = 'admin/skills/manage-skills.php';
$pageTitle = 'Add Skill';
require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-form-card">
    <p class="admin-eyebrow">Add skill</p>
    <h2>Add a capability to your portfolio</h2>
    <form method="post">
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="skill_name">Skill name</label>
                <input id="skill_name" name="skill_name" type="text" required>
            </div>
            <div class="admin-field">
                <label for="skill_level">Skill level</label>
                <input id="skill_level" name="skill_level" type="text" placeholder="Advanced" required>
            </div>
        </div>
        <button class="button button--dark" type="submit">Save skill</button>
    </form>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
