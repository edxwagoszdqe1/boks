<?php
declare(strict_types=1);

function auth_key(): string
{
    return hash('sha256', 'panel|' . PANEL_PASSWORD);
}

function auth_token(int $exp): string
{
    return $exp . '.' . hash_hmac('sha256', (string) $exp, auth_key());
}

function auth_valid(?string $token): bool
{
    if (!is_string($token) || !str_contains($token, '.')) { return false; }
    [$exp, $sig] = explode('.', $token, 2);
    if ((int) $exp < time()) { return false; }
    return hash_equals(hash_hmac('sha256', $exp, auth_key()), $sig);
}

function auth_ok(): bool
{
    return auth_valid($_COOKIE[PANEL_COOKIE] ?? null);
}

function auth_login(string $password): bool
{
    if (PANEL_PASSWORD === '' || !hash_equals(PANEL_PASSWORD, $password)) { return false; }
    $exp = time() + PANEL_TTL;
    setcookie(PANEL_COOKIE, auth_token($exp), [
        'expires' => $exp, 'path' => '/',
        'secure' => is_https(), 'httponly' => true, 'samesite' => 'Strict',
    ]);
    return true;
}

function auth_logout(): void
{
    setcookie(PANEL_COOKIE, '', ['expires' => time() - 3600, 'path' => '/']);
}

function auth_require(): void
{
    if (!auth_ok()) { redirect(app_url('panel/login.php')); }
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store');
}

function csrf_secret(): string
{
    $v = (string) ($_COOKIE['ebk_csrf'] ?? '');
    if ($v === '') {
        $v = bin2hex(random_bytes(16));
        setcookie('ebk_csrf', $v, [
            'expires' => time() + 7200, 'path' => '/',
            'secure' => is_https(), 'httponly' => true, 'samesite' => 'Lax',
        ]);
        $_COOKIE['ebk_csrf'] = $v;
    }
    return $v;
}

function csrf_token(): string
{
    return hash_hmac('sha256', csrf_secret(), auth_key());
}

function csrf_ok(): bool
{
    $given = $_SERVER['REQUEST_METHOD'] === 'POST'
        ? (string) ($_POST['csrf'] ?? '') : (string) ($_GET['csrf'] ?? '');
    return $given !== '' && hash_equals(csrf_token(), $given);
}