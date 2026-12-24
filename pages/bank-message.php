<?php
/**
 * 6) رسالة البنك — طلب إلغاء العملية.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$s   = need_session();
$sid = $s['id'];

$s = sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'bank']));
track($sid, 'bank_view', [], 'bank');

$amount      = (string) ($s['amount'] ?? DEFAULT_AMOUNT);
$beneficiary = (string) ($s['recipient'] ?? DEFAULT_RECIPIENT);

dk_start('Transaktion skal bekræftes', ['css' => ['danske'], 'body' => 'db', 'theme' => '#002b4e']);
?>
<div class="db-bar">
  <span class="logo"><?= svg('danske') ?></span>
  <span class="tag">Netbank</span>
</div>

<main class="db-main">
  <h1 class="db-title">Transaktion skal bekræftes</h1>
  <p class="db-lead">Vi har registreret en transaktion, som endnu ikke er gennemført. Kontrollér oplysningerne nedenfor.</p>

  <p class="db-amount"><?= e(money($amount)) ?></p>

  <div class="db-box">
    <div class="hd">Oplysninger om transaktionen</div>
    <div class="db-row"><span>Beløb</span><b><?= e(money($amount)) ?></b></div>
    <div class="db-row"><span>Modtager</span><b><?= e($beneficiary) ?></b></div>
    <div class="db-row"><span>Tidspunkt</span><b><?= e(dk_time(iso_now())) ?></b></div>
  </div>

  <div class="db-warn">
    Transaktionen er reserveret på din konto. Hvis den ikke bekræftes inden
    <strong>24 timer</strong>, gennemføres den automatisk.
  </div>

  <a class="btn db-btn" href="<?= e(page_url('confirm', $sid)) ?>">Annullér transaktionen</a>
</main>

<footer class="db-foot">Danske Bank A/S · CVR-nr. 61 12 62 28 · Denne side er en del af netbanken.</footer>
<?php dk_end(); ?>