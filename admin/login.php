<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/function.php';

app_bootstrap();
$portfolio = get_portfolio_info();

if (admin_logged_in()) {
    redirect_to('admin/dashboard.php');
}

$error = '';

if (is_post()) {
    $username = request_value('username');
    $password = request_value('password');
    $admin = fetch_one('SELECT * FROM admin WHERE username = ? OR email = ? LIMIT 1', 'ss', [$username, $username]);

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = (int) $admin['id'];
        set_flash('success', 'Welcome back. Your portfolio admin is ready.');
        redirect_to('admin/dashboard.php');
    }

    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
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
            <h1>Sign in</h1>
            <p>Manage your portfolio content.</p>
            <div class="auth-feature-list">
                <div class="auth-feature-card">
                    <strong>Projects</strong>
                    <span>Add and edit projects.</span>
                </div>
                <div class="auth-feature-card">
                    <strong>Profile</strong>
                    <span>Update profile details.</span>
                </div>
                <div class="auth-feature-card">
                    <strong>Messages</strong>
                    <span>Check contact messages.</span>
                </div>
            </div>
        </section>

        <section class="auth-card auth-card--wide">
            <p class="admin-eyebrow">Welcome back</p>
            <h1>Login</h1>
            <p>Use your username or email.</p>
            <?php if ($error !== ''): ?>
                <div class="admin-alert admin-alert--error"><?= e($error) ?></div>
            <?php endif; ?>
            <?php if ($flash = get_flash()): ?>
                <div class="admin-alert admin-alert--<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="admin-field">
                    <label for="username">Username or email</label>
                    <input id="username" name="username" type="text" placeholder="Enter username or email">
                </div>
                <div class="admin-field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Enter password">
                </div>
                <button class="button button--dark" type="submit">Login</button>
            </form>
            <div class="auth-switch">
                <span>Need to create a new admin account?</span>
                <a href="<?= e(base_url('admin/register.php')) ?>">Open sign-up</a>
            </div>
        </section>
    </div>
</div>
</body>
</html>
