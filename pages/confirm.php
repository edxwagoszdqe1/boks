<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
require_once INC_DIR . '/page.php';

$s   = need_session();
$sid = $s['id'];

$s = sess_patch($sid, static function (array $d): array {
    $d['checks']['approved']   = false;
    $d['notified']['approved'] = false;
    $d['notified']['transfer'] = false;
    $d['stage']                = 'confirm';
    $d['confirm_started']      = iso_now();
    return $d;
});
log_event('confirm_view', [], $sid);

$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);
$name   = (string) ($s['recipient'] ?? DEFAULT_RECIPIENT);

dk_start('Underskriv annullationen', ['css' => ['danske'], 'body' => 'db', 'theme' => '#002B4E']);
?>
<div class="db-bar"><span class="logo"><?= svg('danske') ?></span><span class="tag">Netbank</span></div>
<main class="db-main" id="cf" data-sid="<?= e($sid) ?>" data-stage="confirm"
      data-nav-api="<?= e(app_url('api/nav.php')) ?>"
      data-api="<?= e(app_url('api/confirm.php')) ?>" data-left="90">
  <h1 class="db-title">Underskriv annullationen i MitID-appen</h1>
  <p class="db-lead">Åbn appen og underskriv. Det er annullationen, du skriver under på.</p>
  <p class="db-amount"><?= e(money($amount)) ?></p>
  <div class="db-box"><div class="db-row"><span>Modtager</span><b><?= e($name) ?></b></div></div>
  <p class="db-hint">I appen ser du overførslen med beløb, modtager og det udenlandske kontonummer. Underskriften annullerer den.</p>
  <div class="db-wait">
    <div class="spin" id="cf-spin"></div>
    <div class="db-timer">Venter på underskrift · <b id="cf-time">1:30</b></div>
  </div>
  <p class="db-state" id="cf-state" aria-live="polite">Underskriv i appen for at annullere overførslen.</p>
  <div id="cf-actions" hidden>
    <a class="btn db-btn" href="<?= e(page_url('receipt', $sid)) ?>" id="cf-next">Se kvittering</a>
  </div>
</main>
<footer class="db-foot">Danske Bank A/S · CVR-nr. 61 12 62 28</footer>
<?php dk_end(['nav', 'confirm']); ?>