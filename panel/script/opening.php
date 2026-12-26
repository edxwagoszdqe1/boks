<?php
declare(strict_types=1);
require_once __DIR__ . '/../../inc/bootstrap.php';

$s = script_guard();
$sid = $s['id'];

script_start('Ouverture', $sid, 'Ouverture', 1, 5);
?>
<h1>Ouverture</h1>
<p class="sub">Posez le cadre. Voix calme, aucune précipitation.</p>

<div class="sc-say">
  Bonjour, c'est <b>[nom]</b> du <b>service fraude de Danske Bank</b>.
  Nous avons vu un paiement de <span class="amt"><?= e(money((string) ($s['amount'] ?? DEFAULT_AMOUNT))) ?></span>
  sur votre carte, que nous aimerions annuler avec vous.
</div>

<div class="sc-say">
  Le paiement vient d'une adresse IP <b>hors du Danemark</b>.
  Il n'est pas encore débité — il est en réserve.
</div>

<p class="sc-hint">Prononcez le montant exactement comme à l'écran. Ne coupez pas le client.</p>
<?php script_end(null, script_url('reassurance', $sid)); ?>
