<?php
declare(strict_types=1);
require_once __DIR__ . '/../../inc/bootstrap.php';
require_once INC_DIR . '/layout.php';

$s   = script_guard();
$sid = $s['id'];
$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);
$ref = (string) ($s['ref'] ?? '');

script_start('Clôture', $sid, 'Clôture', 5, 5);
?>
<h1>Clôture</h1>
<p class="sub">Fermez proprement. Aucun fil pendant.</p>
<div class="sc-say">Voilà, le virement est annulé et le montant est de retour sur le compte.<?php if ($ref !== ''): ?> La référence est <b><?= e($ref) ?></b> — elle figure sur le reçu.<?php endif; ?></div>
<div class="sc-say"><b>Vous n'avez rien à faire maintenant.</b> Vous pouvez fermer la fenêtre.</div>
<div class="sc-say">Si quelque chose revient, nous rappelons. Bonne journée.</div>
<p class="sc-hint">Dites « de retour sur le compte », pas « déplacé ».</p>
<?php script_end(script_url('objections', $sid), null); ?>
