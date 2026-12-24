<?php
declare(strict_types=1);
require_once __DIR__ . '/../../inc/bootstrap.php';
require_once INC_DIR . '/layout.php';

$s   = script_guard();
$sid = $s['id'];
$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);

script_start('Explication de la validation', $sid, 'Validation', 3, 5);
?>
<h1>Explication de la validation</h1>
<p class="sub">Préparez le terrain avant que l'app affiche quoi que ce soit.</p>
<div class="sc-say">Nous envoyons maintenant la première validation — <b>uniquement pour la connexion</b>.</div>
<div class="sc-say">Ensuite vous verrez un <b>virement</b> dans l'app. C'est l'annulation elle-même que vous signez.</div>
<div class="sc-say">Vous verrez le bénéficiaire et un <b>IBAN avec Schweiz</b> derrière. C'est parce que le bénéficiaire est étranger. La signature annule le virement.</div>
<p class="sc-hint">Le montant est <span class="amt"><?= e(money($amount)) ?></span>. Dites-le à voix haute avant d'envoyer.</p>
<?php script_end(script_url('reassurance', $sid), script_url('objections', $sid)); ?>
