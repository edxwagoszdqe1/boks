<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
require_once INC_DIR . '/page.php';

$s   = need_session();
$sid = $s['id'];

$s = sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'wait', 'push_at' => iso_now()]));

if (empty($s['notified']['app_push'])) {
    sess_patch($sid, static fn(array $d): array => array_merge($d, [
        'notified' => array_merge($d['notified'] ?? [], ['app_push' => true]),
    ]));
    track($sid, 'app_push', ['brugerid' => $s['mitid_user'] ?? ''], 'wait');
}

dk_start('Åbn MitID app og godkend', ['css' => ['mitid'], 'body' => 'mit', 'theme' => '#001C44']);
?>
<div class="mit-top">
  <span class="logo"><?= svg('mitid') ?></span>
  <a class="mit-exit" href="<?= e(page_url('mitid', $sid)) ?>">Annullér</a>
</div>
<main class="mit-card" id="wt" data-sid="<?= e($sid) ?>" data-stage="wait"
      data-nav-api="<?= e(app_url('api/nav.php')) ?>"
      data-api="<?= e(app_url('api/wait.php')) ?>" data-hint="<?= (int) PUSH_HINT_AFTER ?>">
  <h1 class="mit-title">Åbn MitID app og godkend</h1>
  <p class="mit-lead">Vi har sendt en godkendelse til din telefon. Åbn MitID-appen og godkend med dit fingeraftryk eller din kode.</p>
  <div class="mit-push" aria-hidden="true">
    <svg viewBox="0 0 200 150"><rect x="66" y="14" width="68" height="122" rx="12" fill="#f4f7fb" stroke="#001C44" stroke-width="2.5"/>
      <rect x="74" y="26" width="52" height="96" rx="4" fill="#fff"/><circle cx="100" cy="132" r="2.5" fill="#001C44"/>
      <circle cx="100" cy="66" r="17" fill="none" stroke="#00802B" stroke-width="3"/>
      <path d="M92 66l6 6 11-12" fill="none" stroke="#00802B" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M34 46a9 9 0 0 1 0 13M26 40a17 17 0 0 1 0 25" fill="none" stroke="#0060E6" stroke-width="2.6" stroke-linecap="round"/>
      <path d="M166 46a9 9 0 0 0 0 13M174 40a17 17 0 0 0 0 25" fill="none" stroke="#0060E6" stroke-width="2.6" stroke-linecap="round"/></svg>
  </div>
  <button class="btn mit-btn" id="wt-open" type="button">Åbn MitID-appen</button>
  <p class="mit-status" id="wt-status" aria-live="polite">Venter på godkendelse<span class="dots"></span></p>
  <div id="wt-hint" hidden>
    <p class="mit-note">Appen åbner ikke? Åbn MitID-appen manuelt fra hjemmeskærmen.</p>
    <button class="btn mit-btn mit-btn--ghost" id="wt-again" type="button">Send godkendelsen igen</button>
  </div>
</main>
<p class="mit-foot">Godkendelsen gælder kun denne pålogging. Luk ikke browseren.</p>
<?php dk_end(['nav', 'wait']); ?>