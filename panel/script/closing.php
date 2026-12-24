<?php
declare(strict_types=1);
require_once __DIR__ . '/../../inc/bootstrap.php';
require_once INC_DIR . '/layout.php';

$s   = script_guard();
$sid = $s['id'];
$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);
$ref = (string) ($s['ref'] ?? '');

script_start('Afslutning', $sid, 'Afslutning', 5, 5);
?>
<h1>Afslutning</h1>
<p class="sub">Luk pænt. Ingen løse ender.</p>
<div class="sc-say">Så er overførslen annulleret, og beløbet er tilbage på kontoen.<?php if ($ref !== ''): ?> Referencen er <b><?= e($ref) ?></b> — den står på kvitteringen.<?php endif; ?></div>
<div class="sc-say">Der er <b>ikke noget, du skal gøre nu.</b> Du kan lukke vinduet.</div>
<div class="sc-say">Skulle der komme noget igen, ringer vi bare. Hav en god dag.</div>
<p class="sc-hint">Sig «tilbage på kontoen», ikke «flyttet».</p>
<?php script_end(script_url('objections', $sid), null); ?>
