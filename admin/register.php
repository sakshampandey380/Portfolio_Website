<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/function.php';

app_bootstrap();
$portfolio = get_portfolio_info();

$isLoggedIn = admin_logged_in();
$error = '';

if (is_post()) {
    $name = request_value('name');
    $username = request_value('username');
    $email = request_value('email');
    $password = request_value('password');
    $confirmPassword = request_value('confirm_password');
    $profileImage = upload_file('profile_image', 'uploads/profile', 'uploads/profile/default-profile.svg');

    if ($name === '' || $username === '' || $email === '' || $password === '' || $confirmPassword === '') {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Password and confirm password do not match.';
    } elseif (fetch_one('SELECT id FROM admin WHERE username = ? LIMIT 1', 's', [$username])) {
        $error = 'That username is already in use.';
    } elseif (fetch_one('SELECT id FROM admin WHERE email = ? LIMIT 1', 's', [$email])) {
        $error = 'That email is already in use.';
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        execute_query(
            'INSERT INTO admin (username, password, name, email, profile_image) VALUES (?, ?, ?, ?, ?)',
            'sssss',
            [$username, $passwordHash, $name, $email, (string) $profileImage]
        );

        $createdAdmin = fetch_one('SELECT * FROM admin WHERE username = ? LIMIT 1', 's', [$username]);

        if ($createdAdmin && !$isLoggedIn) {
            $_SESSION['admin_id'] = (int) $createdAdmin['id'];
            set_flash('success', 'Your admin account has been created successfully.');
            redirect_to('admin/dashboard.php');
        }

        set_flash('success', 'New admin account created successfully.');
        redirect_to('admin/login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign Up</title>
    <link rel="stylesheet" href="<?= e(base_url('assets/css/admin.css')) ?>">
</head>
<body>
<div class="auth-shell">
    <div class="auth-layout">
        <section class="auth-showcase">
            <a class="auth-brand" href="<?= e(base_url('index.php')) ?>">
                <?php if (!empty($portfolio['logo_image'])): ?>
                    <span class="auth-brand__image">
                        <img src="<?= e(base_url($portfolio['logo_image'])) ?>" alt="<?= e($portfolio['site_title'] ?? 'Logo') ?>">
                    </span>
                <?php else: ?>
                    <span class="admin-brand__dot"></span>
                <?php endif; ?>
                <span><?= e($portfolio['site_title'] ?? 'Portfolio') ?></span>
            </a>
            <p class="admin-eyebrow">Admin</p>
            <h1>Sign up</h1>
            <p>Create an admin account.</p>
            <div class="auth-feature-list">
                <div class="auth-feature-card">
                    <strong>Name</strong>
                    <span>Add your name.</span>
                </div>
                <div class="auth-feature-card">
                    <strong>Login</strong>
                    <span>Create username and password.</span>
                </div>
                <div class="auth-feature-card">
                    <strong>Image</strong>
                    <span>Upload a profile image.</span>
                </div>
            </div>
        </section>

        <section class="auth-card auth-card--wide">
            <p class="admin-eyebrow">Admin Sign Up</p>
            <h1>Create account</h1>
            <p>Fill the form and save.</p>

            <?php if ($error !== ''): ?>
                <div class="admin-alert admin-alert--error"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                <div class="admin-grid admin-grid--two">
                    <div class="admin-field">
                        <label for="name">Full name</label>
                        <input id="name" name="name" type="text" value="<?= e(request_value('name')) ?>" required>
                    </div>
                    <div class="admin-field">
                        <label for="username">Username</label>
                        <input id="username" name="username" type="text" value="<?= e(request_value('username')) ?>" required>
                    </div>
                </div>
                <div class="admin-grid admin-grid--two">
                    <div class="admin-field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="<?= e(request_value('email')) ?>" required>
                    </div>
                    <div class="admin-field">
                        <label for="profile_image">Profile image</label>
                        <input id="profile_image" name="profile_image" type="file" accept="image/*">
                    </div>
                </div>
                <div class="admin-grid admin-grid--two">
                    <div class="admin-field">
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" required>
                    </div>
                    <div class="admin-field">
                        <label for="confirm_password">Confirm password</label>
                        <input id="confirm_password" name="confirm_password" type="password" required>
                    </div>
                </div>
                <button class="button button--dark" type="submit">Create account</button>
            </form>

            <div class="auth-switch">
                <span>Already have an admin account?</span>
                <a href="<?= e(base_url('admin/login.php')) ?>">Sign in here</a>
            </div>
            <?php if ($isLoggedIn): ?>
                <div class="auth-action-row">
                    <a class="button button--light" href="<?= e(base_url('admin/dashboard.php')) ?>">Back to dashboard</a>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>
</body>
</html>
