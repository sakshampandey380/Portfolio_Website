<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/function.php';

app_bootstrap();

$portfolio = get_portfolio_info();
$aiItems = get_ai_items(3);
$projects = get_projects(3);
$skills = array_slice(get_skills(), 0, 6);
$certificates = array_slice(get_certificates(), 0, 3);
$socialLinks = get_social_links();
$flashType = 'success';
$contactNotice = '';

if (is_post()) {
    $name = request_value('name');
    $email = request_value('email');
    $message = request_value('message');

    if ($name !== '' && $email !== '' && $message !== '') {
        execute_query(
            'INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)',
            'sss',
            [$name, $email, $message]
        );
        $contactNotice = 'Your message has been sent. I will get back to you soon.';
    } else {
        $flashType = 'error';
        $contactNotice = 'Please fill in your name, email, and message before sending.';
    }
}

$pageTitle = ($portfolio['site_title'] ?? 'Portfolio') . ' | Home';
$activePage = 'home';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="hero-section">
        <div class="container hero-grid">
            <div class="hero-copy reveal">
                <p class="eyebrow">Portfolio</p>
                <h1><?= e($portfolio['site_title']) ?></h1>
                <?php if (!empty($portfolio['tagline'])): ?>
                    <p class="hero-tagline"><?= e($portfolio['tagline']) ?></p>
                <?php endif; ?>
                <?php if (!empty($portfolio['about_text'])): ?>
                    <p class="hero-description"><?= e($portfolio['about_text']) ?></p>
                <?php endif; ?>
                <div class="button-row">
                    <a class="button button--primary" href="#contact">Contact</a>
                    <a class="button button--ghost" href="<?= e(base_url('projects.php')) ?>">Projects</a>
                </div>
                <?php if ($socialLinks): ?>
                    <div class="hero-social">
                        <?php foreach ($socialLinks as $link): ?>
                            <a href="<?= e($link['url']) ?>" target="_blank" rel="noreferrer"><?= e($link['platform']) ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="hero-visual reveal reveal-delay">
                <div class="orb orb--one"></div>
                <div class="orb orb--two"></div>
                <div class="profile-card float-card">
                    <img src="<?= e(base_url($portfolio['profile_image'] ?: 'uploads/profile/default-profile.svg')) ?>" alt="Profile image">
                </div>
            </div>
        </div>
    </section>

    <?php if ($skills): ?>
        <section class="section-block section-block--soft">
            <div class="container split-layout">
                <div class="reveal">
                    <p class="eyebrow">Skills</p>
                    <h2>Skills</h2>
                </div>
                <div class="skill-cloud reveal reveal-delay">
                    <?php foreach ($skills as $skill): ?>
                        <div class="skill-pill">
                            <strong><?= e($skill['skill_name']) ?></strong>
                            <span><?= e($skill['skill_level']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($projects): ?>
        <section class="section-block">
            <div class="container">
                <div class="section-heading reveal">
                    <p class="eyebrow">Projects</p>
                    <h2>Projects</h2>
                </div>
                <div class="project-grid">
                    <?php foreach ($projects as $project): ?>
                        <article class="project-card reveal">
                            <div class="project-image">
                                <img src="<?= e(base_url($project['image'] ?: 'uploads/projects/project-placeholder.svg')) ?>" alt="<?= e($project['title']) ?>">
                            </div>
                            <div class="project-body">
                                <?php if (!empty($project['technologies'])): ?>
                                    <p class="project-stack"><?= e($project['technologies']) ?></p>
                                <?php endif; ?>
                                <h3><?= e($project['title']) ?></h3>
                                <p><?= e(truncate_text($project['description'])) ?></p>
                                <div class="button-row button-row--compact">
                                    <?php if (!empty($project['project_link'])): ?>
                                        <a class="button button--small button--primary" href="<?= e($project['project_link']) ?>" target="_blank" rel="noreferrer">Open</a>
                                    <?php endif; ?>
                                    <?php if (!empty($project['github_link'])): ?>
                                        <a class="button button--small button--ghost" href="<?= e($project['github_link']) ?>" target="_blank" rel="noreferrer">Code</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($aiItems): ?>
        <section class="section-block section-block--soft">
            <div class="container">
                <div class="section-heading reveal">
                    <p class="eyebrow">AI</p>
                    <h2>AI</h2>
                </div>
                <div class="project-grid">
                    <?php foreach ($aiItems as $item): ?>
                        <article class="project-card reveal">
                            <div class="project-body">
                                <?php if (!empty($item['category'])): ?>
                                    <p class="project-stack"><?= e($item['category']) ?></p>
                                <?php endif; ?>
                                <h3><?= e($item['title']) ?></h3>
                                <p><?= e(truncate_text($item['description'])) ?></p>
                                <?php if (!empty($item['link'])): ?>
                                    <div class="button-row button-row--compact">
                                        <a class="button button--small button--primary" href="<?= e($item['link']) ?>" target="_blank" rel="noreferrer">Open</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($certificates): ?>
        <section class="section-block section-block--soft">
            <div class="container">
                <div class="section-heading reveal">
                    <p class="eyebrow">Certificates</p>
                    <h2>Certificates</h2>
                </div>
                <div class="certificate-grid">
                    <?php foreach ($certificates as $certificate): ?>
                        <article class="certificate-card reveal">
                            <img src="<?= e(base_url($certificate['image'] ?: 'uploads/certificates/certificate-placeholder.svg')) ?>" alt="<?= e($certificate['title']) ?>">
                            <div>
                                <?php if (!empty($certificate['issuer'])): ?>
                                    <p class="eyebrow eyebrow--small"><?= e($certificate['issuer']) ?></p>
                                <?php endif; ?>
                                <h3><?= e($certificate['title']) ?></h3>
                                <?php if (!empty($certificate['certificate_link'])): ?>
                                    <a class="text-link" href="<?= e($certificate['certificate_link']) ?>" target="_blank" rel="noreferrer">Open</a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="section-block" id="contact">
        <div class="container contact-grid">
            <div class="reveal">
                <p class="eyebrow">Contact</p>
                <h2>Contact</h2>
            </div>
            <form class="contact-card reveal reveal-delay" method="post" action="<?= e(base_url('index.php#contact')) ?>">
                <?php if ($contactNotice !== ''): ?>
                    <div class="alert alert--<?= e($flashType) ?>"><?= e($contactNotice) ?></div>
                <?php endif; ?>
                <label>
                    <span>Name</span>
                    <input type="text" name="name" placeholder="Your name">
                </label>
                <label>
                    <span>Email</span>
                    <input type="email" name="email" placeholder="Email">
                </label>
                <label>
                    <span>Message</span>
                    <textarea name="message" rows="5" placeholder="Message"></textarea>
                </label>
                <button class="button button--primary" type="submit">Send message</button>
            </form>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/fotter.php'; ?>