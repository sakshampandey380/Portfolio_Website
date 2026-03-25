<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$activeAdminPage = 'admin/messages/manage-messages.php';
$pageTitle = 'Manage Messages';
$messages = get_messages();

require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-table-wrap">
    <div class="admin-panel-bar">
        <div>
            <p class="admin-eyebrow">Inbox</p>
            <h2>Messages from your website visitors</h2>
        </div>
    </div>
    <?php if ($messages): ?>
        <table class="admin-table">
            <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($messages as $message): ?>
                <tr>
                    <td><?= e($message['name']) ?></td>
                    <td><?= e($message['email']) ?></td>
                    <td><?= e(truncate_text($message['message'], 70)) ?></td>
                    <td><?= e(format_date($message['created_at'])) ?></td>
                    <td>
                        <div class="admin-actions">
                            <a class="button button--light" href="<?= e(base_url('admin/messages/view-messages.php?id=' . (int) $message['id'])) ?>">View</a>
                            <a class="button button--danger" href="<?= e(base_url('admin/messages/delete-messages.php?id=' . (int) $message['id'])) ?>" data-confirm="Delete this message?">Delete</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="admin-empty">No messages yet. When someone uses the contact form, they will appear here.</div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
