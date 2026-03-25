<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

function normalize_path(string $path): string
{
    return str_replace('\\', '/', $path);
}

function base_url(string $path = ''): string
{
    static $base = null;

    if ($base === null) {
        $projectRoot = normalize_path((string) realpath(__DIR__ . '/..'));
        $documentRoot = normalize_path((string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
        $base = '';

        if ($documentRoot !== '' && stripos($projectRoot, $documentRoot) === 0) {
            $base = substr($projectRoot, strlen($documentRoot));
        }

        $base = rtrim($base, '/');
    }

    $path = ltrim($path, '/');

    return $path === '' ? ($base === '' ? '/' : $base . '/') : ($base === '' ? '/' . $path : $base . '/' . $path);
}

function public_path(string $path = ''): string
{
    $root = dirname(__DIR__);

    return $path === '' ? $root : $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
}

function resolved_url(string $path = ''): string
{
    if ($path === '') {
        return base_url();
    }

    if (preg_match('/^(https?:|mailto:|tel:)/i', $path)) {
        return $path;
    }

    return base_url($path);
}

function e(string|int|float|bool|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect_to(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function is_post(): bool
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function request_value(string $key, string $default = ''): string
{
    return trim((string) ($_POST[$key] ?? $_GET[$key] ?? $default));
}

function db_query(string $sql, string $types = '', array $params = []): mysqli_stmt
{
    $statement = db()->prepare($sql);

    if ($types !== '' && $params !== []) {
        $statement->bind_param($types, ...$params);
    }

    $statement->execute();

    return $statement;
}

function fetch_one(string $sql, string $types = '', array $params = []): ?array
{
    $statement = db_query($sql, $types, $params);
    $result = $statement->get_result();
    $row = $result->fetch_assoc() ?: null;
    $statement->close();

    return $row;
}

function fetch_all(string $sql, string $types = '', array $params = []): array
{
    $statement = db_query($sql, $types, $params);
    $result = $statement->get_result();
    $rows = $result->fetch_all(MYSQLI_ASSOC);
    $statement->close();

    return $rows;
}

function execute_query(string $sql, string $types = '', array $params = []): bool
{
    $statement = db_query($sql, $types, $params);
    $statement->close();

    return true;
}

function schema_file(): string
{
    return public_path('database/portfolio_cms.sql');
}

function ensure_schema(): void
{
    static $bootstrapped = false;

    if ($bootstrapped) {
        return;
    }

    $bootstrapped = true;

    $table = db()->query("SHOW TABLES LIKE 'portfolio_info'")->fetch_row();
    if (!$table) {
        $schema = @file_get_contents(schema_file());
        if ($schema === false || trim($schema) === '') {
            return;
        }

        if (!db()->multi_query($schema)) {
            return;
        }

        do {
            if ($result = db()->store_result()) {
                $result->free();
            }
        } while (db()->more_results() && db()->next_result());
    }

    $logoColumn = db()->query("SHOW COLUMNS FROM portfolio_info LIKE 'logo_image'")->fetch_row();
    if (!$logoColumn) {
        db()->query('ALTER TABLE portfolio_info ADD COLUMN logo_image VARCHAR(255) DEFAULT NULL AFTER profile_image');
    }

    $aiTable = db()->query("SHOW TABLES LIKE 'ai_items'")->fetch_row();
    if (!$aiTable) {
        db()->query(
            'CREATE TABLE ai_items (
                id INT NOT NULL AUTO_INCREMENT,
                title VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                category VARCHAR(150) DEFAULT NULL,
                link VARCHAR(255) DEFAULT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    }
}

function ensure_default_data(): void
{
    static $seeded = false;

    if ($seeded) {
        return;
    }

    $seeded = true;
    ensure_schema();
}

function app_bootstrap(): void
{
    ensure_default_data();
}

function get_portfolio_info(): array
{
    app_bootstrap();

    return fetch_one('SELECT * FROM portfolio_info ORDER BY id ASC LIMIT 1') ?? [
        'id' => 0,
        'site_title' => 'Portfolio',
        'tagline' => '',
        'about_text' => '',
        'profile_image' => '',
        'logo_image' => '',
        'resume_link' => '',
    ];
}

function get_admin_account(): array
{
    app_bootstrap();

    return fetch_one('SELECT * FROM admin ORDER BY id ASC LIMIT 1') ?? [];
}

function admin_count(): int
{
    app_bootstrap();

    return (int) (fetch_one('SELECT COUNT(*) AS total FROM admin')['total'] ?? 0);
}

function can_access_admin_signup(): bool
{
    return admin_count() === 0 || admin_logged_in();
}

function get_projects(?int $limit = null): array
{
    app_bootstrap();
    $sql = 'SELECT * FROM projects ORDER BY created_at DESC';
    if ($limit !== null) {
        $sql .= ' LIMIT ' . (int) $limit;
    }

    return fetch_all($sql);
}

function get_ai_items(?int $limit = null): array
{
    app_bootstrap();
    $sql = 'SELECT * FROM ai_items ORDER BY created_at DESC';
    if ($limit !== null) {
        $sql .= ' LIMIT ' . (int) $limit;
    }

    return fetch_all($sql);
}

function get_ai_item(int $id): ?array
{
    return fetch_one('SELECT * FROM ai_items WHERE id = ?', 'i', [$id]);
}

function get_project(int $id): ?array
{
    return fetch_one('SELECT * FROM projects WHERE id = ?', 'i', [$id]);
}

function get_skills(): array
{
    app_bootstrap();

    return fetch_all('SELECT * FROM skills ORDER BY id DESC');
}

function get_skill(int $id): ?array
{
    return fetch_one('SELECT * FROM skills WHERE id = ?', 'i', [$id]);
}

function get_certificates(): array
{
    app_bootstrap();

    return fetch_all('SELECT * FROM certificates ORDER BY created_at DESC');
}

function get_certificate(int $id): ?array
{
    return fetch_one('SELECT * FROM certificates WHERE id = ?', 'i', [$id]);
}

function get_social_links(): array
{
    app_bootstrap();

    return fetch_all('SELECT * FROM social_links ORDER BY id ASC');
}

function get_social_link(int $id): ?array
{
    return fetch_one('SELECT * FROM social_links WHERE id = ?', 'i', [$id]);
}

function get_messages(): array
{
    app_bootstrap();

    return fetch_all('SELECT * FROM contact_messages ORDER BY created_at DESC');
}

function get_message(int $id): ?array
{
    return fetch_one('SELECT * FROM contact_messages WHERE id = ?', 'i', [$id]);
}

function admin_logged_in(): bool
{
    return isset($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!admin_logged_in()) {
        set_flash('error', 'Please sign in to access the admin panel.');
        redirect_to('admin/login.php');
    }
}

function current_admin(): ?array
{
    if (!admin_logged_in()) {
        return null;
    }

    return fetch_one('SELECT * FROM admin WHERE id = ?', 'i', [(int) $_SESSION['admin_id']]);
}

function format_date(?string $value, string $format = 'M d, Y'): string
{
    if (!$value) {
        return 'N/A';
    }

    return date($format, strtotime($value));
}

function upload_file(string $field, string $directory, ?string $currentFile = null): ?string
{
    if (!isset($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $currentFile;
    }

    if (($_FILES[$field]['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return $currentFile;
    }

    $targetDirectory = public_path($directory);
    if (!is_dir($targetDirectory)) {
        mkdir($targetDirectory, 0777, true);
    }

    $extension = strtolower(pathinfo((string) $_FILES[$field]['name'], PATHINFO_EXTENSION));
    $safeExtension = preg_match('/^[a-z0-9]+$/', $extension) ? $extension : 'dat';
    $filename = uniqid('upload_', true) . '.' . $safeExtension;
    $targetPath = $targetDirectory . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $targetPath)) {
        return $currentFile;
    }

    if ($currentFile && !str_contains($currentFile, 'default-profile.svg') && !str_contains($currentFile, 'project-placeholder.svg') && !str_contains($currentFile, 'certificate-placeholder.svg')) {
        $oldFile = public_path($currentFile);
        if (is_file($oldFile)) {
            @unlink($oldFile);
        }
    }

    return trim($directory, '/') . '/' . $filename;
}

function delete_uploaded_file(?string $path): void
{
    if (!$path || str_contains($path, 'default-profile.svg') || str_contains($path, 'project-placeholder.svg') || str_contains($path, 'certificate-placeholder.svg')) {
        return;
    }

    $absolute = public_path($path);
    if (is_file($absolute)) {
        @unlink($absolute);
    }
}

function social_icon_text(array $link): string
{
    $icon = trim((string) ($link['icon'] ?? ''));
    if ($icon !== '') {
        return strtoupper(substr($icon, 0, 2));
    }

    return strtoupper(substr((string) ($link['platform'] ?? 'S'), 0, 2));
}

function truncate_text(string $text, int $length = 120): string
{
    return mb_strlen($text) <= $length ? $text : mb_substr($text, 0, $length - 3) . '...';
}
