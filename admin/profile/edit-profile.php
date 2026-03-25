<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$activeAdminPage = 'admin/profile/edit-profile.php';
$pageTitle = 'Edit Profile';
$adminProfile = current_admin() ?? get_admin_account();

require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-form-card">
    <div class="admin-panel-bar">
        <div>
            <p class="admin-eyebrow">Admin profile</p>
            <h2>Update your account, password, and personal details.</h2>
        </div>
    </div>
    <form method="post" action="<?= e(base_url('admin/profile/update-profile.php')) ?>" enctype="multipart/form-data">
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="name">Name</label>
                <input id="name" name="name" type="text" value="<?= e($adminProfile['name']) ?>">
            </div>
            <div class="admin-field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="<?= e($adminProfile['email']) ?>">
            </div>
        </div>
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="<?= e($adminProfile['username']) ?>">
            </div>
            <div class="admin-field">
                <label for="password">New password</label>
                <input id="password" name="password" type="password" placeholder="Leave blank to keep current password">
            </div>
        </div>
        <div class="admin-field">
            <label for="profile_image">Profile image</label>
            <input id="profile_image" name="profile_image" type="file" accept="image/*">
            <input type="hidden" name="current_profile_image" value="<?= e($adminProfile['profile_image']) ?>">
        </div>
        <div class="admin-media-preview">
            <img src="<?= e(base_url(($adminProfile['profile_image'] ?? '') ?: 'uploads/profile/default-profile.svg')) ?>" alt="Admin image">
        </div>
        <button class="button button--dark" type="submit">Save profile</button>
    </form>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
