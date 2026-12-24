<?php
declare(strict_types=1);
require_once __DIR__ . '/../../inc/bootstrap.php';

$s = script_guard();
$sid = $s['id'];

script_start('Expliquer', $sid, 'Approbation', 3, 5);
?>
<h1>Expliquer l'approbation</h1>
<p class="sub">Rendez l'étape suivante prévisible.</p>

<div class="sc-say">
  Nous envoyons maintenant l'annulation à votre app MitID.
  <b>Vous allez recevoir une notification dans quelques secondes.</b>
</div>

<div class="sc-say">
  Vous <b>appuyez simplement pour ouvrir</b>, puis vous approuvez avec votre empreinte ou votre code.
  Vous n'avez <b>rien</b> à m'envoyer.
</div>

<div class="sc-say">
  Dès que vous avez approuvé, la page bascule toute seule. Nous avons terminé.
</div>

<p class="sc-hint">Ne répétez pas le montant ici. Le focus est sur l'action, pas sur le chiffre.</p>
<?php script_end(script_url('reassurance', $sid), script_url('objections', $sid)); ?>
