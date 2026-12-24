<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
auth_require();

$inside = str_starts_with((string) realpath(DATA_DIR), (string) realpath(BASE_DIR));
$myCc   = cloak_country_of(client_ip());

$checks = [
    'PHP >= 8.1' => version_compare(PHP_VERSION, '8.1.0', '>='),
    'cURL' => extension_loaded('curl'),
    'mbstring' => extension_loaded('mbstring'),
    'data/ accessible en écriture' => is_writable(DATA_DIR),
    'sessions/ accessible en écriture' => is_writable(SESS_DIR),
    'data hors racine web' => !$inside,
    'config renseigné' => !str_contains(PANEL_PASSWORD, '<<<') && !str_contains(BOT_TOKEN, '<<<'),
    'HTTPS' => is_https(),
];

$cloak = [
    'Cloaking actif' => CLOAK_ENABLED,
    'Pays autorisés' => implode(', ', cloak_list()),
    'Pays détecté (vous)' => $myCc !== '' ? $myCc : 'indéterminé',
    'Votre IP est exemptée' => cloak_ip_ok(client_ip()),
    'Filtre robots' => CLOAK_BLOCK_BOTS,
    'Bloquer les aperçus' => CLOAK_BLOCK_PREVIEW,
    'Clé de contournement' => CLOAK_KEY !== '',
    'Cache géo' => (string) count(cloak_cache()),
];
?>
<!DOCTYPE html><html lang="fr" dir="ltr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1"><title>Diagnostic</title>
<link rel="stylesheet" href="<?= e(app_url('assets/css/panel.css')) ?>"></head>
<body class="pn"><main class="pn-main"><h1 class="pn-h1">Diagnostic</h1>
<table class="pn-table">
<?php foreach ($checks as $k => $ok): ?>
<tr><td><?= e($k) ?></td><td class="<?= $ok ? 'ok' : 'bad' ?>"><?= $ok ? 'OK' : 'KO' ?></td></tr>
<?php endforeach; ?>
</table>

<h2 class="pn-h1" style="font-size:16px;margin-top:24px">Cloaking</h2>
<table class="pn-table">
<?php foreach ($cloak as $k => $v): ?>
<tr><td><?= e($k) ?></td><td><code><?= e((string) $v) ?></code></td></tr>
<?php endforeach; ?>
</table>

<p class="pn-sub" style="margin-top:14px">
  Contournement : ouvrez <code>/?cloak=<?= e(CLOAK_KEY !== '' ? CLOAK_KEY : 'CLE') ?></code>,
  puis naviguez. <code>?cloak=off</code> supprime le cookie.
</p>
</main></body></html>