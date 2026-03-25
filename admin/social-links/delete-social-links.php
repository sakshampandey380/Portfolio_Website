<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$linkId = (int) ($_GET['id'] ?? 0);
execute_query('DELETE FROM social_links WHERE id = ?', 'i', [$linkId]);
set_flash('success', 'Social link deleted.');
redirect_to('admin/social-links/manage-social-links.php');
