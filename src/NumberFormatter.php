<?php
declare(strict_types=1);

class NumberFormatter
{
    public function formatWithThousandsSeparator(int|float $number): string
    {
        $num = (float)$number;
        
        if (is_nan($num)) {
            throw new InvalidArgumentException('Cannot format NaN value');
        }
        
        if (is_infinite($num)) {
            throw new InvalidArgumentException('Cannot format infinite value');
        }
        
        $rounded = $this->roundToInteger($num);
        
        $isNegative = $rounded < 0;
        if ($isNegative) {
            $rounded = -$rounded;
        }
        
        $str = (string)$rounded;
        $len = strlen($str);
        
        if ($len <= 3) {
            return $isNegative ? '-' . $str : $str;
        }
        
        $result = '';
        $count = 0;
        
        for ($i = $len - 1; $i >= 0; $i--) {
            if ($count > 0 && $count % 3 === 0) {
                $result = ' ' . $result;
            }
            $result = $str[$i] . $result;
            $count++;
        }
        
        return $isNegative ? '-' . $result : $result;
    }

    private function roundToInteger(float $number): int
    {
        if ($number >= 0) {
            $fractional = $number - (int)$number;
            if ($fractional >= 0.5) {
                return (int)$number + 1;
            }
            return (int)$number;
        } else {
            $abs = -$number;
            $fractional = $abs - (int)$abs;
            if ($fractional >= 0.5) {
                return (int)$number - 1;
            }
            return (int)$number;
        }
    }

    public function roundToNearestTenth(int|float $number): float
    {
        $num = (float)$number;
        
        if (is_nan($num)) {
            throw new InvalidArgumentException('Cannot round NaN value');
        }
        
        if (is_infinite($num)) {
            throw new InvalidArgumentException('Cannot round infinite value');
        }
        
        $isNegative = $num < 0;
        if ($isNegative) {
            $num = -$num;
        }
        
        $multiplied = $num * 10;
        
        $fractional = $multiplied - (int)$multiplied;
        $rounded = (int)$multiplied;
        if ($fractional >= 0.5) {
            $rounded++;
        }
        
        $result = $rounded / 10.0;
        
        return $isNegative ? -$result : $result;
    }
}

