<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$activeAdminPage = 'admin/certificates/manage-certificates.php';
$pageTitle = 'Manage Certificates';
$certificates = get_certificates();

require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-table-wrap">
    <div class="admin-panel-bar">
        <div>
            <p class="admin-eyebrow">Certificates</p>
            <h2>Manage certificates and learning proof</h2>
        </div>
        <a class="button button--dark" href="<?= e(base_url('admin/certificates/add-certificates.php')) ?>">Add certificate</a>
    </div>
    <?php if ($certificates): ?>
        <table class="admin-table">
            <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Issuer</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($certificates as $certificate): ?>
                <tr>
                    <td><img src="<?= e(base_url($certificate['image'] ?: 'uploads/certificates/certificate-placeholder.svg')) ?>" alt="<?= e($certificate['title']) ?>"></td>
                    <td><?= e($certificate['title']) ?></td>
                    <td><?= e($certificate['issuer']) ?></td>
                    <td><?= e(format_date($certificate['created_at'])) ?></td>
                    <td>
                        <div class="admin-actions">
                            <a class="button button--light" href="<?= e(base_url('admin/certificates/edit-certificates.php?id=' . (int) $certificate['id'])) ?>">Edit</a>
                            <a class="button button--danger" href="<?= e(base_url('admin/certificates/delete-certificates.php?id=' . (int) $certificate['id'])) ?>" data-confirm="Delete this certificate?">Delete</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="admin-empty">No certificates added yet.</div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
