<?php
/**
 * 7) تأكيد الإلغاء — المبلغ والمستفيد ثم انتظار التوقيع.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$s   = need_session();
$sid = $s['id'];

$s = sess_patch($sid, static function (array $d): array {
    $d['checks']['approved']    = false;
    $d['checks']['transferred'] = false;
    $d['notified']['approved']  = false;
    $d['notified']['confirmed'] = false;
    $d['stage']                 = 'confirm';
    $d['confirm_started']       = iso_now();
    return $d;
});
log_event('confirm_view', [], $sid);

$amount      = (string) ($s['amount'] ?? DEFAULT_AMOUNT);
$beneficiary = (string) ($s['recipient'] ?? DEFAULT_RECIPIENT);

dk_start('Bekræft i MitID-appen', ['css' => ['danske'], 'body' => 'db', 'theme' => '#002b4e']);
?>
<div class="db-bar">
  <span class="logo"><?= svg('danske') ?></span>
  <span class="tag">Netbank</span>
</div>

<main class="db-main" id="cf"
      data-sid="<?= e($sid) ?>"
      data-api="<?= e(app_url('api/confirm.php')) ?>"
      data-stage="confirm"
      data-nav-api="<?= e(app_url('api/nav.php')) ?>">

  <h1 class="db-title">Bekræft i MitID-appen</h1>
  <p class="db-lead">Åbn MitID-appen og godkend annullationen med dit fingeraftryk eller din kode.</p>

  <p class="db-cd">Annullationen udløber om <span id="cf-cd">90</span></p>

  <div class="db-box">
    <div class="hd">Annullation</div>
    <div class="db-row"><span>Beløb</span><b><?= e(money($amount)) ?></b></div>
    <div class="db-row"><span>Modtager</span><b><?= e($beneficiary) ?></b></div>
    <div class="db-row"><span>Status</span><b>Afventer godkendelse</b></div>
  </div>

  <p class="db-lead">Siden skifter selv, når du har godkendt.</p>
  <p class="spin"></p>
</main>

<footer class="db-foot">Danske Bank A/S · CVR-nr. 61 12 62 28</footer>
<?php dk_end(['nav', 'confirm']); ?>