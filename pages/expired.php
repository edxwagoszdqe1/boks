<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
log_event('error', ['type' => 'expired']);

dk_start('Sessionen er udløbet', ['css' => ['eboks'], 'body' => 'eb']);
?>
<div class="eb-top"><span class="logo"><?= svg('eboks') ?></span></div>
<main class="eb-main">
  <div class="eb-card">
    <h1 class="eb-title">Sessionen er udløbet</h1>
    <p class="eb-lead">Af sikkerhedshensyn er din session lukket. Log på igen for at fortsætte.</p>
    <a class="btn eb-btn" href="<?= e(app_url('index.php')) ?>">Start forfra</a>
  </div>
</main>
<footer class="eb-foot">e-Boks A/S</footer>
<?php dk_end(); ?>