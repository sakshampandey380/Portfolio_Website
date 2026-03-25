<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$itemId = (int) ($_GET['id'] ?? 0);
execute_query('DELETE FROM ai_items WHERE id = ?', 'i', [$itemId]);
set_flash('success', 'AI item deleted.');
redirect_to('admin/ai/manage-ai.php');
