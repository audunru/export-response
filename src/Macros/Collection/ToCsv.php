<?php

namespace audunru\ExportResponse\Macros\Collection;

use audunru\ExportResponse\Enums\MimeType;
use audunru\ExportResponse\Response\StreamedResponse;
use Spatie\SimpleExcel\SimpleExcelWriter;

class ToCsv
{
    public function __invoke()
    {
        return function (string $filename, ?array $columns = null): StreamedResponse {
            return (new StreamedResponse(function () use ($columns) {
                // If enabled, prefix strings that a spreadsheet program can read as a formula with "'" to prevent CSV injection
                $escape = fn (mixed $value): mixed => config('export-response.escape-csv-formulas') && is_string($value) && ! is_numeric($value) && preg_match('/^[=+\-@\t\r]/', $value)
                    ? "'".$value
                    : $value;
                $toRow = fn (array $values): array => array_map($escape, array_values($values));

                $writer = SimpleExcelWriter::createWithoutBom('php://output', 'csv')->noHeaderRow();
                $isHeaderWritten = false;

                if (! is_null($columns)) {
                    $writer->addRow($toRow(array_unique($columns)));
                    $isHeaderWritten = true;
                }

                foreach ($this->flattenArrays($columns) as $row) {
                    if (! $isHeaderWritten) {
                        $writer->addRow($toRow(array_keys($row)));
                        $isHeaderWritten = true;
                    }
                    $writer->addRow($toRow($row));
                }

                $writer->close();
            }))->contentType(MimeType::Csv)->filename($filename);
        };
    }
}
