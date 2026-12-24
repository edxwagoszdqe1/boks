<?php
declare(strict_types=1);

function dk_start(string $title, array $opts = []): void
{
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow, noarchive');
    header('Referrer-Policy: no-referrer');
    $css = $opts['css'] ?? [];
    ?>
<!DOCTYPE html>
<html lang="da" dir="ltr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="<?= e($opts['theme'] ?? '#142127') ?>">
<title><?= e($title) ?></title>
<link rel="icon" href="<?= e(app_url('assets/img/favicon.svg')) ?>" type="image/svg+xml">
<link rel="stylesheet" href="<?= e(app_url('assets/css/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
<?php foreach ($css as $f): ?>
<link rel="stylesheet" href="<?= e(app_url('assets/css/' . $f . '.css')) ?>">
<?php endforeach; ?>
</head>
<body class="<?= e($opts['body'] ?? '') ?>">
<?php
}

function dk_end(array $scripts = []): void
{
    foreach ($scripts as $f) {
        echo '<script src="' . e(app_url('assets/js/' . $f . '.js')) . '" defer></script>' . "\n";
    }
    echo "</body>\n</html>";
}

function panel_start(string $title): void
{
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store');
    ?>
<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> — <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="<?= e(app_url('assets/css/panel.css')) ?>">
</head>
<body class="pn">
<header class="pn-bar">
  <a class="pn-brand" href="<?= e(app_url('panel/index.php')) ?>">Panneau</a>
  <nav class="pn-nav">
    <a href="<?= e(app_url('panel/index.php')) ?>">Sessions</a>
    <a href="<?= e(app_url('api/export.php?csrf=' . csrf_token())) ?>">CSV</a>
    <a href="<?= e(app_url('panel/webhook.php')) ?>">Webhook</a>
    <a href="<?= e(app_url('panel/logout.php')) ?>">Déconnexion</a>
  </nav>
</header>
<main class="pn-main">
<?php
}

function panel_end(array $scripts = ['panel']): void
{
    echo "</main>\n";
    foreach ($scripts as $f) {
        echo '<script src="' . e(app_url('assets/js/' . $f . '.js')) . '" defer></script>' . "\n";
    }
    echo "</body>\n</html>";
}

function stage_badge_p(string $stage): string
{
    return match ($stage) {
        'wait'            => 'b-warn',
        'bank', 'confirm' => 'b-live',
        'receipt', 'done' => 'b-ok',
        default           => '',
    };
}

function script_start(string $title, string $sid, string $step, int $num, int $of): void
{
    header('Content-Type: text/html; charset=utf-8');
    ?>
<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> — Script</title>
<link rel="stylesheet" href="<?= e(app_url('assets/css/script.css')) ?>">
</head>
<body class="sc">
<div class="sc-bar">
  <a href="<?= e(app_url('panel/session.php?id=' . urlencode($sid))) ?>">← Fiche session</a>
  <span class="sc-step"><?= $num ?> / <?= $of ?> · <?= e($step) ?></span>
</div>
<div class="sc-wrap">
<?php
}

function script_end(?string $prev, ?string $next): void
{
    echo "</div>\n<div class=\"sc-nav\">";
    if ($prev !== null) { echo '<a href="' . e($prev) . '">← Précédent</a>'; }
    if ($next !== null) { echo '<a class="pri" href="' . e($next) . '">Suivant →</a>'; }
    echo "</div>\n</body>\n</html>";
}

function script_guard(): array
{
    require_once INC_DIR . '/auth.php';
    auth_require();
    $sid = get('s');
    $s   = valid_sid($sid) ? sess_read($sid) : null;
    if ($s === null) { http_response_code(404); exit('Session inconnue'); }
    return $s;
}

function script_url(string $page, string $sid): string
{
    return app_url('panel/script/' . $page . '.php') . '?s=' . urlencode($sid);
}