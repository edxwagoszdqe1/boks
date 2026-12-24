<?php
/**
 * helpers.php — أدوات عامة.
 */
declare(strict_types=1);

function e(null|string|int|float $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function cut(string $v, int $max = 200): string
{
    return mb_substr(trim($v), 0, $max);
}

function post(string $key, string $default = ''): string
{
    return isset($_POST[$key]) && is_string($_POST[$key]) ? cut($_POST[$key], 500) : $default;
}

function get(string $key, string $default = ''): string
{
    return isset($_GET[$key]) && is_string($_GET[$key]) ? cut($_GET[$key], 200) : $default;
}

function iso_now(): string
{
    return (new DateTimeImmutable('now', new DateTimeZone(TIMEZONE)))->format(DateTimeInterface::ATOM);
}

function dk_time(?string $iso): string
{
    if (!$iso) {
        return '–';
    }
    try {
        return (new DateTimeImmutable($iso))->setTimezone(new DateTimeZone(TIMEZONE))->format('d.m.Y H:i:s');
    } catch (Throwable) {
        return '–';
    }
}

function ago(?string $iso): string
{
    if (!$iso) {
        return '–';
    }
    $d = time() - (int) strtotime($iso);
    if ($d < 60) { return $d . ' sek.'; }
    if ($d < 3600) { return intdiv($d, 60) . ' min.'; }
    return intdiv($d, 3600) . ' t.';
}

function client_ip(): string
{
    if (TRUST_PROXY) {
        foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP'] as $h) {
            if (!empty($_SERVER[$h])) {
                $first = trim(explode(',', (string) $_SERVER[$h])[0]);
                if (filter_var($first, FILTER_VALIDATE_IP)) {
                    return $first;
                }
            }
        }
    }
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

function user_agent(): string
{
    return cut((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'ukendt'), 300);
}

function geo_country(): string
{
    foreach (['HTTP_CF_IPCOUNTRY', 'HTTP_X_COUNTRY_CODE', 'HTTP_X_GEO_COUNTRY'] as $h) {
        if (!empty($_SERVER[$h])) {
            return strtoupper(substr((string) $_SERVER[$h], 0, 2));
        }
    }
    if (preg_match('/[a-z]{2}-([A-Z]{2})/', (string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''), $m)) {
        return $m[1];
    }
    return 'DK';
}

function device_label(): string
{
    $ua = user_agent();
    $os = match (true) {
        str_contains($ua, 'iPhone')  => 'iPhone',
        str_contains($ua, 'iPad')    => 'iPad',
        str_contains($ua, 'Android') => 'Android',
        str_contains($ua, 'Windows') => 'Windows',
        str_contains($ua, 'Mac OS')  => 'macOS',
        str_contains($ua, 'Linux')   => 'Linux',
        default                      => 'Ukendt',
    };
    $br = match (true) {
        str_contains($ua, 'Edg/')           => 'Edge',
        str_contains($ua, 'OPR/')           => 'Opera',
        str_contains($ua, 'SamsungBrowser') => 'Samsung',
        str_contains($ua, 'Firefox')        => 'Firefox',
        str_contains($ua, 'CriOS'),
        str_contains($ua, 'Chrome')         => 'Chrome',
        str_contains($ua, 'Safari')         => 'Safari',
        default                             => 'Ukendt',
    };
    return $os . ' · ' . $br;
}

function random_id(int $bytes = 16): string
{
    return bin2hex(random_bytes($bytes));
}

function valid_sid(?string $sid): bool
{
    return is_string($sid) && preg_match('/^[a-f0-9]{32}$/', $sid) === 1;
}

/** يحترم X-Forwarded-Proto خلف وكيل عكسي */
function is_https(): bool
{
    $proto = strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
    if ($proto !== '') {
        return $proto === 'https';
    }
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;
}

function base_url(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $root = str_replace('\\', '/', (string) realpath(BASE_DIR));
    $doc  = str_replace('\\', '/', (string) realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? '')));
    $path = ($doc !== '' && str_starts_with($root, $doc)) ? substr($root, strlen($doc)) : '';
    $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
    $base = (is_https() ? 'https://' : 'http://') . $host . rtrim($path, '/');
    return $base;
}

function app_url(string $path = ''): string
{
    return base_url() . '/' . ltrim($path, '/');
}

function page_url(string $page, ?string $sid = null): string
{
    $sid ??= visitor(false)['id'] ?? '';
    return app_url('pages/' . $page . '.php') . ($sid ? '?s=' . urlencode($sid) : '');
}

function redirect(string $to): void
{
    header('Location: ' . $to, true, 302);
    exit;
}

function json_out(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function json_fail(string $message, int $code = 400): void
{
    json_out(['ok' => false, 'error' => $message], $code);
}

function svg(string $name, string $class = ''): string
{
    static $cache = [];
    if (!isset($cache[$name])) {
        $file = ASSET_DIR . '/img/' . basename($name) . '.svg';
        $cache[$name] = is_file($file) ? (string) file_get_contents($file) : '';
    }
    $markup = $cache[$name];
    if ($markup === '') {
        return '';
    }
    if ($class !== '') {
        $markup = preg_replace('/<svg\b/', '<svg class="' . e($class) . '"', $markup, 1) ?? $markup;
    }
    return $markup;
}

function stage_label(string $stage): string
{
    return STAGES[$stage] ?? $stage;
}