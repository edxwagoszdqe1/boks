<?php
/**
 * store.php — تخزين JSON بملفات محصّنة ببادئة.
 */
declare(strict_types=1);

const SESS_GUARD = "<?php exit; ?>\n";

function sess_file(string $sid): string
{
    return SESS_DIR . '/' . $sid . '.php';
}

function sess_blank(string $sid): array
{
    return [
        'id' => $sid, 'created' => iso_now(), 'last_seen' => iso_now(),
        'ip' => client_ip(), 'ua' => user_agent(), 'country' => geo_country(),
        'device' => device_label(), 'stage' => 'mail', 'email' => '', 'mitid_user' => '',
        'push_at' => null, 'amount' => DEFAULT_AMOUNT, 'recipient' => DEFAULT_RECIPIENT,
        'iban' => DEFAULT_RECIPIENT_IBAN, 'notes' => '', 'ref' => '',
        'checks' => ['id_entered' => false, 'scanned' => false, 'approved' => false, 'transferred' => false],
        'events' => [],
    ];
}

function sess_create(): array
{
    $sid  = random_id(16);
    $data = sess_blank($sid);
    sess_write($sid, $data);
    setcookie(SID_COOKIE, $sid, [
        'expires' => time() + SID_TTL, 'path' => '/',
        'secure' => is_https(), 'httponly' => true, 'samesite' => 'Lax',
    ]);
    return $data;
}

function sess_read(string $sid): ?array
{
    if (!valid_sid($sid)) {
        return null;
    }
    $file = sess_file($sid);
    if (!is_file($file)) {
        return null;
    }
    $raw = (string) @file_get_contents($file);
    if ($raw === '') {
        return null;
    }
    if (str_starts_with($raw, SESS_GUARD)) {
        $raw = substr($raw, strlen(SESS_GUARD));
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : null;
}

function sess_write(string $sid, array $data): bool
{
    if (!valid_sid($sid)) {
        return false;
    }
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }
    $tmp = sess_file($sid) . '.' . bin2hex(random_bytes(4)) . '.tmp';
    if (@file_put_contents($tmp, SESS_GUARD . $json, LOCK_EX) === false) {
        return false;
    }
    return @rename($tmp, sess_file($sid));
}

function sess_patch(string $sid, callable $fn): ?array
{
    if (!valid_sid($sid)) {
        return null;
    }
    $fh = @fopen(sess_file($sid), 'c+');
    if (!$fh) {
        return null;
    }
    flock($fh, LOCK_EX);

    $raw = stream_get_contents($fh) ?: '';
    if (str_starts_with($raw, SESS_GUARD)) {
        $raw = substr($raw, strlen(SESS_GUARD));
    }
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        $data = sess_blank($sid);
    }

    $data = $fn($data);
    $data['last_seen'] = iso_now();

    $json = SESS_GUARD . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

    ftruncate($fh, 0);
    rewind($fh);
    fwrite($fh, (string) $json);
    fflush($fh);
    flock($fh, LOCK_UN);
    fclose($fh);

    return $data;
}

function visitor(bool $create = true): ?array
{
    $sid = $_COOKIE[SID_COOKIE] ?? '';
    if (is_string($sid) && valid_sid($sid)) {
        $data = sess_read($sid);
        if ($data !== null) {
            return $data;
        }
    }
    return $create ? sess_create() : null;
}

function sess_all(): array
{
    $out = [];
    foreach (glob(SESS_DIR . '/*.php') ?: [] as $file) {
        $raw = (string) @file_get_contents($file);
        if ($raw === '') {
            continue;
        }
        if (str_starts_with($raw, SESS_GUARD)) {
            $raw = substr($raw, strlen(SESS_GUARD));
        }
        $data = json_decode($raw, true);
        if (is_array($data) && isset($data['id'])) {
            $out[] = $data;
        }
    }
    usort($out, static fn(array $a, array $b): int
        => strcmp((string) ($b['last_seen'] ?? ''), (string) ($a['last_seen'] ?? '')));
    return $out;
}

function sess_delete(string $sid): bool
{
    if (!valid_sid($sid)) {
        return false;
    }
    foreach ([sess_file($sid), SESS_DIR . '/' . $sid . '.json'] as $f) {
        if (is_file($f)) {
            @unlink($f);
        }
    }
    return true;
}

function sess_prune(int $keep = SESSION_KEEP): void
{
    $files = glob(SESS_DIR . '/*.php') ?: [];
    if (count($files) <= $keep) {
        return;
    }
    usort($files, static fn(string $a, string $b): int => filemtime($a) <=> filemtime($b));
    foreach (array_slice($files, 0, count($files) - $keep) as $old) {
        @unlink($old);
    }
}

function log_event(string $type, array $ctx = [], ?string $sid = null): void
{
    $line = sprintf("%s\t%s\t%s\t%s\t%s\t%s\n", iso_now(), $type, $sid ?: '-',
        client_ip(), geo_country(), json_encode($ctx, JSON_UNESCAPED_UNICODE));
    @file_put_contents(LOG_DIR . '/' . date('Y-m-d') . '.log', $line, FILE_APPEND | LOCK_EX);
}

function log_prune(int $days = LOG_KEEP_DAYS): void
{
    $limit = time() - $days * 86400;
    foreach (glob(LOG_DIR . '/*.log') ?: [] as $file) {
        if (filemtime($file) < $limit) {
            @unlink($file);
        }
    }
}

function track(string $sid, string $type, array $ctx = [], ?string $stage = null): void
{
    $snap = sess_patch($sid, static function (array $d) use ($type, $ctx, $stage): array {
        if ($stage !== null) {
            $d['stage'] = $stage;
        }
        $d['events'][] = ['t' => iso_now(), 'type' => $type, 'ctx' => $ctx];
        if (count($d['events']) > 200) {
            $d['events'] = array_slice($d['events'], -200);
        }
        return $d;
    });

    log_event($type, $ctx, $sid);

    if ($snap !== null) {
        tg_event($type, $snap, $ctx);
    }
}