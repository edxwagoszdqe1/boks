<?php
/**
 * 9) إيصال.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$s   = need_session();
$sid = $s['id'];

if (empty($s['ref'])) {
    $s = sess_patch($sid, static fn(array $d): array => array_merge($d, [
        'ref' => (string) (($d['sagsnr'] ?? '') ?: 'DK-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4)))),
    ]));
}

sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'receipt']));
log_event('receipt_view', [], $sid);

$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);

dk_start('Transaktionen er annulleret', ['css' => ['danske'], 'body' => 'db', 'theme' => '#002b4e']);
?>
<div class="db-bar"><span class="logo"><?= svg('danske') ?></span><span class="tag">Netbank</span></div>

<main class="db-main" style="text-align:center"
      data-stage="receipt" data-sid="<?= e($sid) ?>" data-nav-api="<?= e(app_url('api/nav.php')) ?>">
  <div class="db-tick">✓</div>
  <h1 class="db-title">Transaktionen er annulleret</h1>
  <p class="db-lead">Annullationen er registreret på din konto.</p>

  <div class="db-ref"><?= e((string) $s['ref']) ?></div>

  <div class="db-box" style="text-align:left">
    <div class="db-row"><span>Beløb</span><b><?= e(money($amount)) ?></b></div>
    <div class="db-row"><span>Status</span><b>Annulleret</b></div>
    <div class="db-row"><span>Modtager</span><b><?= e((string) ($s['merchant'] ?? DEFAULT_MERCHANT)) ?></b></div>
  </div>

  <a class="btn db-btn" href="<?= e(page_url('done', $sid)) ?>">Fortsæt</a>
</main>

<footer class="db-foot">Gem gerne kvitteringen. Reference: <?= e((string) $s['ref']) ?></footer>
<?php dk_end(['nav']); ?>