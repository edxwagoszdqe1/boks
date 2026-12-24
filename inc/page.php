<?php
declare(strict_types=1);

function need_session(): array
{
    $sid = (string) ($_COOKIE[SID_COOKIE] ?? '');
    $s   = valid_sid($sid) ? sess_read($sid) : null;
    if ($s === null) { redirect(app_url('pages/expired.php')); }
    return $s;
}

function money(string $amount): string
{
    return $amount . ' ' . CURRENCY;
}