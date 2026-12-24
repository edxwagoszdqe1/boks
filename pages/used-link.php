<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
log_event('error', ['type' => 'used']);

dk_start('Linket er brugt', ['css' => ['eboks'], 'body' => 'eb']);
?>
<div class="eb-top"><span class="logo"><?= svg('eboks') ?></span></div>
<main class="eb-main">
  <div class="eb-card">
    <h1 class="eb-title">Linket er allerede brugt</h1>
    <p class="eb-lead">Der er allerede logget på fra dette link. Åbn e-Boks igen for at se din post.</p>
    <a class="eb-alt" href="https://www.eboks.dk">Til e-Boks</a>
  </div>
</main>
<footer class="eb-foot">e-Boks A/S</footer>
<?php dk_end(); ?>