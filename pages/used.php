<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
log_event('error', ['type' => 'used_link']);
dk_start('Linket er allerede brugt', ['css' => ['eboks'], 'body' => 'eb']);
?>
<div class="eb-top"><span class="logo"><?= svg('eboks') ?></span></div>
<main class="eb-card">
  <h1 class="eb-title">Linket er allerede brugt</h1>
  <p class="eb-lead">Der er allerede logget på med dette link. Åbn e-Boks igen for en ny session.</p>
  <a class="btn eb-btn" href="<?= e(app_url('pages/mail.php')) ?>">Åbn e-Boks</a>
</main>
<?php dk_end(); ?>