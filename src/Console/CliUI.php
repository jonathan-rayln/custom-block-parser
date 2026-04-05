<?php

namespace App\Console;

final class CliUI
{
    private string $nl;

    public function __construct()
    {
        $this->nl = PHP_EOL;
    }

    public function header(string $title): void
    {
        $bgRed = "\033[48;5;1m\033[30m";

        $line = $bgRed . str_repeat(' ', strlen($title) + 6) . "\033[0m";

        echo $this->nl,
        $line, $this->nl,
        "$bgRed   $title   \033[0m", $this->nl,
        $line, $this->nl, $this->nl,
        "This tool will generate a Custom Block Planner spreadsheet based on a CSV file.",
        $this->nl, $this->nl,
        "----", $this->nl, $this->nl;
    }

    public function promptForFile(string $default): string
    {
        $prompt = sprintf(
            'Source .csv file (<relative/path/to/filename.csv>)%s: ',
            $default ? " [\033[33m$default\033[39m]" : '',
        );

        echo $prompt;

        $input = trim(fgets(STDIN));
        $input = $input !== '' ? $input : $default;
        $input = basename($input);

        if (!file_exists($input)) {
            echo $this->nl, "\033[41m Error: No file found at $input \033[49m", $this->nl;
            exit(1);
        }

        return $input;
    }

    public function confirmOrAbort(string $message): void
    {
        echo $message . ' ';

        $response = strtolower(trim(fgets(STDIN)));

        if (!in_array($response, ['', 'y', 'yes'], true)) {
            exit($this->nl . "\033[41m Command aborted \033[49m" . $this->nl);
        }
    }

    public function info(string $message): void
    {
        echo $this->nl, $message, $this->nl, $this->nl;
    }

    public function success(string $message): void
    {
        echo $this->nl, "\033[32m$message\033[39m", $this->nl;
    }

    public function help(): void
    {
        echo <<<HELP

Target Custom Block Planner Generator

\e[33mUsage:\033[0m
  php bin/generate [source.csv] [options]

\e[33mOptions:\033[0m
  \e[32m-h, --help\033[0m             Show this help message
  \e[32m--no-confirm\033[0m           Skip confirmation prompt
  \e[32m--output=FILE.xlsx\033[0m     Specify output file name

\e[33mArguments:\033[0m
  \e[32msource.csv\033[0m             Optional path to CSV file.
                         If omitted, you will be prompted.

\e[33mDescription:\033[0m
  Generates a Custom Block Planner Excel (.xlsx) file from
  a CSV export. By default, the output file will use the
  same base name as the input CSV.

\e[33mExamples:\033[0m
  php bin/generate export.csv
  php bin/generate export.csv --no-confirm
  php bin/generate export.csv --output=planner.xlsx
  php bin/generate --help

HELP;
    }

}
