<?php
declare(strict_types=1);

function auth_key(): string
{
    return hash_hmac('sha256', 'ebk|' . PANEL_PASSWORD, APP_NAME . APP_VERSION, true);
}

function auth_token(): string
{
    $exp = (string) (time() + PANEL_TTL);
    return $exp . '.' . hash_hmac('sha256', $exp, auth_key());
}

function auth_valid(?string $token): bool
{
    if (!is_string($token) || !str_contains($token, '.')) { return false; }
    [$exp, $sig] = explode('.', $token, 2);
    if (!ctype_digit($exp) || (int) $exp < time()) { return false; }
    return hash_equals(hash_hmac('sha256', $exp, auth_key()), $sig);
}

function auth_login(string $password): bool
{
    if (!hash_equals(PANEL_PASSWORD, $password)) { return false; }
    setcookie(PANEL_COOKIE, auth_token(), [
        'expires' => time() + PANEL_TTL, 'path' => '/',
        'secure' => is_https(), 'httponly' => true, 'samesite' => 'Strict',
    ]);
    return true;
}

function auth_logout(): void
{
    setcookie(PANEL_COOKIE, '', ['expires' => time() - 3600, 'path' => '/']);
}

function auth_ok(): bool
{
    return auth_valid($_COOKIE[PANEL_COOKIE] ?? null);
}

function auth_require(): void
{
    if (!auth_ok()) { redirect(app_url('panel/login.php')); }
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store');
}

function csrf_token(): string
{
    return hash_hmac('sha256', 'csrf', auth_key());
}

function csrf_ok(): bool
{
    $given = $_SERVER['REQUEST_METHOD'] === 'POST'
        ? (string) ($_POST['csrf'] ?? '') : (string) ($_GET['csrf'] ?? '');
    return hash_equals(csrf_token(), $given);
}