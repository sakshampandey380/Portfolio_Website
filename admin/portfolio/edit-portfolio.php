<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

$activeAdminPage = 'admin/portfolio/edit-portfolio.php';
$pageTitle = 'Edit Portfolio';
$portfolio = get_portfolio_info();

require __DIR__ . '/../includes/admin-header.php';
require __DIR__ . '/../includes/admin-sidebar.php';
?>
<section class="admin-form-card">
    <div class="admin-panel-bar">
        <div>
            <p class="admin-eyebrow">Branding</p>
            <h2>Update the site name and logo.</h2>
        </div>
    </div>
    <form method="post" action="<?= e(base_url('admin/portfolio/update-portfolio.php')) ?>" enctype="multipart/form-data">
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="site_title">Site title</label>
                <input id="site_title" name="site_title" type="text" value="<?= e($portfolio['site_title']) ?>">
            </div>
            <div class="admin-field">
                <label for="tagline">Tagline</label>
                <input id="tagline" name="tagline" type="text" value="<?= e($portfolio['tagline']) ?>">
            </div>
        </div>
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="logo_image">Website logo</label>
                <input id="logo_image" name="logo_image" type="file" accept="image/*">
                <small>Upload a logo image for the site header.</small>
            </div>
            <div class="admin-field">
                <label>Remove current logo</label>
                <label class="admin-check">
                    <input name="remove_logo_image" type="checkbox" value="1">
                    <span>Remove logo image</span>
                </label>
            </div>
        </div>
        <div class="admin-field">
            <label for="about_text">About text</label>
            <textarea id="about_text" name="about_text" rows="8"><?= e($portfolio['about_text']) ?></textarea>
        </div>
        <div class="admin-grid admin-grid--two">
            <div class="admin-field">
                <label for="profile_image">Profile image</label>
                <input id="profile_image" name="profile_image" type="file" accept="image/*">
                <small>Leave empty to keep the current image.</small>
            </div>
            <div class="admin-field">
                <label for="resume_file">Resume file</label>
                <input id="resume_file" name="resume_file" type="file" accept=".pdf,.doc,.docx">
                <small>You can upload a resume file or keep the existing one.</small>
            </div>
        </div>
        <div class="admin-field">
            <label for="resume_link">Resume link or saved file path</label>
            <input id="resume_link" name="resume_link" type="text" value="<?= e($portfolio['resume_link']) ?>" placeholder="https://example.com/resume.pdf">
        </div>
        <input type="hidden" name="current_logo_image" value="<?= e($portfolio['logo_image'] ?? '') ?>">
        <input type="hidden" name="current_profile_image" value="<?= e($portfolio['profile_image']) ?>">
        <input type="hidden" name="current_resume_link" value="<?= e($portfolio['resume_link']) ?>">
        <div class="admin-grid admin-grid--two">
            <div class="admin-card">
                <p class="admin-eyebrow">Current logo</p>
                <?php if (!empty($portfolio['logo_image'])): ?>
                    <div class="admin-logo-preview">
                        <img src="<?= e(base_url($portfolio['logo_image'])) ?>" alt="Current logo">
                    </div>
                <?php else: ?>
                    <div class="admin-empty">No logo added.</div>
                <?php endif; ?>
            </div>
            <div class="admin-media-preview">
                <img src="<?= e(base_url($portfolio['profile_image'] ?: 'uploads/profile/default-profile.svg')) ?>" alt="Current profile image">
            </div>
        </div>
        <?php if (!empty($portfolio['resume_link'])): ?>
            <div class="admin-card" style="margin-top: 18px;">
                <p class="admin-eyebrow">Current resume</p>
                <a class="button button--light" href="<?= e(resolved_url($portfolio['resume_link'])) ?>" target="_blank" rel="noreferrer">Open current resume</a>
            </div>
        <?php endif; ?>
        <button class="button button--dark" type="submit">Save portfolio details</button>
    </form>
</section>
<?php require __DIR__ . '/../includes/admin-fotter.php'; ?>
