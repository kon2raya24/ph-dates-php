<?php

declare(strict_types=1);

namespace PhDevUtils\Dates;

final class Format
{
    private const TL_MONTHS = [
        'Enero', 'Pebrero', 'Marso', 'Abril', 'Mayo', 'Hunyo',
        'Hulyo', 'Agosto', 'Setyembre', 'Oktubre', 'Nobyembre', 'Disyembre',
    ];

    private const TL_DAYS = [
        'Linggo', 'Lunes', 'Martes', 'Miyerkules', 'Huwebes', 'Biyernes', 'Sabado',
    ];

    /**
     * Format a date in Filipino (Tagalog).
     *
     * @param array{style?: 'long'|'short'|'date'|'iso'} $opts
     */
    public static function filipino(\DateTimeInterface|string $date, array $opts = []): string
    {
        [$y, $m, $d, $dow] = self::parts($date);
        $style = $opts['style'] ?? 'long';

        if ($style === 'iso') {
            return sprintf('%04d-%02d-%02d', $y, $m, $d);
        }

        $month = self::TL_MONTHS[$m - 1];
        $day = self::TL_DAYS[$dow];
        $dayShort = substr($day, 0, 3);

        return match ($style) {
            'date'  => "{$d} ng {$month} {$y}",
            'short' => "{$dayShort}, {$d} {$month} {$y}",
            default => "{$day}, {$d} ng {$month} {$y}",
        };
    }

    public static function month(int $month): string
    {
        if ($month < 1 || $month > 12) {
            throw new \OutOfRangeException("month must be 1..12, got {$month}");
        }
        return self::TL_MONTHS[$month - 1];
    }

    public static function day(int $dayOfWeek): string
    {
        if ($dayOfWeek < 0 || $dayOfWeek > 6) {
            throw new \OutOfRangeException("dayOfWeek must be 0..6, got {$dayOfWeek}");
        }
        return self::TL_DAYS[$dayOfWeek];
    }

    /** @return array{0:int,1:int,2:int,3:int} year, month(1-12), day, dow(0=Sun) */
    private static function parts(\DateTimeInterface|string $date): array
    {
        if (is_string($date)) {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}/', $date)) {
                throw new \InvalidArgumentException("Invalid date string: {$date} (expected YYYY-MM-DD)");
            }
            [$y, $m, $d] = array_map('intval', explode('-', substr($date, 0, 10)));
            $dt = new \DateTimeImmutable($date);
        } else {
            $y = (int) $date->format('Y');
            $m = (int) $date->format('n');
            $d = (int) $date->format('j');
            $dt = $date;
        }
        $dow = (int) $dt->format('w');
        return [$y, $m, $d, $dow];
    }
}
