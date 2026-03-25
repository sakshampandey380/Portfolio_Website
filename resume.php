<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/function.php';

$portfolio = get_portfolio_info();
$resumeLink = trim((string) ($portfolio['resume_link'] ?? ''));

$pageTitle = ($portfolio['site_title'] ?? 'Portfolio') . ' | Resume';
$activePage = 'resume';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="page-hero page-hero--compact">
        <div class="container">
            <div class="resume-card reveal">
                <p class="eyebrow">Resume</p>
                <h1>Resume</h1>
                <?php if ($resumeLink !== ''): ?>
                    <div class="button-row">
                        <a class="button button--primary" href="<?= e(resolved_url($resumeLink)) ?>" target="_blank" rel="noreferrer">Open</a>
                    </div>
                <?php else: ?>
                    <p>No resume added.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/fotter.php'; ?>
