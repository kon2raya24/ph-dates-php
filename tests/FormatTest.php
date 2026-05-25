<?php

declare(strict_types=1);

namespace PhDevUtils\Dates\Tests;

use PhDevUtils\Dates\Format;
use PHPUnit\Framework\TestCase;

final class FormatTest extends TestCase
{
    public function testLongDefault(): void
    {
        $this->assertSame('Lunes, 25 ng Mayo 2026', Format::filipino('2026-05-25'));
    }

    public function testNewYear(): void
    {
        $this->assertSame('Huwebes, 1 ng Enero 2026', Format::filipino('2026-01-01'));
    }

    public function testChristmas(): void
    {
        $this->assertSame('Biyernes, 25 ng Disyembre 2026', Format::filipino('2026-12-25'));
    }

    public function testShort(): void
    {
        $this->assertSame('Lun, 25 Mayo 2026', Format::filipino('2026-05-25', ['style' => 'short']));
    }

    public function testDateOnly(): void
    {
        $this->assertSame('25 ng Mayo 2026', Format::filipino('2026-05-25', ['style' => 'date']));
    }

    public function testIsoPassthrough(): void
    {
        $this->assertSame('2026-05-25', Format::filipino('2026-05-25', ['style' => 'iso']));
    }

    public function testAcceptsDateTime(): void
    {
        $this->assertSame('Lunes, 25 ng Mayo 2026', Format::filipino(new \DateTimeImmutable('2026-05-25')));
    }

    public function testInvalidStringThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Format::filipino('not-a-date');
    }

    public function testMonthLookup(): void
    {
        $this->assertSame('Enero', Format::month(1));
        $this->assertSame('Mayo', Format::month(5));
        $this->assertSame('Disyembre', Format::month(12));
    }

    public function testMonthOutOfRange(): void
    {
        $this->expectException(\OutOfRangeException::class);
        Format::month(13);
    }

    public function testDayLookup(): void
    {
        $this->assertSame('Linggo', Format::day(0));
        $this->assertSame('Lunes', Format::day(1));
        $this->assertSame('Sabado', Format::day(6));
    }

    public function testDayOutOfRange(): void
    {
        $this->expectException(\OutOfRangeException::class);
        Format::day(7);
    }
}
