# Custom Block Planner Generator

Generates a Custom Block Planner Excel (.xlsx) file from
a CSV export. By default, the output file will use the
same base name as the input CSV.

```
Usage:
  php bin/generate [source.csv] [options]

Options:
  -h, --help             Show this help message
  --no-confirm           Skip confirmation prompt
  --output=FILE.xlsx     Specify output file name

Arguments:
  source.csv             Optional path to CSV file.
                         If omitted, you will be prompted.

Examples:
  php bin/generate export.csv
  php bin/generate export.csv --no-confirm
  php bin/generate export.csv --output=planner.xlsx
  php bin/generate --help
```