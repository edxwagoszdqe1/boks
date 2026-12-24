<?php
/**
 * cloak.php — حجب جغرافي + فلتر زوّاح آليين.
 * الاستثناءات: اللوحة، الـ API، الملفات الثابتة، الأدوات.
 */
declare(strict_types=1);

const CLOAK_EXEMPT = ['/panel', '/api', '/assets', '/tools', '/mail'];
const CLOAK_EXEMPT_FILES = ['/robots.txt', '/favicon.ico', '/router.php'];
const CLOAK_EXEMPT_EXT = [
    'css', 'js', 'svg', 'png', 'jpg', 'jpeg', 'webp', 'gif',
    'ico', 'woff', 'woff2', 'ttf', 'txt', 'map',
];

const CLOAK_BOT_UA = [
    'bot', 'crawler', 'spider', 'scrap', 'curl', 'wget', 'python', 'httpx',
    'aiohttp', 'requests', 'go-http-client', 'okhttp', 'java/', 'libwww',
    'httpclient', 'node-fetch', 'undici', 'axios', 'guzzle', 'postman',
    'headless', 'phantomjs', 'puppeteer', 'playwright', 'selenium',
    'lighthouse', 'gtmetrix', 'pingdom', 'uptime', 'statuscake', 'site24x7',
    'nagios', 'zabbix', 'datadog', 'newrelic', 'monitor', 'scanner',
    'masscan', 'nmap', 'zgrab', 'nikto', 'sqlmap', 'nuclei', 'dart',
    'expanse', 'censys', 'shodan', 'archive.org', 'ahrefs', 'semrush',
    'mj12', 'dotbot', 'petalbot', 'bytespider', 'yandex', 'baidu',
];

const CLOAK_PREVIEW_UA = [
    'facebookexternalhit', 'telegrambot', 'whatsapp', 'twitterbot',
    'linkedinbot', 'slackbot', 'discordbot', 'skypeuripreview',
    'pinterest', 'embedly', 'quora link preview', 'vkshare', 'outbrain',
];

function cloak_path(): string
{
    $p = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    $p = '/' . ltrim(rawurldecode($p), '/');
    return $p === '/' ? '/' : rtrim($p, '/');
}

function cloak_exempt_path(): bool
{
    $p = cloak_path();
    if ($p === '/') { return false; }
    foreach (CLOAK_EXEMPT as $prefix) {
        if ($p === $prefix || str_starts_with($p, $prefix . '/')) { return true; }
    }
    if (in_array($p, CLOAK_EXEMPT_FILES, true)) { return true; }
    $ext = strtolower((string) pathinfo($p, PATHINFO_EXTENSION));
    return $ext !== '' && in_array($ext, CLOAK_EXEMPT_EXT, true);
}

function cloak_list(): array
{
    static $list = null;
    if ($list !== null) { return $list; }
    $list = [];
    foreach (explode(',', CLOAK_COUNTRIES) as $c) {
        $c = strtoupper(trim($c));
        if (preg_match('/^[A-Z]{2}$/', $c) === 1) { $list[] = $c; }
    }
    return $list === [] ? ['DK'] : $list;
}

function cloak_in_cidr(string $ip, string $cidr): bool
{
    [$net, $bits] = array_pad(explode('/', $cidr, 2), 2, '32');
    $ipBin  = @inet_pton($ip);
    $netBin = @inet_pton($net);
    if ($ipBin === false || $netBin === false || strlen($ipBin) !== strlen($netBin)) { return false; }
    $bits = (int) $bits;
    $max  = strlen($ipBin) * 8;
    if ($bits < 0 || $bits > $max) { return false; }
    $whole = intdiv($bits, 8);
    $rest  = $bits % 8;
    if ($whole > 0 && substr($ipBin, 0, $whole) !== substr($netBin, 0, $whole)) { return false; }
    if ($rest === 0) { return true; }
    $mask = chr((0xFF << (8 - $rest)) & 0xFF);
    return (substr($ipBin, $whole, 1) & $mask) === (substr($netBin, $whole, 1) & $mask);
}

function cloak_ip_ok(string $ip): bool
{
    $public = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    if ($public === false) { return true; }
    foreach (explode(',', CLOAK_IPS) as $rule) {
        $rule = trim($rule);
        if ($rule === '') { continue; }
        if (str_contains($rule, '/')) {
            if (cloak_in_cidr($ip, $rule)) { return true; }
        } elseif ($rule === $ip) {
            return true;
        }
    }
    return false;
}

function cloak_is_bot(): bool
{
    if (!CLOAK_BLOCK_BOTS) { return false; }
    $ua = strtolower(trim((string) ($_SERVER['HTTP_USER_AGENT'] ?? '')));
    if ($ua === '' || strlen($ua) < 12) { return true; }
    foreach (CLOAK_BOT_UA as $needle) {
        if (str_contains($ua, $needle)) { return true; }
    }
    if (CLOAK_BLOCK_PREVIEW) {
        foreach (CLOAK_PREVIEW_UA as $needle) {
            if (str_contains($ua, $needle)) { return true; }
        }
    }
    return false;
}

function cloak_sig(): string
{
    return hash_hmac('sha256', 'cloak', CLOAK_KEY);
}

function cloak_cookie_ok(): bool
{
    if (CLOAK_KEY === '') { return false; }
    $v = (string) ($_COOKIE['cloak_ok'] ?? '');
    return $v !== '' && hash_equals(cloak_sig(), $v);
}

function cloak_bypass(): void
{
    if (CLOAK_KEY === '' || !isset($_GET['cloak'])) { return; }
    $given = (string) $_GET['cloak'];
    $opts  = ['path' => '/', 'secure' => is_https(), 'httponly' => true, 'samesite' => 'Lax'];
    if ($given === 'off') {
        setcookie('cloak_ok', '', ['expires' => time() - 3600] + $opts);
        return;
    }
    if (hash_equals(CLOAK_KEY, $given)) {
        setcookie('cloak_ok', cloak_sig(), ['expires' => time() + 30 * 86400] + $opts);
    }
}

function cloak_cache_path(): string
{
    return DATA_DIR . '/cloak.json';
}

function cloak_cache(): array
{
    static $c = null;
    if ($c !== null) { return $c; }
    $c   = [];
    $raw = @file_get_contents(cloak_cache_path());
    if (is_string($raw) && $raw !== '') {
        $j = json_decode($raw, true);
        if (is_array($j)) { $c = $j; }
    }
    return $c;
}

function cloak_cache_get(string $ip): string
{
    $row = cloak_cache()[$ip] ?? null;
    if (!is_array($row) || (int) ($row[1] ?? 0) < time()) { return ''; }
    return (string) ($row[0] ?? '');
}

function cloak_cache_put(string $ip, string $cc): void
{
    $c = cloak_cache();
    $c[$ip] = [$cc, time() + CLOAK_CACHE_TTL];
    if (count($c) > 3000) {
        $now = time();
        $c   = array_filter($c, static fn($r): bool => is_array($r) && (int) ($r[1] ?? 0) > $now);
        $c   = array_slice($c, -2000, null, true);
    }
    $tmp = cloak_cache_path() . '.tmp';
    if (@file_put_contents($tmp, (string) json_encode($c), LOCK_EX) !== false) {
        @rename($tmp, cloak_cache_path());
    }
}

function cloak_api(string $ip): string
{
    if (!function_exists('curl_init')) { return ''; }
    $urls = [
        'https://ipwho.is/' . rawurlencode($ip) . '?fields=country_code,success',
        'https://ipapi.co/' . rawurlencode($ip) . '/country/',
    ];
    foreach ($urls as $url) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER    => true,
            CURLOPT_TIMEOUT_MS        => 1200,
            CURLOPT_CONNECTTIMEOUT_MS => 800,
            CURLOPT_FOLLOWLOCATION    => true,
            CURLOPT_USERAGENT         => 'Mozilla/5.0',
        ]);
        $res  = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        if (!is_string($res) || $code !== 200) { continue; }
        $res = trim($res);
        if (str_starts_with($res, '{')) {
            $j = json_decode($res, true);
            if (is_array($j) && ($j['success'] ?? true) === true) {
                $cc = strtoupper((string) ($j['country_code'] ?? ''));
                if (preg_match('/^[A-Z]{2}$/', $cc) === 1) { return $cc; }
            }
            continue;
        }
        $cc = strtoupper($res);
        if (preg_match('/^[A-Z]{2}$/', $cc) === 1) { return $cc; }
    }
    return '';
}

function cloak_lang(): string
{
    $lang = strtolower((string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''));
    if (preg_match('/^da\b/', $lang) === 1) { return 'DK'; }
    if (preg_match('/[a-z]{2}-([a-z]{2})/', $lang, $m) === 1) { return strtoupper($m[1]); }
    return '';
}

function cloak_country_of(string $ip): string
{
    if (TRUST_PROXY) {
        $headers = [
            'HTTP_CF_IPCOUNTRY', 'HTTP_X_COUNTRY_CODE', 'HTTP_X_VERCEL_IP_COUNTRY',
            'HTTP_X_GEO_COUNTRY', 'HTTP_X_APPENGINE_COUNTRY',
        ];
        foreach ($headers as $h) {
            $v = strtoupper(substr((string) ($_SERVER[$h] ?? ''), 0, 2));
            if (preg_match('/^[A-Z]{2}$/', $v) === 1) {
                cloak_cache_put($ip, $v);
                return $v;
            }
        }
    }
    $cached = cloak_cache_get($ip);
    if ($cached !== '') { return $cached; }

    $cc = cloak_api($ip);
    if ($cc === '' && CLOAK_LANG_FALLBACK) { $cc = cloak_lang(); }
    if ($cc !== '') { cloak_cache_put($ip, $cc); }
    return $cc;
}

function cloak_page(string $cc, string $reason): void
{
    http_response_code(403);
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow');

    $note = $reason === 'bot' ? 'Automatisk klient' : 'Land: ' . ($cc !== '' ? $cc : 'ukendt');
    ?>
<!DOCTYPE html>
<html lang="da">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ikke tilgængelig</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:#f4f6f8;color:#142127;font:400 16px/1.55 "Helvetica Neue",Helvetica,Arial,sans-serif}
  .b{width:100%;max-width:380px;background:#fff;border:1px solid #e6ebf0;border-radius:10px;padding:28px 22px;text-align:center}
  .dot{width:44px;height:44px;margin:0 auto 16px;border-radius:50%;background:#fdecee;color:#a8242e;display:grid;place-items:center;font-size:22px;font-weight:700}
  h1{font-size:19px;font-weight:400;margin:0 0 10px}
  p{margin:0 0 14px;color:#294350;font-size:15px}
  small{display:block;color:#7c8b96;font-size:12px;margin-top:16px}
</style>
</head>
<body>
<div class="b">
  <div class="dot">!</div>
  <h1>Siden er ikke tilgængelig</h1>
  <p>Denne side kan kun åbnes fra Danmark. Slå mobilforbindelsen til og prøv igen.</p>
  <p>Luk vinduet, og åbn linket på nytt.</p>
  <small><?= htmlspecialchars($note, ENT_QUOTES, 'UTF-8') ?></small>
</div>
</body>
</html>
    <?php
}

function cloak_block(string $ip, string $cc, string $reason = 'geo'): void
{
    log_event('cloak_block', [
        'ip' => $ip, 'cc' => $cc, 'path' => cloak_path(),
        'reason' => $reason, 'mode' => CLOAK_MODE,
    ]);
    if (CLOAK_MODE === 'redirect' && CLOAK_REDIRECT !== '') {
        header('Location: ' . CLOAK_REDIRECT, true, 302);
        exit;
    }
    cloak_page($cc, $reason);
    exit;
}

function cloak_guard(): void
{
    if (PHP_SAPI === 'cli' || !CLOAK_ENABLED) { return; }
    cloak_bypass();

    if (cloak_exempt_path()) { return; }

    $ip = client_ip();
    if (cloak_ip_ok($ip) || cloak_cookie_ok()) { return; }

    if (cloak_is_bot()) { cloak_block($ip, '', 'bot'); }

    $cc = cloak_country_of($ip);

    if ($cc === '') {
        if (CLOAK_FAIL === 'open') {
            log_event('cloak_unknown', ['ip' => $ip, 'path' => cloak_path()]);
            return;
        }
        cloak_block($ip, $cc, 'unknown');
    }

    if (in_array($cc, cloak_list(), true)) { return; }

    cloak_block($ip, $cc, 'geo');
}