<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth-check.php';

if (!is_post()) {
    redirect_to('admin/portfolio/edit-portfolio.php');
}

$portfolio = get_portfolio_info();
$siteTitle = request_value('site_title');
$tagline = request_value('tagline');
$aboutText = request_value('about_text');
$currentLogoImage = request_value('current_logo_image');
$logoImage = $currentLogoImage;

if (request_value('remove_logo_image') === '1') {
    delete_uploaded_file($currentLogoImage);
    $logoImage = '';
}

$logoImage = upload_file('logo_image', 'uploads/branding', $logoImage);
$profileImage = upload_file('profile_image', 'uploads/profile', request_value('current_profile_image'));
$resumeLink = request_value('resume_link', request_value('current_resume_link'));
$uploadedResume = upload_file('resume_file', 'uploads/resume', request_value('current_resume_link'));

if ($uploadedResume !== request_value('current_resume_link')) {
    $resumeLink = (string) $uploadedResume;
}

if ((int) ($portfolio['id'] ?? 0) > 0) {
    execute_query(
        'UPDATE portfolio_info SET site_title = ?, tagline = ?, about_text = ?, profile_image = ?, logo_image = ?, resume_link = ? WHERE id = ?',
        'ssssssi',
        [$siteTitle, $tagline, $aboutText, (string) $profileImage, (string) $logoImage, $resumeLink, (int) $portfolio['id']]
    );
} else {
    execute_query(
        'INSERT INTO portfolio_info (site_title, tagline, about_text, profile_image, logo_image, resume_link) VALUES (?, ?, ?, ?, ?, ?)',
        'ssssss',
        [$siteTitle !== '' ? $siteTitle : 'Portfolio', $tagline, $aboutText, (string) $profileImage, (string) $logoImage, $resumeLink]
    );
}

set_flash('success', 'Portfolio content updated successfully.');
redirect_to('admin/portfolio/edit-portfolio.php');
