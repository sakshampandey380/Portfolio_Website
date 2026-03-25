<?php $socialLinks = get_social_links(); ?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <p class="eyebrow">Footer</p>
            <div class="footer-brand">
                <?php if (!empty($portfolio['logo_image'])): ?>
                    <span class="footer-brand__image">
                        <img src="<?= e(base_url($portfolio['logo_image'])) ?>" alt="<?= e($portfolio['site_title'] ?? 'Logo') ?>">
                    </span>
                <?php else: ?>
                    <span class="brand-mark__glow"></span>
                <?php endif; ?>
                <h2><?= e($portfolio['site_title'] ?? 'Portfolio') ?></h2>
            </div>
            <?php if (!empty($portfolio['tagline'])): ?>
                <p><?= e($portfolio['tagline']) ?></p>
            <?php endif; ?>
        </div>
        <?php if ($socialLinks): ?>
            <div>
                <p class="eyebrow">Links</p>
                <div class="social-row">
                    <?php foreach ($socialLinks as $link): ?>
                        <a class="social-pill" href="<?= e($link['url']) ?>" target="_blank" rel="noreferrer">
                            <span><?= e(social_icon_text($link)) ?></span>
                            <?= e($link['platform']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</footer>
</div>
<script src="<?= e(base_url('assets/js/main.js')) ?>"></script>
</body>
</html>
