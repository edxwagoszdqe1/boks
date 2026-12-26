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
  La page va vous demander d'ouvrir l'application MitID.
  <b>Aucune notification n'arrive pour une carte</b> — c'est normal, il faut ouvrir l'app soi-même.
</div>

<div class="sc-say">
  Vous appuyez sur <b>Åbn MitID app</b>, puis vous validez avec votre empreinte.
  Vous n'avez <b>rien</b> à m'envoyer.
</div>

<div class="sc-say">
  Dès que c'est validé, la page bascule toute seule.
</div>

<p class="sc-hint">Ne dites pas « payez ». Dites « validez l'annulation ».</p>
<?php script_end(script_url('reassurance', $sid), script_url('objections', $sid)); ?>
