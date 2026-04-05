<?php

namespace App\Domain;

final class PlannerBuilder
{
    public function __construct(private AisleRangeBuilder $aisles) {}

    public function build(array $rows): array
    {
        $grouped = [];

        foreach ($rows as $row) {
            $number = $this->number($row[1]);
            $name = $this->name($row[1]);

            $key = "$number|$name";

            $grouped[$key]['number'] = $number;
            $grouped[$key]['name'] = $name;
            $grouped[$key]['aisles'][] = $row[2];
        }

        return array_map(
            fn($g) => new CustomBlock(
                $g['number'],
                $g['name'],
                $this->aisles->build($g['aisles']),
            ),
            $grouped,
        );
    }

    private function number(string $s): int
    {
        preg_match('/^\d+/', $s, $m);
        return (int) $m[0];
    }

    private function name(string $s): string
    {
        return trim(substr($s, strpos($s, '-') + 1));
    }
}