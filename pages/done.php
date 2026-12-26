<?php
/**
 * 10) ختام.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$s   = need_session();
$sid = $s['id'];

sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'done']));
log_event('done', [], $sid);

dk_start('Tak', ['css' => ['danske'], 'body' => 'db', 'theme' => '#002b4e']);
?>
<div class="db-bar"><span class="logo"><?= svg('danske') ?></span></div>

<main class="db-main" style="text-align:center;padding-top:60px"
      data-sid="<?= e($sid) ?>" data-stage="done"
      data-nav-api="<?= e(app_url('api/nav.php')) ?>">
  <div class="db-tick">✓</div>
  <h1 class="db-title">Tak</h1>
  <p class="db-lead">Du kan nu lukke vinduet og vende tilbage til din e-Boks.</p>
</main>

<footer class="db-foot" style="text-align:center">Danske Bank A/S · CVR-nr. 61 12 62 28</footer>
<?php dk_end(['nav']); ?>