<?php

declare(strict_types=1);

namespace PhDevUtils\Dates;

use PhDevUtils\Holidays;

final class BusinessDays
{
    /**
     * @param array{
     *   saturdayIsBusinessDay?: bool,
     *   sundayIsBusinessDay?: bool,
     *   extraNonBusinessDates?: list<string>,
     *   excludeSpecialWorking?: bool,
     * } $opts
     */
    public static function isBusinessDay(\DateTimeInterface|string $date, array $opts = []): bool
    {
        $iso = self::toIso($date);
        $dow = (int) self::fromIso($iso)->format('w'); // 0 = Sun, 6 = Sat

        if ($dow === 0 && empty($opts['sundayIsBusinessDay'])) return false;
        if ($dow === 6 && empty($opts['saturdayIsBusinessDay'])) return false;

        if (!empty($opts['extraNonBusinessDates']) && in_array($iso, $opts['extraNonBusinessDates'], true)) {
            return false;
        }

        $types = !empty($opts['excludeSpecialWorking'])
            ? ['regular', 'special_non_working', 'special_working']
            : ['regular', 'special_non_working'];
        if (Holidays::isHoliday($iso, ['types' => $types])) return false;

        return true;
    }

    /** Add N business days; N may be negative. */
    public static function addBusinessDays(\DateTimeInterface|string $date, int $n, array $opts = []): string
    {
        $cur = self::toIso($date);
        $step = $n >= 0 ? 1 : -1;
        $remaining = abs($n);
        while ($remaining > 0) {
            $cur = self::addDays($cur, $step);
            if (self::isBusinessDay($cur, $opts)) {
                $remaining--;
            }
        }
        return $cur;
    }

    public static function subBusinessDays(\DateTimeInterface|string $date, int $n, array $opts = []): string
    {
        return self::addBusinessDays($date, -$n, $opts);
    }

    public static function businessDaysBetween(
        \DateTimeInterface|string $start,
        \DateTimeInterface|string $end,
        array $opts = [],
    ): int {
        $a = self::toIso($start);
        $b = self::toIso($end);
        $sign = $a <= $b ? 1 : -1;
        [$lo, $hi] = $sign === 1 ? [$a, $b] : [$b, $a];
        $count = 0;
        $cur = $lo;
        while ($cur <= $hi) {
            if (self::isBusinessDay($cur, $opts)) {
                $count++;
            }
            $cur = self::addDays($cur, 1);
        }
        return $count * $sign;
    }

    public static function nextBusinessDay(\DateTimeInterface|string $from, array $opts = []): string
    {
        return self::addBusinessDays($from, 1, $opts);
    }

    public static function previousBusinessDay(\DateTimeInterface|string $from, array $opts = []): string
    {
        return self::addBusinessDays($from, -1, $opts);
    }

    private static function toIso(\DateTimeInterface|string $date): string
    {
        if (is_string($date)) {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}/', $date)) {
                throw new \InvalidArgumentException("Invalid date string: {$date} (expected YYYY-MM-DD)");
            }
            return substr($date, 0, 10);
        }
        return $date->format('Y-m-d');
    }

    private static function fromIso(string $iso): \DateTimeImmutable
    {
        return new \DateTimeImmutable($iso);
    }

    private static function addDays(string $iso, int $n): string
    {
        $d = self::fromIso($iso);
        return $d->modify(($n >= 0 ? '+' : '') . $n . ' day')->format('Y-m-d');
    }
}
