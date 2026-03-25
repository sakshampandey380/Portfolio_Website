<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$certificateId = (int) ($_GET['id'] ?? 0);
$certificate = get_certificate($certificateId);

if (!$certificate || !is_post()) {
    redirect_to('admin/certificates/manage-certificates.php');
}

$title = request_value('title');
$issuer = request_value('issuer');
$certificateLink = request_value('certificate_link');
$image = upload_file('image', 'uploads/certificates', request_value('current_image'));

execute_query(
    'UPDATE certificates SET title = ?, issuer = ?, certificate_link = ?, image = ? WHERE id = ?',
    'ssssi',
    [$title, $issuer, $certificateLink, (string) $image, $certificateId]
);

set_flash('success', 'Certificate updated.');
redirect_to('admin/certificates/manage-certificates.php');
