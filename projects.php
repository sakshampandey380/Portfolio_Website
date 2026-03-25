<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/function.php';

$portfolio = get_portfolio_info();
$projects = get_projects();

$pageTitle = ($portfolio['site_title'] ?? 'Portfolio') . ' | Projects';
$activePage = 'projects';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="page-hero page-hero--compact">
        <div class="container">
            <div class="section-heading reveal">
                <p class="eyebrow">Projects</p>
                <h1>Projects</h1>
            </div>
        </div>
    </section>

    <section class="section-block">
        <div class="container project-grid">
            <?php foreach ($projects as $project): ?>
                <article class="project-card reveal">
                    <div class="project-image">
                        <img src="<?= e(base_url($project['image'] ?: 'uploads/projects/project-placeholder.svg')) ?>" alt="<?= e($project['title']) ?>">
                    </div>
                    <div class="project-body">
                        <p class="project-stack"><?= e($project['technologies']) ?></p>
                        <h3><?= e($project['title']) ?></h3>
                        <p><?= e($project['description']) ?></p>
                        <div class="button-row button-row--compact">
                            <?php if (!empty($project['project_link'])): ?>
                                <a class="button button--primary button--small" href="<?= e($project['project_link']) ?>" target="_blank" rel="noreferrer">Visit project</a>
                            <?php endif; ?>
                            <?php if (!empty($project['github_link'])): ?>
                                <a class="button button--ghost button--small" href="<?= e($project['github_link']) ?>" target="_blank" rel="noreferrer">Source code</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/fotter.php'; ?>
