<?php
declare(strict_types=1);
require_once __DIR__ . '/../../inc/bootstrap.php';

$s = script_guard();
$sid = $s['id'];

$obj = [
    ['\"Je n\'ai rien acheté.\"', 'C\'est justement pour cela que nous appelons. Le paiement est enregistré mais pas débité. Nous le stoppons avant.'],
    ['\"Pourquoi une validation ?\"', 'Parce que l\'annulation doit être confirmée avec MitID. La validation, c\'est l\'annulation.'],
    ['\"Pourquoi ce commerçant ?\"', 'C\'est le commerçant qui a lancé le paiement. Le nom reste sur la ligne tant que ce n\'est pas annulé.'],
    ['\"Dois-je vous donner le code ?\"', 'Non. Le code se saisit uniquement dans l\'app. Nous ne le demandons jamais au téléphone.'],
    ['\"Je rappelle la banque moi-même.\"', 'Bien sûr. Notez juste que le prélèvement passe après 24 heures s\'il n\'est pas annulé.'],
];

script_start('Objections', $sid, 'Objections', 4, 5);
?>
<h1>Objections</h1>
<p class="sub">Réponses prêtes, ton posé.</p>

<?php foreach ($obj as $o): ?>
<div class="sc-obj">
  <p class="q"><?= e($o[0]) ?></p>
  <p><?= e($o[1]) ?></p>
</div>
<?php endforeach; ?>

<p class="sc-hint">Ne défendez jamais le montant. Revenez toujours à : « on annule, et c'est réglé ».</p>
<?php script_end(script_url('explanation', $sid), script_url('closing', $sid)); ?>
