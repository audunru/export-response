<?php

namespace audunru\ExportResponse\Macros\Collection;

use audunru\ExportResponse\Enums\MimeType;
use audunru\ExportResponse\Response\StreamedResponse;
use DateTimeInterface;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Cell\DateTimeCell;
use OpenSpout\Common\Entity\Cell\StringCell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use Spatie\SimpleExcel\SimpleExcelWriter;

class ToXlsx
{
    public function __invoke()
    {
        return function (string $filename, ?array $columns = null): StreamedResponse {
            return (new StreamedResponse(function () use ($columns) {
                // openspout 4 has setFormat(), openspout 5 has withFormat()
                $setFormat = method_exists(Style::class, 'withFormat') ? 'withFormat' : 'setFormat';
                $dateStyle = (new Style)->{$setFormat}('yyyy-mm-dd');
                $dateTimeStyle = (new Style)->{$setFormat}('yyyy-mm-dd hh:mm:ss');

                // Write strings as StringCell, because Cell::fromValue() makes strings that start with "=" into formulas
                $toCell = fn (mixed $value): Cell => match (true) {
                    is_string($value) && $value !== '' => new StringCell($value, null),
                    $value instanceof DateTimeInterface => new DateTimeCell($value, $value->format('H:i:s') === '00:00:00' ? $dateStyle : $dateTimeStyle),
                    default => Cell::fromValue($value),
                };
                $toRow = fn (array $values): Row => new Row(array_map($toCell, array_values($values)));

                $writer = SimpleExcelWriter::create('php://output', 'xlsx')->noHeaderRow();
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
            }))->contentType(MimeType::Xlsx)->filename($filename);
        };
    }
}
