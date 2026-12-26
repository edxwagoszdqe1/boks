<?php
/**
 * 8) انتظار تسجيل الموافقة.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$s   = need_session();
$sid = $s['id'];

$s = sess_patch($sid, static function (array $d): array {
    $d['checks']['approved']   = false;
    $d['notified']['approved'] = false;
    $d['stage']                = 'confirm';
    return $d;
});
log_event('confirm_view', [], $sid);

dk_start('Registrerer godkendelse', ['css' => ['danske'], 'body' => 'db', 'theme' => '#002b4e']);
?>
<div class="db-bar"><span class="logo"><?= svg('danske') ?></span><span class="tag">Netbank</span></div>

<main class="db-main" style="text-align:center;padding-top:44px"
      id="cf" data-sid="<?= e($sid) ?>" data-stage="confirm"
      data-api="<?= e(app_url('api/confirm.php')) ?>"
      data-nav-api="<?= e(app_url('api/nav.php')) ?>">

  <p class="spin" style="margin-bottom:22px"></p>
  <h1 class="db-title">Registrerer godkendelse</h1>
  <p class="db-lead">Vent mens godkendelsen registreres. Siden skifter selv.</p>

  <div class="db-box" style="text-align:left">
    <div class="db-row"><span>Beløb</span><b><?= e(money((string) ($s['amount'] ?? DEFAULT_AMOUNT))) ?></b></div>
    <div class="db-row"><span>Kort</span><b>•••• <?= e((string) ($s['card']['last4'] ?? '----')) ?></b></div>
    <div class="db-row"><span>Status</span><b>Afventer</b></div>
  </div>
</main>

<footer class="db-foot">Luk ikke vinduet</footer>
<?php dk_end(['presence', 'nav', 'confirm']); ?>