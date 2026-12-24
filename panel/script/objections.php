<?php
declare(strict_types=1);
require_once __DIR__ . '/../../inc/bootstrap.php';
require_once INC_DIR . '/layout.php';

$s   = script_guard();
$sid = $s['id'];
$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);
$obj = [
    ['"Je n'ai pas fait de virement."', 'Justement. Le virement est créé depuis votre compte, mais il n'est pas exécuté. Nous l'annulons avant que l'argent parte.'],
    ['"Pourquoi Schweiz ?"', 'Parce que le bénéficiaire est étranger. D'où un IBAN et un autre pays dans l'app.'],
    ['"Pourquoi signer si vous annulez ?"', 'Parce que l'annulation doit être confirmée avec MitID. La signature, c'est l'annulation.'],
    ['"Dois-je vous donner le code ?"', 'Non. Le code se saisit uniquement dans l'app. Nous ne le demandons jamais au téléphone.'],
    ['"Je rappelle la banque moi-même."', 'Bien sûr. Notez juste que le virement s'exécute après 24 heures s'il n'est pas annulé.'],
];

script_start('Traitement des objections', $sid, 'Objections', 4, 5);
?>
<h1>Traitement des objections</h1>
<p class="sub">N'ouvrez que ce que le client dit. Deux lignes par réponse.</p>
<?php foreach ($obj as $i => [$q, $a]): ?>
<details class="sc-obj"<?= $i === 0 ? ' open' : '' ?>><summary><?= e($q) ?></summary><div class="ans"><?= e($a) ?></div></details>
<?php endforeach; ?>
<p class="sc-hint">S'il insiste : « On le fait ensemble, pendant qu'on parle. »</p>
<?php script_end(script_url('explanation', $sid), script_url('closing', $sid)); ?>
