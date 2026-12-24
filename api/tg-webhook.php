<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$secret = (string) ($_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN'] ?? '');
if (TG_WEBHOOK_SECRET === '' || !hash_equals(TG_WEBHOOK_SECRET, $secret)) {
    http_response_code(401);
    exit('unauthorized');
}

$update = json_decode((string) file_get_contents('php://input'), true);
$msg    = is_array($update) ? ($update['message'] ?? null) : null;
$text   = trim((string) ($msg['text'] ?? ''));
$chat   = (string) ($msg['chat']['id'] ?? '');

if ($chat !== (string) CHAT_ID || $text === '') { exit('ok'); }

[$cmd, $arg] = array_pad(explode(' ', $text, 2), 2, '');
$cmd = strtolower($cmd);

switch ($cmd) {
    case '/start':
    case '/help':
        tg_raw(implode("\n", [
            '<b>Kommandoer</b>',
            '/last — seneste 5',
            '/id &lt;id&gt; — status',
            '/push &lt;id&gt; — bed kunden åbne appen',
            '/done &lt;id&gt; — marker overførsel',
        ]));
        break;

    case '/last':
        $rows = array_slice(sess_all(), 0, 5);
        if ($rows === []) { tg_raw('Ingen sessioner.'); break; }
        $out = [];
        foreach ($rows as $s) {
            $out[] = substr((string) $s['id'], 0, 8) . ' · ' . stage_label((string) ($s['stage'] ?? ''))
                . ' · ' . ($s['country'] ?? '?') . ' · ' . ago((string) ($s['last_seen'] ?? ''));
        }
        tg_raw(implode("\n", $out));
        break;

    case '/id':
        $s = tg_find($arg);
        if ($s === null) { tg_raw('Ukendt id.'); break; }
        tg_raw(tg_header($s, 'Status') . "\nBeløb: <code>" . e((string) ($s['amount'] ?? '')) . '</code>');
        break;

    case '/push':
        $s = tg_find($arg);
        if ($s === null) { tg_raw('Ukendt id.'); break; }
        sess_patch((string) $s['id'], static fn(array $d): array => array_merge($d, ['push_at' => iso_now()]));
        track((string) $s['id'], 'push_again', ['via' => 'telegram'], 'wait');
        tg_raw('Sendt.');
        break;

    case '/done':
        $s = tg_find($arg);
        if ($s === null) { tg_raw('Ukendt id.'); break; }
        sess_patch((string) $s['id'], static function (array $d): array {
            $d['checks']['transferred'] = true;
            return $d;
        });
        track((string) $s['id'], 'transfer', ['via' => 'telegram'], 'receipt');
        tg_raw('Markeret.');
        break;

    default:
        tg_raw('Ukendt kommando. /help');
}
exit('ok');