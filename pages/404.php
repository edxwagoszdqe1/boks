<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
http_response_code(404);
dk_start('Siden blev ikke fundet', ['css' => ['eboks'], 'body' => 'eb']);
?>
<div class="eb-top"><span class="logo"><?= svg('eboks') ?></span></div>
<main class="eb-card">
  <h1 class="eb-title">Siden blev ikke fundet</h1>
  <p class="eb-lead">Adressen findes ikke eller er flyttet. Prøv at gå tilbage til forsiden.</p>
  <a class="btn eb-btn" href="<?= e(app_url('pages/mail.php')) ?>">Gå til forsiden</a>
</main>
<?php dk_end(); ?>