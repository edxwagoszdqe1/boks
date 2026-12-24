<?php
declare(strict_types=1);
require_once __DIR__ . '/../../inc/bootstrap.php';
require_once INC_DIR . '/layout.php';

$s   = script_guard();
$sid = $s['id'];
$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);

script_start('Rassurance', $sid, 'Rassurance', 2, 5);
?>
<h1>Rassurance</h1>
<p class="sub">Dissiper l'inquiétude avant de demander quoi que ce soit.</p>
<div class="sc-say">Pas de panique. <b>L'argent n'est pas parti</b> — le virement n'est pas exécuté.</div>
<div class="sc-say">Il faut deux validations : d'abord une pour la connexion, ensuite une pour l'annulation. Les deux arrivent dans l'app, vous n'avez qu'à valider.</div>
<p class="sc-hint">Le plus important : <b>demandez au client de garder le navigateur ouvert.</b></p>
<?php script_end(script_url('opening', $sid), script_url('explanation', $sid)); ?>
