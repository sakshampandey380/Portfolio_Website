<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth-check.php';

$activeAdminPage = 'admin/dashboard.php';
$pageTitle = 'Dashboard';

$portfolio = get_portfolio_info();
$stats = [
    'Projects' => fetch_one('SELECT COUNT(*) AS total FROM projects')['total'] ?? 0,
    'Skills' => fetch_one('SELECT COUNT(*) AS total FROM skills')['total'] ?? 0,
    'Certificates' => fetch_one('SELECT COUNT(*) AS total FROM certificates')['total'] ?? 0,
    'Messages' => fetch_one('SELECT COUNT(*) AS total FROM contact_messages')['total'] ?? 0,
];
$recentProjects = get_projects(4);
$recentMessages = array_slice(get_messages(), 0, 5);

require __DIR__ . '/includes/admin-header.php';
require __DIR__ . '/includes/admin-sidebar.php';
?>
<section class="admin-stat-grid">
    <?php foreach ($stats as $label => $value): ?>
        <article class="admin-card">
            <p class="admin-eyebrow"><?= e($label) ?></p>
            <h2><?= e((string) $value) ?></h2>
        </article>
    <?php endforeach; ?>
</section>

<section class="admin-grid admin-grid--two">
    <article class="admin-form-card">
        <div class="admin-panel-bar">
            <div>
                <p class="admin-eyebrow">Portfolio</p>
                <h2><?= e($portfolio['site_title']) ?></h2>
            </div>
            <a class="button button--light" href="<?= e(base_url('admin/portfolio/edit-portfolio.php')) ?>">Edit</a>
        </div>
        <?php if (!empty($portfolio['tagline'])): ?>
            <p><?= e($portfolio['tagline']) ?></p>
        <?php endif; ?>
        <div class="admin-media-preview">
            <img src="<?= e(base_url($portfolio['profile_image'] ?: 'uploads/profile/default-profile.svg')) ?>" alt="Portfolio image">
        </div>
    </article>

    <article class="admin-form-card">
        <div class="admin-panel-bar">
            <div>
                <p class="admin-eyebrow">Actions</p>
                <h2>Quick links</h2>
            </div>
        </div>
        <div class="admin-grid">
            <a class="button button--light" href="<?= e(base_url('admin/ai/add-ai.php')) ?>">Add AI item</a>
            <a class="button button--light" href="<?= e(base_url('admin/projects/add-projects.php')) ?>">Add project</a>
            <a class="button button--light" href="<?= e(base_url('admin/certificates/add-certificates.php')) ?>">Add certificate</a>
            <a class="button button--light" href="<?= e(base_url('admin/skills/add-skills.php')) ?>">Add skill</a>
            <a class="button button--dark" href="<?= e(base_url('index.php')) ?>" target="_blank" rel="noreferrer">Preview website</a>
        </div>
    </article>
</section>

<section class="admin-grid admin-grid--two" style="margin-top: 24px;">
    <article class="admin-table-wrap">
        <div class="admin-panel-bar">
            <div>
                <p class="admin-eyebrow">Recent projects</p>
                <h2>Projects</h2>
            </div>
            <a class="button button--light" href="<?= e(base_url('admin/projects/manage-projects.php')) ?>">Manage</a>
        </div>
        <?php if ($recentProjects): ?>
            <table class="admin-table">
                <thead>
                <tr>
                    <th>Title</th>
                    <th>Stack</th>
                    <th>Date</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($recentProjects as $project): ?>
                    <tr>
                        <td><?= e($project['title']) ?></td>
                        <td><?= e($project['technologies']) ?></td>
                        <td><?= e(format_date($project['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="admin-empty">No projects.</div>
        <?php endif; ?>
    </article>

    <article class="admin-table-wrap">
        <div class="admin-panel-bar">
            <div>
                <p class="admin-eyebrow">Messages</p>
                <h2>Inbox</h2>
            </div>
            <a class="button button--light" href="<?= e(base_url('admin/messages/manage-messages.php')) ?>">View all</a>
        </div>
        <?php if ($recentMessages): ?>
            <table class="admin-table">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($recentMessages as $message): ?>
                    <tr>
                        <td><?= e($message['name']) ?></td>
                        <td><?= e($message['email']) ?></td>
                        <td><?= e(truncate_text($message['message'], 60)) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="admin-empty">No messages.</div>
        <?php endif; ?>
    </article>
</section>
<?php require __DIR__ . '/includes/admin-fotter.php'; ?>
