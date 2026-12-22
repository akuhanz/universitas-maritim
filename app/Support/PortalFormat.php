<?php

namespace App\Support;

use DateTimeInterface;

class PortalFormat
{
    private const MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public static function tanggal(?DateTimeInterface $date): string
    {
        if ($date === null) {
            return '';
        }

        $month = (int) $date->format('n');

        return $date->format('d').' '.self::MONTHS[$month].' '.$date->format('Y');
    }

    public static function bulan(int|string $yearMonth): string
    {
        [$year, $month] = array_map('intval', explode('-', (string) $yearMonth));

        return (self::MONTHS[$month] ?? '').' '.$year;
    }
}
