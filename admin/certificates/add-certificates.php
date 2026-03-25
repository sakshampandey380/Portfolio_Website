<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

if (is_post()) {
    $title = request_value('title');
    $issuer = request_value('issuer');
    $certificateLink = request_value('certificate_link');
    $image = upload_file('image', 'uploads/certificates', 'uploads/certificates/certificate-placeholder.svg');

    execute_query(
        'INSERT INTO certificates (title, issuer, certificate_link, image) VALUES (?, ?, ?, ?)',
        'ssss',
        [$title, $issuer, $certificateLink, (string) $image]
    );

    set_flash('success', 'Certificate added.');
    redirect_to('admin/certificates/manage-certificates.php');
}

$activeAdminPage = 'admin/certificates/manage-certificates.php';
$pageTitle = 'Add Certificate';
require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-form-card">
    <p class="admin-eyebrow">Add certificate</p>
    <h2>Add a new certificate</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="title">Title</label>
                <input id="title" name="title" type="text" required>
            </div>
            <div class="admin-field">
                <label for="issuer">Issuer</label>
                <input id="issuer" name="issuer" type="text" required>
            </div>
        </div>
        <div class="admin-field">
            <label for="certificate_link">Certificate link</label>
            <input id="certificate_link" name="certificate_link" type="url" placeholder="https://example.com/certificate">
        </div>
        <div class="admin-field">
            <label for="image">Certificate image</label>
            <input id="image" name="image" type="file" accept="image/*">
        </div>
        <button class="button button--dark" type="submit">Save certificate</button>
    </form>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
