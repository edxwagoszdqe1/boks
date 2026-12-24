<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
require_once INC_DIR . '/page.php';

$s   = need_session();
$sid = $s['id'];
$s = sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'bank']));
track($sid, 'bank_view', [], 'bank');

$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);
$name   = (string) ($s['recipient'] ?? DEFAULT_RECIPIENT);

dk_start('Der er oprettet en overførsel', ['css' => ['danske'], 'body' => 'db', 'theme' => '#002B4E']);
?>
<div class="db-bar"><span class="logo"><?= svg('danske') ?></span><span class="tag">Netbank</span></div>
<main class="db-main" data-sid="<?= e($sid) ?>" data-stage="bank" data-nav-api="<?= e(app_url('api/nav.php')) ?>">
  <h1 class="db-title">Der er oprettet en overførsel</h1>
  <p class="db-lead">Overførslen er oprettet fra din konto. Kender du den ikke, skal den annulleres.</p>
  <p class="db-amount"><?= e(money($amount)) ?></p>
  <div class="db-box">
    <div class="hd">Overførslen</div>
    <div class="db-row"><span>Beløb</span><b><?= e(money($amount)) ?></b></div>
    <div class="db-row"><span>Modtager</span><b><?= e($name) ?></b></div>
    <div class="db-row"><span>Type</span><b>Udenlandsk overførsel</b></div>
    <div class="db-row"><span>Oprettet</span><b><?= e(dk_time(iso_now())) ?></b></div>
    <div class="db-row"><span>Fra konto</span><b>•••• 4471</b></div>
  </div>
  <div class="db-warn">Annullerer du ikke inden <strong>24 timer</strong>, gennemføres overførslen automatisk.</div>
  <a class="btn db-btn" href="<?= e(page_url('confirm', $sid)) ?>">Annullér overførslen</a>
</main>
<footer class="db-foot">Danske Bank A/S · CVR-nr. 61 12 62 28</footer>
<?php dk_end(['nav']); ?>