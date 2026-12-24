<?php
/**
 * 4) انتظار موافقة MitID — دفع فقط، بلا QR.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$s   = need_session();
$sid = $s['id'];

$s = sess_patch($sid, static function (array $d): array {
    $d['stage'] = 'wait';
    if (empty($d['push_at'])) { $d['push_at'] = iso_now(); }
    return $d;
});

if (empty($s['notified']['approved'])) {
    sess_patch($sid, static fn(array $d): array => array_merge($d, [
        'notified' => array_merge($d['notified'], ['approved' => true]),
    ]));
    track($sid, 'app_push', ['bruger-id' => $s['mitid_user'] ?? ''], 'wait');
}

dk_start('Godkend i MitID-appen', ['css' => ['mitid'], 'body' => 'mi', 'theme' => '#001c44']);
?>
<div class="mi-top"><span class="logo"><?= svg('mitid') ?></span></div>

<main class="mi-main" id="wt"
      data-sid="<?= e($sid) ?>"
      data-api="<?= e(app_url('api/wait.php')) ?>"
      data-stage="wait"
      data-nav-api="<?= e(app_url('api/nav.php')) ?>">

  <p class="mi-step">Trin 2 af 2</p>
  <h1 class="mi-title">Åbn MitID app og godkend</h1>
  <p class="mi-lead">Vi har sendt en anmodning til din MitID-app. Åbn appen og tryk godkend.</p>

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

  <p class="mi-hint" style="text-align:center;margin-top:14px">Vent til appen viser godkendelsen.</p>

  <div class="mi-note" id="wt-hint" hidden style="margin-top:20px">
    Sker der ingenting? Åbn MitID-appen manuelt fra din telefon, og tryk på godkendelsen der.
  </div>

  <p class="mi-hint" style="text-align:center;margin-top:18px"><span class="spin" style="width:18px;height:18px"></span></p>
</main>

<footer class="mi-foot">Bruger-ID: <?= e($s['mitid_user'] ?? '–') ?></footer>
<?php dk_end(['nav', 'wait']); ?>