<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$itemId = (int) ($_GET['id'] ?? 0);

if (is_post()) {
    execute_query(
        'UPDATE ai_items SET title = ?, description = ?, category = ?, link = ? WHERE id = ?',
        'ssssi',
        [request_value('title'), request_value('description'), request_value('category'), request_value('link'), $itemId]
    );
    set_flash('success', 'AI item updated.');
}

redirect_to('admin/ai/manage-ai.php');
