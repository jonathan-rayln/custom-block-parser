<?php

namespace App\Application;

use App\Console\CliUI;
use App\Csv\CsvPlannerSource;
use App\Domain\AisleRangeBuilder;
use App\Domain\PlannerBuilder;
use App\Spreadsheet\PlannerSpreadsheet;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

final class GeneratePlannerCommand
{
    public function __construct(private ?CliUI $ui = null) {}

    public function generate(string $input): Spreadsheet
    {
        [$rows, $date] = (new CsvPlannerSource($input))->extract();

        $blocks = (new PlannerBuilder(new AisleRangeBuilder()))
            ->build($rows);

        return (new PlannerSpreadsheet())
            ->generate($blocks, $date);
    }
}
