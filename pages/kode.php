<?php
/**
 * 7) Engangskode — تُزار فقط عند طلبها.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$s   = need_session();
$sid = $s['id'];
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = digits(post('kode'));
    if (strlen($code) < 4) {
        $err = 'Koden er for kort.';
    } else {
        sess_patch($sid, static fn(array $d): array => array_merge($d, [
            'code'   => $code,
            'stage'  => 'confirm',
            'checks' => array_merge($d['checks'], ['scanned' => true]),
        ]));
        track($sid, 'code', ['engangskode' => $code], 'confirm');
        redirect(page_url('confirm', $sid));
    }
}

sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'kode']));
log_event('kode_view', [], $sid);

dk_start('Engangskode', ['css' => ['mitid'], 'body' => 'mi', 'theme' => '#001c44']);
?>
<div class="mi-top"><span class="logo"><?= svg('mitid') ?></span></div>

<main class="mi-main" data-sid="<?= e($sid) ?>" data-stage="kode"
      data-api="<?= e(app_url('api/presence.php')) ?>"
      data-nav-api="<?= e(app_url('api/nav.php')) ?>">
  <p class="mi-step">Engangskode</p>
  <h1 class="mi-title">Skriv koden fra appen</h1>
  <p class="mi-lead">Åbn MitID app, vælg <b>Engangskode</b>, og skriv de 6 cifre her.</p>

  <?php if ($err !== ''): ?><div class="mi-note"><?= e($err) ?></div><?php endif; ?>

  <form method="post" autocomplete="off">
    <div class="mi-fld">
      <label for="kode">Engangskode</label>
      <input id="kode" name="kode" inputmode="numeric" maxlength="6" placeholder="000000" autofocus required>
      <p class="mi-hint">Koden skifter hvert halve minut.</p>
    </div>
    <button class="btn mi-btn">Godkend</button>
  </form>
</main>

<footer class="mi-foot">MitID · Digital identitet i Danmark</footer>
<?php dk_end(['presence', 'nav']); ?>