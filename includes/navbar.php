<?php

$activePage = $activePage ?? 'home';
$navLinks = [
    'home' => ['label' => 'Home', 'path' => 'index.php'],
    'about' => ['label' => 'About', 'path' => 'about.php'],
    'ai' => ['label' => 'AI', 'path' => 'ai.php'],
    'projects' => ['label' => 'Projects', 'path' => 'projects.php'],
    'certificates' => ['label' => 'Certificates', 'path' => 'certificates.php'],
    'resume' => ['label' => 'Resume', 'path' => 'resume.php'],
];
?>
<header class="site-header" id="top">
    <div class="container nav-wrap">
        <a class="brand-mark" href="<?= e(base_url('index.php')) ?>">
            <?php if (!empty($portfolio['logo_image'])): ?>
                <span class="brand-mark__image">
                    <img src="<?= e(base_url($portfolio['logo_image'])) ?>" alt="<?= e($portfolio['site_title'] ?? 'Logo') ?>">
                </span>
            <?php else: ?>
                <span class="brand-mark__glow"></span>
            <?php endif; ?>
            <span class="brand-mark__title"><?= e($portfolio['site_title'] ?? 'Portfolio') ?></span>
        </a>
        <button class="nav-toggle" type="button" aria-label="Toggle navigation" data-nav-toggle>
            <span></span>
            <span></span>
        </button>
        <nav class="site-nav" data-nav-menu>
            <?php foreach ($navLinks as $key => $link): ?>
                <a class="<?= $activePage === $key ? 'is-active' : '' ?>" href="<?= e(base_url($link['path'])) ?>">
                    <?= e($link['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
