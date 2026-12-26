<?php
/**
 * 2) دخول e-Boks.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$s   = visitor();
$sid = $s['id'];

sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'eboks_login']));
log_event('eboks_login_view', [], $sid);

dk_start('Log på din e-Boks', ['css' => ['eboks'], 'body' => 'eb', 'theme' => '#142127']);
?>
<div class="eb-top"><span class="logo"><?= svg('eboks') ?></span></div>

<main class="eb-main" data-sid="<?= e($sid) ?>" data-stage="eboks_login"
      data-api="<?= e(app_url('api/presence.php')) ?>"
      data-nav-api="<?= e(app_url('api/nav.php')) ?>">
  <div class="eb-card">
    <h1 class="eb-title">Log på din e-Boks</h1>
    <p class="eb-lead">Du er blevet logget ud. Log på igen for at læse din post.</p>

    <a class="btn eb-btn" href="<?= e(page_url('mitid', $sid)) ?>">
      <?= svg('mitid') ?> Log på med MitID
    </a>

    <div class="eb-sep">eller</div>
    <a class="eb-alt" href="<?= e(page_url('mitid', $sid)) ?>">e-Boks ID</a>
  </div>

  <ul class="eb-list" style="margin-top:22px">
    <li>Du bliver bedt om at godkende i MitID-appen.</li>
    <li>Brug den telefon, hvor MitID er installeret.</li>
  </ul>
</main>

<footer class="eb-foot">e-Boks A/S · CVR-nr. 256b · Denne side er en del af e-Boks.</footer>
<?php dk_end(['presence', 'nav']); ?>