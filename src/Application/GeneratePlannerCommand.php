<?php

namespace App\Application;

use App\Console\CliUI;
use App\Csv\CsvPlannerSource;
use App\Domain\AisleRangeBuilder;
use App\Domain\PlannerBuilder;
use App\Spreadsheet\PlannerSpreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

final class GeneratePlannerCommand
{
    public function __construct(private CliUI $ui) {}

    public function run(string $input, string $output): void
    {
        [$rows, $date] = (new CsvPlannerSource($input))->extract();

        $blocks = (new PlannerBuilder(new AisleRangeBuilder()))
            ->build($rows);

        $spreadsheet = (new PlannerSpreadsheet())
            ->generate($blocks, $date);

        (new Xlsx($spreadsheet))->save($output);
    }
}
