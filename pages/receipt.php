<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
require_once INC_DIR . '/page.php';

$s   = need_session();
$sid = $s['id'];

if (empty($s['ref'])) {
    $s = sess_patch($sid, static fn(array $d): array => array_merge($d, [
        'ref' => 'DK-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4))), 'stage' => 'receipt',
    ]));
}
$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);

dk_start('Overførslen er annulleret', ['css' => ['danske'], 'body' => 'db', 'theme' => '#002B4E']);
?>
<div class="db-bar"><span class="logo"><?= svg('danske') ?></span><span class="tag">Netbank</span></div>
<main class="db-main" style="text-align:center" data-sid="<?= e($sid) ?>" data-stage="receipt"
      data-nav-api="<?= e(app_url('api/nav.php')) ?>">
  <div class="db-tick">✓</div>
  <h1 class="db-title">Overførslen er annulleret</h1>
  <p class="db-lead">Annullationen er registreret på din konto.</p>
  <div class="db-ref"><?= e($s['ref']) ?></div>
  <div class="db-box" style="text-align:left">
    <div class="db-row"><span>Beløb</span><b><?= e(money($amount)) ?></b></div>
    <div class="db-row"><span>Status</span><b>Annulleret</b></div>
  </div>
  <p class="db-lead">Beløbet er tilbageført til din konto og kan bruges med det samme.</p>
  <a class="btn db-btn" href="<?= e(page_url('done', $sid)) ?>">Fortsæt</a>
</main>
<footer class="db-foot">Reference: <?= e($s['ref']) ?></footer>
<?php dk_end(['nav']); ?>