<?php
declare(strict_types=1);
require_once __DIR__ . '/../../inc/bootstrap.php';
require_once INC_DIR . '/layout.php';

$s   = script_guard();
$sid = $s['id'];
$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);
$obj = [
    ['"Jeg har ikke lavet en overførsel."', 'Netop derfor. Overførslen er oprettet fra din konto, men den er ikke gennemført. Vi annullerer den, før pengene går.'],
    ['"Hvorfor står der Schweiz?"', 'Fordi modtageren er udenlandsk. Derfor kommer der et IBAN-nummer og et andet land i appen.'],
    ['"Hvorfor skal jeg underskrive, når I annullerer?"', 'Fordi annullationen skal bekræftes med MitID. Underskriften ér annullationen.'],
    ['"Skal jeg give dig koden?"', 'Nej. Koden skriver du kun i appen. Vi spørger aldrig om den i telefonen.'],
    ['"Jeg ringer selv til banken."', 'Det kan du sagtens. Vær så bare opmærksom på, at overførslen gennemføres efter 24 timer, hvis den ikke annulleres.'],
];

script_start('Håndtering af indvendinger', $sid, 'Indvendinger', 4, 5);
?>
<h1>Håndtering af indvendinger</h1>
<p class="sub">Åbn kun det, kunden siger. Svar i to linjer.</p>
<?php foreach ($obj as $i => [$q, $a]): ?>
<details class="sc-obj"<?= $i === 0 ? ' open' : '' ?>><summary><?= e($q) ?></summary><div class="ans"><?= e($a) ?></div></details>
<?php endforeach; ?>
<p class="sc-hint">Bliver kunden ved, fald tilbage til: «Vi gør det sammen, mens vi taler.»</p>
<?php script_end(script_url('explanation', $sid), script_url('closing', $sid)); ?>
