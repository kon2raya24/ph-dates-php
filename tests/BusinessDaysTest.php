<?php

declare(strict_types=1);

namespace PhDevUtils\Dates\Tests;

use PhDevUtils\Dates\BusinessDays;
use PHPUnit\Framework\TestCase;

final class BusinessDaysTest extends TestCase
{
    public function testWeekdayNoHolidayIsBusinessDay(): void
    {
        $this->assertTrue(BusinessDays::isBusinessDay('2026-05-25'));  // Monday
        $this->assertTrue(BusinessDays::isBusinessDay('2026-05-26'));  // Tuesday
    }

    public function testWeekendNotBusinessDay(): void
    {
        $this->assertFalse(BusinessDays::isBusinessDay('2026-05-30'));  // Saturday
        $this->assertFalse(BusinessDays::isBusinessDay('2026-05-31'));  // Sunday
    }

    public function testRegularHolidayNotBusinessDay(): void
    {
        $this->assertFalse(BusinessDays::isBusinessDay('2026-12-25'));  // Christmas
        $this->assertFalse(BusinessDays::isBusinessDay('2026-01-01'));  // New Year
    }

    public function testSaturdayOptIn(): void
    {
        $this->assertTrue(BusinessDays::isBusinessDay('2026-05-30', ['saturdayIsBusinessDay' => true]));
    }

    public function testExtraNonBusinessDates(): void
    {
        $this->assertFalse(BusinessDays::isBusinessDay(
            '2026-05-25',
            ['extraNonBusinessDates' => ['2026-05-25']],
        ));
    }

    public function testAddBusinessDaysFridayPlusOne(): void
    {
        $this->assertSame('2026-05-25', BusinessDays::addBusinessDays('2026-05-22', 1));
    }

    public function testAddBusinessDaysSkipsChristmasWeek(): void
    {
        $this->assertSame('2026-12-28', BusinessDays::addBusinessDays('2026-12-24', 1));
        $this->assertSame('2026-12-28', BusinessDays::addBusinessDays('2026-12-23', 1));
    }

    public function testAddBusinessDaysMulti(): void
    {
        $this->assertSame('2026-06-01', BusinessDays::addBusinessDays('2026-05-25', 5));
    }

    public function testAddBusinessDaysNegative(): void
    {
        $this->assertSame('2026-05-22', BusinessDays::addBusinessDays('2026-05-25', -1));
    }

    public function testSubBusinessDays(): void
    {
        $this->assertSame('2026-05-22', BusinessDays::subBusinessDays('2026-05-25', 1));
        $this->assertSame('2026-12-23', BusinessDays::subBusinessDays('2026-12-28', 1));
    }

    public function testNextBusinessDay(): void
    {
        $this->assertSame('2026-05-25', BusinessDays::nextBusinessDay('2026-05-22'));
        $this->assertSame('2026-05-26', BusinessDays::nextBusinessDay('2026-05-25'));
    }

    public function testPreviousBusinessDay(): void
    {
        $this->assertSame('2026-05-22', BusinessDays::previousBusinessDay('2026-05-25'));
    }

    public function testBusinessDaysBetweenSameDay(): void
    {
        $this->assertSame(1, BusinessDays::businessDaysBetween('2026-05-25', '2026-05-25'));
        $this->assertSame(0, BusinessDays::businessDaysBetween('2026-05-30', '2026-05-30'));
    }

    public function testBusinessDaysBetweenWeek(): void
    {
        $this->assertSame(5, BusinessDays::businessDaysBetween('2026-05-25', '2026-05-29'));
        $this->assertSame(6, BusinessDays::businessDaysBetween('2026-05-25', '2026-06-01'));
    }

    public function testBusinessDaysBetweenChristmasWeek(): void
    {
        // Dec 2026: 12-24 Christmas Eve, 12-25 Christmas, 12-30 Rizal Day, 12-31 Last Day
        // Business days in 12-21..12-31: 12-21, 12-22, 12-23, 12-28, 12-29 = 5
        $this->assertSame(5, BusinessDays::businessDaysBetween('2026-12-21', '2026-12-31'));
    }

    public function testBusinessDaysBetweenReversed(): void
    {
        $this->assertSame(-5, BusinessDays::businessDaysBetween('2026-05-29', '2026-05-25'));
    }

    public function testAcceptsDateTime(): void
    {
        $this->assertTrue(BusinessDays::isBusinessDay(new \DateTimeImmutable('2026-05-25')));
        $this->assertFalse(BusinessDays::isBusinessDay(new \DateTimeImmutable('2026-12-25')));
    }

    public function testThrowsOnInvalidString(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        BusinessDays::isBusinessDay('not-a-date');
    }
}
