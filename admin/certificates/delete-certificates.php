<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$certificateId = (int) ($_GET['id'] ?? 0);
$certificate = get_certificate($certificateId);

if ($certificate) {
    delete_uploaded_file($certificate['image']);
    execute_query('DELETE FROM certificates WHERE id = ?', 'i', [$certificateId]);
    set_flash('success', 'Certificate deleted.');
}

redirect_to('admin/certificates/manage-certificates.php');
