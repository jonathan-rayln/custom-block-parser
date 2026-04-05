<?php

namespace App\Domain;

final class AisleRangeBuilder
{
    public function build(array $aisles): string
    {
        $byPrefix = [];

        foreach ($aisles as $aisle) {
            if (!preg_match('/^([A-Z]+)(\d+)$/', $aisle, $m)) {
                continue;
            }
            $byPrefix[$m[1]][] = (int) $m[2];
        }

        uksort(
            $byPrefix,
            fn($a, $b) => strlen($a) === strlen($b) ? strcmp($a, $b) : strlen($a) <=> strlen($b),
        );

        $ranges = [];

        foreach ($byPrefix as $prefix => $numbers) {
            sort($numbers);

            $start = $prev = null;

            foreach ($numbers as $num) {
                if ($start === null || $num !== $prev + 1) {
                    $this->flush($ranges, $prefix, $start, $prev);
                    $start = $prev = $num;
                } else {
                    $prev = $num;
                }
            }

            $this->flush($ranges, $prefix, $start, $prev);
        }

        return implode(', ', $ranges);
    }

    private function flush(array &$ranges, string $prefix, ?int $start, ?int $end): void
    {
        if ($start === null) {
            return;
        }

        $ranges[] = $start === $end
            ? sprintf('%s%02d', $prefix, $start)
            : sprintf('%s%02d-%s%02d', $prefix, $start, $prefix, $end);
    }
}
