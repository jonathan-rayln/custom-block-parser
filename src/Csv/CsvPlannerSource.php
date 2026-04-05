<?php

namespace App\Csv;

final class CsvPlannerSource
{
    public function __construct(private string $path) {}

    public function extract(): array
    {
        $rows = [];
        $date = date('Y_m_d');

        $f = fopen($this->path, 'r');

        while (($row = fgetcsv($f, 0, ",", "\"", "\\")) !== false) {
            if (isset($row[1]) && preg_match('/^[1-9]\d?\s-\s/', $row[1])) {
                $rows[] = $row;
            }

            if (!empty($row[0]) && str_starts_with($row[0], 'Exported')) {
                $date = date('Y_m_d', strtotime(substr($row[0], 13)));
            }
        }

        fclose($f);

        return [$rows, $date];
    }

    public function getExportDate(): string
    {
        $date = date('Y_m_d');

        $f = fopen($this->path, 'r');

        while (($row = fgetcsv($f, 0, ",", "\"", "\\")) !== false) {
            if (!empty($row[0]) && str_starts_with($row[0], 'Exported')) {
                $date = date('Y_m_d', strtotime(substr($row[0], 13)));
            }
        }

        fclose($f);

        return $date;
    }
}
