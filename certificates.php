<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/function.php';

$portfolio = get_portfolio_info();
$certificates = get_certificates();

$pageTitle = ($portfolio['site_title'] ?? 'Portfolio') . ' | Certificates';
$activePage = 'certificates';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="page-hero page-hero--compact">
        <div class="container">
            <div class="section-heading reveal">
                <p class="eyebrow">Certificates</p>
                <h1>Certificates</h1>
            </div>
        </div>
    </section>

    <section class="section-block">
        <div class="container certificate-grid certificate-grid--full">
            <?php foreach ($certificates as $certificate): ?>
                <article class="certificate-card reveal">
                    <img src="<?= e(base_url($certificate['image'] ?: 'uploads/certificates/certificate-placeholder.svg')) ?>" alt="<?= e($certificate['title']) ?>">
                    <div>
                        <p class="eyebrow eyebrow--small"><?= e($certificate['issuer']) ?></p>
                        <h3><?= e($certificate['title']) ?></h3>
                        <p><?= e(format_date($certificate['created_at'])) ?></p>
                        <?php if (!empty($certificate['certificate_link'])): ?>
                            <a class="button button--ghost button--small" href="<?= e($certificate['certificate_link']) ?>" target="_blank" rel="noreferrer">Open</a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/fotter.php'; ?>
