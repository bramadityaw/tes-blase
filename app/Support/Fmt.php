<?php

namespace App\Support;

use Carbon\Carbon;

class Fmt
{
    public static function rupiah($amount)
    {
        return 'Rp. ' . number_format($amount, 2, ',', '.');
    }
    public static function tanggal(string $date)
    {
        return Carbon::parse($date)->translatedFormat('l, j F Y');
    }
}
