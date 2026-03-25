<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/function.php';

$portfolio = get_portfolio_info();
$aiItems = get_ai_items();

$pageTitle = ($portfolio['site_title'] ?? 'Portfolio') . ' | AI';
$activePage = 'ai';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="page-hero page-hero--compact">
        <div class="container">
            <div class="section-heading reveal">
                <p class="eyebrow">AI</p>
                <h1>AI</h1>
            </div>
        </div>
    </section>

    <section class="section-block">
        <div class="container project-grid">
            <?php if ($aiItems): ?>
                <?php foreach ($aiItems as $item): ?>
                    <article class="project-card reveal">
                        <div class="project-body">
                            <?php if (!empty($item['category'])): ?>
                                <p class="project-stack"><?= e($item['category']) ?></p>
                            <?php endif; ?>
                            <h3><?= e($item['title']) ?></h3>
                            <p><?= e($item['description']) ?></p>
                            <?php if (!empty($item['link'])): ?>
                                <div class="button-row button-row--compact">
                                    <a class="button button--primary button--small" href="<?= e($item['link']) ?>" target="_blank" rel="noreferrer">Open</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="glass-card reveal">
                    <h3>No AI items yet.</h3>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/fotter.php'; ?>
