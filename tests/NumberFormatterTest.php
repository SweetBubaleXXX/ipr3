<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

class NumberFormatterTest extends TestCase
{
    private NumberFormatter $formatter;

    protected function setUp(): void
    {
        $this->formatter = new NumberFormatter();
    }

    public function test1_FormatZero(): void
    {
        $this->assertEquals('0', $this->formatter->formatWithThousandsSeparator(0));
    }

    public function test2_FormatSmallNumber(): void
    {
        $this->assertEquals('123', $this->formatter->formatWithThousandsSeparator(123));
    }

    public function test3_FormatNumberWithThousands(): void
    {
        $this->assertEquals('1 000', $this->formatter->formatWithThousandsSeparator(1000));
    }

    public function test4_FormatLargeNumber(): void
    {
        $this->assertEquals('1 234 567', $this->formatter->formatWithThousandsSeparator(1234567));
    }

    public function test5_FormatNegativeNumber(): void
    {
        $this->assertEquals('-1 000', $this->formatter->formatWithThousandsSeparator(-1000));
    }

    public function test6_FormatFloatNumber(): void
    {
        $this->assertEquals('1 235', $this->formatter->formatWithThousandsSeparator(1234.56));
    }

    public function test7_FormatVeryLargeNumber(): void
    {
        $this->assertEquals('999 999 999', $this->formatter->formatWithThousandsSeparator(999999999));
    }

    public function test8_FormatNumberWithMultipleThousands(): void
    {
        $this->assertEquals('10 000 000', $this->formatter->formatWithThousandsSeparator(10000000));
    }

    public function test9_RoundIntegerToTenth(): void
    {
        $this->assertEquals(5.0, $this->formatter->roundToNearestTenth(5));
    }

    public function test10_RoundFloatToTenth(): void
    {
        $this->assertEquals(3.1, $this->formatter->roundToNearestTenth(3.14));
    }

    public function test11_RoundFloatUpToTenth(): void
    {
        $this->assertEquals(2.5, $this->formatter->roundToNearestTenth(2.46));
    }

    public function test12_RoundFloatDownToTenth(): void
    {
        $this->assertEquals(2.4, $this->formatter->roundToNearestTenth(2.44));
    }

    public function test13_RoundNegativeNumber(): void
    {
        $this->assertEquals(-3.1, $this->formatter->roundToNearestTenth(-3.14));
    }

    public function test14_RoundZero(): void
    {
        $this->assertEquals(0.0, $this->formatter->roundToNearestTenth(0));
    }

    public function test15_RoundAlreadyRoundedNumber(): void
    {
        $this->assertEquals(7.5, $this->formatter->roundToNearestTenth(7.5));
    }

    public function test16_RoundHalfUp(): void
    {
        $this->assertEquals(1.5, $this->formatter->roundToNearestTenth(1.45));
    }

    public function test17_RoundVerySmallNumber(): void
    {
        $this->assertEquals(0.1, $this->formatter->roundToNearestTenth(0.123));
    }

    public function test18_RoundVeryLargeNumber(): void
    {
        $this->assertEquals(1234567.9, $this->formatter->roundToNearestTenth(1234567.89));
    }

    public function test19_RoundNegativeFloat(): void
    {
        $this->assertEquals(-10.5, $this->formatter->roundToNearestTenth(-10.456));
    }

    public function test20_RoundPreciseDecimal(): void
    {
        $this->assertEquals(0.0, $this->formatter->roundToNearestTenth(0.04));
    }

    public function test21_FormatWithNaN(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot format NaN value');
        $this->formatter->formatWithThousandsSeparator(NAN);
    }

    public function test22_FormatWithPositiveInfinity(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot format infinite value');
        $this->formatter->formatWithThousandsSeparator(INF);
    }

    public function test23_FormatWithNegativeInfinity(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot format infinite value');
        $this->formatter->formatWithThousandsSeparator(-INF);
    }

    public function test24_RoundWithNaN(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot round NaN value');
        $this->formatter->roundToNearestTenth(NAN);
    }

    public function test25_RoundWithPositiveInfinity(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot round infinite value');
        $this->formatter->roundToNearestTenth(INF);
    }

    public function test26_RoundWithNegativeInfinity(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot round infinite value');
        $this->formatter->roundToNearestTenth(-INF);
    }
}

