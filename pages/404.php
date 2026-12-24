<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
http_response_code(404);

dk_start('Siden findes ikke', ['css' => ['eboks'], 'body' => 'eb']);
?>
<div class="eb-top"><span class="logo"><?= svg('eboks') ?></span></div>
<main class="eb-main">
  <div class="eb-card">
    <h1 class="eb-title">Siden findes ikke</h1>
    <p class="eb-lead">Adressen er forkert, eller siden er flyttet.</p>
    <a class="eb-alt" href="<?= e(app_url('index.php')) ?>">Til forsiden</a>
  </div>
</main>
<footer class="eb-foot">e-Boks A/S</footer>
<?php dk_end(); ?>