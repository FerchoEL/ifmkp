<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../bootstrap/app.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

function report_db(): mysqli
{
    static $conn = null;
    if ($conn instanceof mysqli) {
        return $conn;
    }

    $conn = Db::connection();

    return $conn;
}

function report_extract_value(?string $raw, string $field): ?string
{
    $raw = trim((string) $raw);
    if ($raw === '') {
        return null;
    }

    $pattern = '/\b' . preg_quote($field, '/') . '\s*=\s*[\'"]?([^\'"]+)[\'"]?/i';
    if (preg_match($pattern, $raw, $matches)) {
        $value = trim($matches[1]);
        return $value === '' ? null : $value;
    }

    if ($field === 'verificador' && preg_match('/^verificador\s+(.+)$/i', $raw, $matches)) {
        $value = trim($matches[1]);
        return $value === '' ? null : $value;
    }

    // The legacy report form sends placeholder values like "verificador"
    // for the "TODOS" option, which should not become an active filter.
    if (strcasecmp($raw, $field) === 0) {
        return null;
    }

    return $raw === '' ? null : $raw;
}

function report_filters(): array
{
    $start = $_POST['inicio'] ?? date('Y-m-01');
    $end = $_POST['fin'] ?? date('Y-m-d');
    $endExclusive = date('Y-m-d', strtotime($end . ' +1 day'));
    $endInclusiveDateTime = $end . ' 23:59:59';

    return [
        'inicio' => $start,
        'fin' => $end,
        'fin_exclusive' => $endExclusive,
        'fin_inclusive_datetime' => $endInclusiveDateTime,
        'direccion' => report_extract_value($_POST['direccion'] ?? '', 'direccion'),
        'gerencia' => report_extract_value($_POST['gerencia'] ?? '', 'gerencia'),
        'cadena' => report_extract_value($_POST['cadena'] ?? '', 'cadena'),
        'verificador' => report_extract_value($_POST['verificador'] ?? '', 'verificador'),
    ];
}

function report_quote(string $value): string
{
    return "'" . mysqli_real_escape_string(report_db(), $value) . "'";
}

function report_equal_filter(?string $value, string $column): string
{
    if ($value === null || $value === '') {
        return '';
    }

    return " AND {$column} = " . report_quote($value);
}

function report_between_dates(string $column, array $filters, bool $withTime = false): string
{
    $start = report_quote($filters['inicio']);
    $end = report_quote($withTime ? $filters['fin_inclusive_datetime'] : $filters['fin_exclusive']);
    $operator = $withTime ? '<=' : '<';
    return " AND {$column} >= {$start} AND {$column} {$operator} {$end}";
}

function report_month_case(string $column, int $month): string
{
    return "SUM(CASE WHEN MONTH({$column}) = {$month} THEN 1 ELSE 0 END)";
}

function report_month_periods(array $filters): array
{
    $periods = [];
    $cursor = new DateTimeImmutable(substr($filters['inicio'], 0, 7) . '-01');
    $end = new DateTimeImmutable(substr($filters['fin'], 0, 7) . '-01');

    while ($cursor <= $end) {
        $periods[] = [
            'label' => $cursor->format('Y-m'),
            'start' => $cursor->format('Y-m-01 00:00:00'),
            'end' => $cursor->modify('+1 month')->format('Y-m-01 00:00:00'),
        ];
        $cursor = $cursor->modify('+1 month');
    }

    return $periods;
}

function report_run(string $sql): array
{
    $result = mysqli_query(report_db(), $sql);
    if ($result === false) {
        die('Query error: ' . mysqli_error(report_db()));
    }

    $headers = array_map(
        static fn($field) => $field->name,
        mysqli_fetch_fields($result)
    );

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    mysqli_free_result($result);

    return [$headers, $rows];
}

function report_export_xlsx(string $filenameBase, array $headers, array $rows): void
{
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle(substr($filenameBase, 0, 31));

    $col = 1;
    foreach ($headers as $header) {
        $sheet->setCellValue(Coordinate::stringFromColumnIndex($col) . '1', $header);
        $col++;
    }

    $rowIndex = 2;
    foreach ($rows as $row) {
        $col = 1;
        foreach ($headers as $header) {
            $value = is_array($row) ? ($row[$header] ?? '') : '';
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($col) . $rowIndex, $value);
            $col++;
        }
        $rowIndex++;
    }

    foreach (range(1, max(1, count($headers))) as $index) {
        $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($index))->setAutoSize(true);
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filenameBase . '.xlsx"');
    header('Cache-Control: max-age=0');
    header('Pragma: public');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}
