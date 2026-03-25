<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$messageId = (int) ($_GET['id'] ?? 0);
$message = get_message($messageId);

if (!$message) {
    set_flash('error', 'Message not found.');
    redirect_to('admin/messages/manage-messages.php');
}

$activeAdminPage = 'admin/messages/manage-messages.php';
$pageTitle = 'View Message';
require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-form-card">
    <div class="admin-panel-bar">
        <div>
            <p class="admin-eyebrow">Message details</p>
            <h2><?= e($message['name']) ?></h2>
        </div>
        <a class="button button--danger" href="<?= e(base_url('admin/messages/delete-messages.php?id=' . $messageId)) ?>" data-confirm="Delete this message?">Delete</a>
    </div>
    <div class="admin-meta">
        <span><strong>Email:</strong> <?= e($message['email']) ?></span>
        <span><strong>Received:</strong> <?= e(format_date($message['created_at'], 'M d, Y h:i A')) ?></span>
    </div>
    <div class="admin-card" style="margin-top: 18px;">
        <p><?= nl2br(e($message['message'])) ?></p>
    </div>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
