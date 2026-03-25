<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$messageId = (int) ($_GET['id'] ?? 0);
execute_query('DELETE FROM contact_messages WHERE id = ?', 'i', [$messageId]);
set_flash('success', 'Message deleted.');
redirect_to('admin/messages/manage-messages.php');
