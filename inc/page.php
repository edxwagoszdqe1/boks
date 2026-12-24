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

function parse_dk(string $v): float
{
    return (float) str_replace(',', '.', str_replace(['.', ' '], '', $v));
}

function dk_num(float $n): string
{
    return number_format($n, 2, ',', '.');
}

function chf_of(string $amount): string
{
    return dk_num(parse_dk($amount) / (float) DEFAULT_RATE);
}

function total_of(string $amount): string
{
    return dk_num(parse_dk($amount) + parse_dk(DEFAULT_FEE));
}