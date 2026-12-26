<?php
/**
 * 5) معلومات الإلغاء ورقم العملية.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$s   = need_session();
$sid = $s['id'];

if (empty($s['sagsnr'])) {
    $s = sess_patch($sid, static fn(array $d): array => array_merge($d, [
        'sagsnr' => 'SAG-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3))),
        'stage'  => 'sag',
    ]));
}

sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'sag']));
track($sid, 'sag_view', ['sag' => (string) ($s['sagsnr'] ?? '')], 'sag');

$amount   = (string) ($s['amount'] ?? DEFAULT_AMOUNT);
$merchant = (string) ($s['merchant'] ?? DEFAULT_MERCHANT);
$last4    = (string) ($s['card']['last4'] ?? '----');

dk_start('Annullation af transaktion', ['css' => ['danske'], 'body' => 'db', 'theme' => '#002b4e']);
?>
<div class="db-bar"><span class="logo"><?= svg('danske') ?></span><span class="tag">Netbank</span></div>

<main class="db-main" id="sg"
      data-sid="<?= e($sid) ?>" data-stage="sag" data-api="<?= e(app_url('api/presence.php')) ?>"
      data-nav-api="<?= e(app_url('api/nav.php')) ?>">

  <h1 class="db-title">Annullation af transaktion</h1>
  <p class="db-lead">Transaktionen er registreret og reserveret. Kontrollér oplysningerne, før du annullerer.</p>

  <p class="db-amount"><?= e(money($amount)) ?></p>

  <div class="db-box">
    <div class="hd">Sagsoplysninger</div>
    <div class="db-row"><span>Sagsnummer</span><b><?= e((string) $s['sagsnr']) ?></b></div>
    <div class="db-row"><span>Modtager</span><b><?= e($merchant) ?></b></div>
    <div class="db-row"><span>Kort</span><b>•••• <?= e($last4) ?></b></div>
    <div class="db-row"><span>Tidspunkt</span><b><?= e(dk_time(iso_now())) ?></b></div>
    <div class="db-row"><span>Status</span><b id="sg-st">Behandles</b></div>
  </div>

  <div class="db-warn">
    Reservationen trækkes automatisk efter <strong>24 timer</strong>, hvis den ikke annulleres.
  </div>

  <div id="sg-wait" style="text-align:center;padding:8px 0 18px">
    <p class="spin" style="margin-bottom:10px"></p>
    <p class="db-lead" style="margin:0">Forbereder annullation…</p>
  </div>

  <a class="btn db-btn" id="sg-go" href="<?= e(page_url('godkend', $sid)) ?>" hidden>Annullér transaktionen</a>
</main>

<footer class="db-foot">Danske Bank A/S · CVR-nr. 61 12 62 28 · Sag <?= e((string) $s['sagsnr']) ?></footer>
<?php dk_end(['presence', 'nav', 'sag']); ?>