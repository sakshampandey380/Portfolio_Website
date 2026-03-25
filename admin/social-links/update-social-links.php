<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$linkId = (int) ($_GET['id'] ?? 0);

if (is_post()) {
    execute_query(
        'UPDATE social_links SET platform = ?, url = ?, icon = ? WHERE id = ?',
        'sssi',
        [request_value('platform'), request_value('url'), request_value('icon'), $linkId]
    );
    set_flash('success', 'Social link updated.');
}

redirect_to('admin/social-links/manage-social-links.php');
