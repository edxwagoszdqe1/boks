<?php
declare(strict_types=1);
require_once __DIR__ . '/../../inc/bootstrap.php';

$s = script_guard();
$sid = $s['id'];

script_start('Rassurer', $sid, 'Rassurer', 2, 5);
?>
<h1>Rassurer</h1>
<p class="sub">Retirez l'inquiétude avant de demander quoi que ce soit.</p>

<div class="sc-say">
  Aucune raison de paniquer. <b>Le compte est bloqué pour cette transaction</b> —
  l'argent n'est pas encore parti.
</div>

<div class="sc-say">
  Nous allons simplement l'annuler ensemble. Moins d'une minute, et tout revient en place.
</div>

<p class="sc-hint">Le plus important : <b>demandez au client de laisser le navigateur ouvert.</b> Onglet fermé = tout est à refaire.</p>
<?php script_end(script_url('opening', $sid), script_url('explanation', $sid)); ?>
