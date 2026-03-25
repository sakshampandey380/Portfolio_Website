<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

if (!is_post()) {
    redirect_to('admin/profile/edit-profile.php');
}

$adminProfile = current_admin() ?? get_admin_account();
$username = request_value('username');
$name = request_value('name');
$email = request_value('email');
$profileImage = upload_file('profile_image', 'uploads/profile', request_value('current_profile_image'));
$password = request_value('password');

if ($password !== '') {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    execute_query(
        'UPDATE admin SET username = ?, name = ?, email = ?, profile_image = ?, password = ? WHERE id = ?',
        'sssssi',
        [$username, $name, $email, (string) $profileImage, $passwordHash, (int) $adminProfile['id']]
    );
} else {
    execute_query(
        'UPDATE admin SET username = ?, name = ?, email = ?, profile_image = ? WHERE id = ?',
        'ssssi',
        [$username, $name, $email, (string) $profileImage, (int) $adminProfile['id']]
    );
}

set_flash('success', 'Admin profile updated.');
redirect_to('admin/profile/edit-profile.php');
