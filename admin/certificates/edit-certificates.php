<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$certificateId = (int) ($_GET['id'] ?? 0);
$certificate = get_certificate($certificateId);

if (!$certificate) {
    set_flash('error', 'Certificate not found.');
    redirect_to('admin/certificates/manage-certificates.php');
}

$activeAdminPage = 'admin/certificates/manage-certificates.php';
$pageTitle = 'Edit Certificate';
require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-form-card">
    <p class="admin-eyebrow">Edit certificate</p>
    <h2><?= e($certificate['title']) ?></h2>
    <form method="post" action="<?= e(base_url('admin/certificates/update-certificates.php?id=' . $certificateId)) ?>" enctype="multipart/form-data">
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="title">Title</label>
                <input id="title" name="title" type="text" value="<?= e($certificate['title']) ?>" required>
            </div>
            <div class="admin-field">
                <label for="issuer">Issuer</label>
                <input id="issuer" name="issuer" type="text" value="<?= e($certificate['issuer']) ?>" required>
            </div>
        </div>
        <div class="admin-field">
            <label for="certificate_link">Certificate link</label>
            <input id="certificate_link" name="certificate_link" type="url" value="<?= e($certificate['certificate_link']) ?>">
        </div>
        <div class="admin-field">
            <label for="image">Certificate image</label>
            <input id="image" name="image" type="file" accept="image/*">
            <input type="hidden" name="current_image" value="<?= e($certificate['image']) ?>">
        </div>
        <div class="admin-media-preview">
            <img src="<?= e(base_url($certificate['image'] ?: 'uploads/certificates/certificate-placeholder.svg')) ?>" alt="<?= e($certificate['title']) ?>">
        </div>
        <button class="button button--dark" type="submit">Update certificate</button>
    </form>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
