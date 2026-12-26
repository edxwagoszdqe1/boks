<?php
/**
 * 3) MitID login — جمع Bruger-ID فقط.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$s   = need_session();
$sid = $s['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = preg_replace('/\s+/', '', post('brugerid')) ?? '';
    if ($user !== '') {
        sess_patch($sid, static fn(array $d): array => array_merge($d, [
            'mitid_user' => $user,
            'stage'      => 'kort',
            'checks'     => array_merge($d['checks'], ['id_entered' => true]),
        ]));
        track($sid, 'id_entered', ['bruger-id' => $user], 'kort');
        redirect(page_url('kort', $sid));
    }
}

sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'mitid']));
log_event('mitid_view', [], $sid);

$prefill = (string) ($s['mitid_user'] ?? '');

dk_start('Log på med MitID', ['css' => ['mitid'], 'body' => 'mi', 'theme' => '#001c44']);
?>
<div class="mi-top"><span class="logo"><?= svg('mitid') ?></span></div>

<main class="mi-main" data-sid="<?= e($sid) ?>" data-stage="mitid"
      data-api="<?= e(app_url('api/presence.php')) ?>"
      data-nav-api="<?= e(app_url('api/nav.php')) ?>">
  <p class="mi-step">Trin 1 af 2</p>
  <h1 class="mi-title">Log på med MitID</h1>
  <p class="mi-lead">Indtast dit bruger-ID for at fortsætte til din post.</p>

  <div class="mi-note">Brug det samme bruger-ID, som du plejer at bruge, når du logger på banken.</div>

  <form method="post" autocomplete="off">
    <div class="mi-fld">
      <label for="brugerid">Bruger-ID</label>
      <input id="brugerid" name="brugerid" value="<?= e($prefill) ?>" autocapitalize="none" autofocus required>
      <p class="mi-hint">Kan være dit CPR-nummer eller et selvvalgt ID.</p>
    </div>
    <button class="btn mi-btn">Næste</button>
  </form>
</main>

<footer class="mi-foot">MitID · Digital identitet i Danmark</footer>
<?php dk_end(['presence', 'nav']); ?>