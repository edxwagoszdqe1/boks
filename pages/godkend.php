<?php
/**
 * 6) الموافقة — فتح التطبيق والمصاقة فقط.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$s   = need_session();
$sid = $s['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    sess_patch($sid, static fn(array $d): array => array_merge($d, [
        'stage'  => 'confirm',
        'checks' => array_merge($d['checks'], ['scanned' => true]),
    ]));
    track($sid, 'swipe', ['trin' => 'godkendt'], 'confirm');
    redirect(page_url('confirm', $sid));
}

sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'godkend']));
track($sid, 'godkend_view', [], 'godkend');

$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);

dk_start('Godkend i MitID-appen', ['css' => ['mitid'], 'body' => 'mi', 'theme' => '#001c44']);
?>
<div class="mi-top"><span class="logo"><?= svg('mitid') ?></span></div>

<main class="mi-main" data-sid="<?= e($sid) ?>" data-stage="godkend"
      data-api="<?= e(app_url('api/presence.php')) ?>"
      data-nav-api="<?= e(app_url('api/nav.php')) ?>">
  <p class="mi-step">Sidste trin</p>
  <h1 class="mi-title">Åbn MitID app og godkend</h1>
  <p class="mi-lead">Du får ingen notifikation ved annullation af en betaling. Åbn appen manuelt og godkend annullationen.</p>

  <svg class="mi-phone" viewBox="0 0 116 200" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <rect x="10" y="6" width="96" height="188" rx="14" fill="#001c44"/>
    <rect x="17" y="20" width="82" height="160" rx="6" fill="#fff"/>
    <rect x="46" y="12" width="24" height="4" rx="2" fill="#64748b"/>
    <circle cx="58" cy="72" r="19" fill="#e7f6ec"/>
    <path d="M49 72l7 7 13-15" fill="none" stroke="#00802b" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
    <rect x="30" y="104" width="56" height="7" rx="3.5" fill="#e2e8f0"/>
    <rect x="38" y="120" width="40" height="7" rx="3.5" fill="#e2e8f0"/>
    <rect x="30" y="146" width="56" height="20" rx="10" fill="#0060e6"/>
  </svg>

  <a class="btn mi-btn" href="mitid://">Åbn MitID app</a>

  <div class="mi-note" style="margin-top:16px">
    I appen: tryk godkend og brug dit fingeraftryk eller din kode.
    Beløbet er <b><?= e(money($amount)) ?></b>. Du skal ikke sende noget til os.
  </div>

  <div id="qr" class="mi-qr" data-api="<?= e(app_url('api/qr.php')) ?>" data-sid="<?= e($sid) ?>" hidden>
    <p class="mi-hint">Vælger appen QR i stedet, scan denne:</p>
    <img id="qr-img" alt="QR" style="width:180px;margin:0 auto 14px;display:block">
  </div>

  <form method="post" style="margin-top:16px">
    <button class="btn mi-btn out">Godkend</button>
  </form>

  <p class="mi-hint" style="text-align:center;margin-top:14px">Bruger-ID: <?= e((string) ($s['mitid_user'] ?? '–')) ?></p>
</main>

<footer class="mi-foot">MitID · Digital identitet i Danmark</footer>
<?php dk_end(['presence', 'nav', 'qr']); ?>