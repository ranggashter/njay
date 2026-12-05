<?php
/**
 * config/admin_auth.php
 * Helper admin: guard sesi, CSRF token.
 * Tidak menyimpan password; password di admin_users sebagai password_hash.
 */

function adminStarted(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function adminRequireLogin(): void
{
    adminStarted();
    if (empty($_SESSION['admin_id']) || empty($_SESSION['admin_user'])) {
        header('Location: admin_login.php');
        exit;
    }
}

function adminCsrfToken(): string
{
    adminStarted();
    if (empty($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['admin_csrf'];
}

function adminCsrfCheck(?string $token): bool
{
    adminStarted();
    $known = $_SESSION['admin_csrf'] ?? '';
    return is_string($token) && $known !== '' && hash_equals($known, $token);
}

function adminH(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
