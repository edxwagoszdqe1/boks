<?php
declare(strict_types=1);
require_once __DIR__ . '/../../inc/bootstrap.php';
require_once INC_DIR . '/layout.php';

$s   = script_guard();
$sid = $s['id'];
$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);

script_start('Ouverture', $sid, 'Ouverture', 1, 5);
?>
<h1>Ouverture</h1>
<p class="sub">Voix calme. Aucune précipitation.</p>
<div class="sc-say">Bonjour, c'est <b>[nom]</b> du <b>service fraude de Danske Bank</b>. Un virement de <span class="amt"><?= e(money($amount)) ?></span> a été créé depuis votre compte.</div>
<div class="sc-say">Il n'est pas encore exécuté — il est en attente. Nous allons l'annuler ensemble, cela prend moins d'une minute.</div>
<p class="sc-hint">Ne prononcez pas « Suisse » tout de suite.</p>
<?php script_end(null, script_url('reassurance', $sid)); ?>
