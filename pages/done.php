<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
require_once INC_DIR . '/page.php';

$s   = need_session();
$sid = $s['id'];
sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'done']));
log_event('done', [], $sid);

dk_start('Tak', ['css' => ['danske'], 'body' => 'db', 'theme' => '#002B4E']);
?>
<div class="db-bar"><span class="logo"><?= svg('danske') ?></span></div>
<main class="db-main" style="text-align:center;padding-top:60px">
  <div class="db-tick">✓</div>
  <h1 class="db-title">Tak</h1>
  <p class="db-lead">Overførslen er annulleret. Du kan lukke vinduet og vende tilbage til din e-Boks.</p>
</main>
<footer class="db-foot" style="text-align:center">Danske Bank A/S · CVR-nr. 61 12 62 28</footer>
<?php dk_end(); ?>