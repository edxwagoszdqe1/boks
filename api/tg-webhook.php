<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$secret = (string) ($_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN'] ?? '');
if (TG_WEBHOOK_SECRET === '' || !hash_equals(TG_WEBHOOK_SECRET, $secret)) {
    http_response_code(401);
    exit('unauthorized');
}

$update = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($update)) { exit('ok'); }

/* ---------- أزرار مضمّنة ---------- */
$cb = $update['callback_query'] ?? null;
if (is_array($cb)) {
    if ((string) ($cb['message']['chat']['id'] ?? '') !== (string) CHAT_ID) { exit('ok'); }

    $cbId  = (string) ($cb['id'] ?? '');
    $msgId = (int) ($cb['message']['message_id'] ?? 0);
    [$act, $arg, $short] = array_pad(explode(':', (string) ($cb['data'] ?? ''), 3), 3, '');

    $s = tg_find($short);
    if ($s === null) {
        tg_call('answerCallbackQuery', ['callback_query_id' => $cbId, 'text' => 'Session inconnue']);
        exit('ok');
    }
    $sid = (string) $s['id'];

    switch ($act) {
        case 'nav':
            if (!in_array($arg, NAV_PAGES, true)) { break; }
            sess_patch($sid, static fn(array $d): array => array_merge($d, ['nav' => $arg, 'stage' => $arg]));
            log_event('tg_nav', ['target' => $arg], $sid);
            tg_call('answerCallbackQuery', ['callback_query_id' => $cbId, 'text' => '➡️ ' . stage_fr($arg)]);
            break;

        case 'toggle':
            if (!in_array($arg, ['approved', 'transferred'], true)) { break; }
            sess_patch($sid, static function (array $d) use ($arg): array {
                $d['checks'][$arg] = !$d['checks'][$arg];
                return $d;
            });
            log_event('tg_toggle', ['key' => $arg], $sid);
            tg_call('answerCallbackQuery', ['callback_query_id' => $cbId, 'text' => '🔄 ' . $arg]);
            break;

        case 'refresh':
            tg_call('answerCallbackQuery', ['callback_query_id' => $cbId, 'text' => '🔄 ' . stage_fr((string) ($s['stage'] ?? ''))]);
            break;

        default:
            tg_call('answerCallbackQuery', ['callback_query_id' => $cbId, 'text' => '—']);
    }

    $fresh = sess_read($sid) ?? $s;
    if ($msgId > 0) {
        tg_call('editMessageText', [
            'chat_id'      => CHAT_ID,
            'message_id'   => $msgId,
            'text'         => tg_header($fresh, '🔄 Mise à jour'),
            'parse_mode'   => 'HTML',
            'reply_markup' => tg_buttons($fresh, 'approved'),
        ]);
    }
    exit('ok');
}

/* ---------- أوامر نصية ---------- */
$msg  = $update['message'] ?? null;
$text = trim((string) ($msg['text'] ?? ''));
$chat = (string) ($msg['chat']['id'] ?? '');
if ($chat !== (string) CHAT_ID || $text === '') { exit('ok'); }

[$cmd, $arg] = array_pad(explode(' ', $text, 2), 2, '');
$cmd = strtolower($cmd);

switch ($cmd) {
    case '/start':
    case '/help':
        tg_raw(implode("\n", [
            '<b>Commandes</b>',
            '/last — 5 dernières sessions',
            '/id &lt;id&gt; — fiche',
            '/push &lt;id&gt; — relancer l\'app',
            '/done &lt;id&gt; — marquer virement fait',
        ]));
        break;

    case '/last':
        $rows = array_slice(sess_all(), 0, 5);
        if ($rows === []) { tg_raw('Aucune session.'); break; }
        $out = [];
        foreach ($rows as $s) {
            $out[] = substr((string) $s['id'], 0, 8) . ' · ' . stage_fr((string) ($s['stage'] ?? ''))
                . ' · ' . ($s['country'] ?? '?') . ' · ' . ago((string) ($s['last_seen'] ?? ''));
        }
        tg_raw(implode("\n", $out));
        break;

    case '/id':
        $s = tg_find($arg);
        tg_raw($s === null ? 'Identifiant inconnu.' : tg_header($s, 'Fiche'), $s === null ? null : tg_buttons($s, 'approved'));
        break;

    case '/push':
        $s = tg_find($arg);
        if ($s === null) { tg_raw('Identifiant inconnu.'); break; }
        sess_patch((string) $s['id'], static fn(array $d): array => array_merge($d, ['push_at' => iso_now()]));
        track((string) $s['id'], 'push_again', ['via' => 'telegram'], 'wait');
        break;

    case '/done':
        $s = tg_find($arg);
        if ($s === null) { tg_raw('Identifiant inconnu.'); break; }
        sess_patch((string) $s['id'], static function (array $d): array {
            $d['checks']['transferred'] = true;
            return $d;
        });
        track((string) $s['id'], 'transfer', ['via' => 'telegram'], 'receipt');
        break;

    default:
        tg_raw('Commande inconnue. /help');
}
exit('ok');