<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$skillId = (int) ($_GET['id'] ?? 0);
execute_query('DELETE FROM skills WHERE id = ?', 'i', [$skillId]);
set_flash('success', 'Skill deleted.');
redirect_to('admin/skills/manage-skills.php');
