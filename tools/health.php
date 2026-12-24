<?php
/**
 * health.php — فحص البيئة.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
require_once INC_DIR . '/auth.php';
auth_require();

$dataInsideWebroot = str_starts_with((string) realpath(DATA_DIR), (string) realpath(BASE_DIR));

$checks = [
    'PHP >= 8.1'           => version_compare(PHP_VERSION, '8.1.0', '>='),
    'cURL'                 => extension_loaded('curl'),
    'mbstring'             => extension_loaded('mbstring'),
    'data/ skrivbar'       => is_writable(DATA_DIR),
    'sessions/ skrivbar'   => is_writable(SESS_DIR),
    'data uden for webroot' => !$dataInsideWebroot,
    'config udfyldt'       => !str_contains(PANEL_PASSWORD, '<<<') && !str_contains(BOT_TOKEN, '<<<'),
    'HTTPS'                => is_https(),
];
?>
<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1"><title>فحص</title>
<link rel="stylesheet" href="<?= e(app_url('assets/css/panel.css')) ?>"></head>
<body class="pn"><main class="pn-main"><h1 class="pn-h1">فحص البيئة</h1>
<table class="pn-table">
<?php foreach ($checks as $k => $ok): ?>
<tr><td><?= e($k) ?></td><td class="<?= $ok ? 'ok' : 'bad' ?>"><?= $ok ? 'سليم' : 'خلل' ?></td></tr>
<?php endforeach; ?>
</table>
<p class="pn-sub">PHP <?= e(PHP_VERSION) ?> · DATA_DIR = <?= e(DATA_DIR) ?></p>
</main></body></html>