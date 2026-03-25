<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$skillId = (int) ($_GET['id'] ?? 0);

if (is_post()) {
    execute_query(
        'UPDATE skills SET skill_name = ?, skill_level = ? WHERE id = ?',
        'ssi',
        [request_value('skill_name'), request_value('skill_level'), $skillId]
    );
    set_flash('success', 'Skill updated.');
}

redirect_to('admin/skills/manage-skills.php');
