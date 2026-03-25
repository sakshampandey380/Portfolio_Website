<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/function.php';

$portfolio = get_portfolio_info();
$skills = get_skills();
$socialLinks = get_social_links();

$pageTitle = ($portfolio['site_title'] ?? 'Portfolio') . ' | About';
$activePage = 'about';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="page-hero page-hero--compact">
        <div class="container split-layout">
            <div class="reveal">
                <p class="eyebrow">About</p>
                <h1>About</h1>
                <?php if (!empty($portfolio['about_text'])): ?>
                    <p><?= e($portfolio['about_text']) ?></p>
                <?php endif; ?>
            </div>
            <div class="profile-card profile-card--small float-card reveal reveal-delay">
                <img src="<?= e(base_url($portfolio['profile_image'] ?: 'uploads/profile/default-profile.svg')) ?>" alt="Profile image">
            </div>
        </div>
    </section>

    <?php if ($skills): ?>
        <section class="section-block">
            <div class="container">
                <div class="glass-card reveal">
                    <p class="eyebrow">Skills</p>
                    <div class="skill-cloud">
                        <?php foreach ($skills as $skill): ?>
                            <div class="skill-pill">
                                <strong><?= e($skill['skill_name']) ?></strong>
                                <span><?= e($skill['skill_level']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($socialLinks): ?>
        <section class="section-block section-block--soft">
            <div class="container">
                <div class="section-heading reveal">
                    <p class="eyebrow">Links</p>
                    <h2>Links</h2>
                </div>
                <div class="social-row social-row--wide reveal">
                    <?php foreach ($socialLinks as $link): ?>
                        <a class="social-pill" href="<?= e($link['url']) ?>" target="_blank" rel="noreferrer">
                            <span><?= e(social_icon_text($link)) ?></span>
                            <?= e($link['platform']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/fotter.php'; ?>
