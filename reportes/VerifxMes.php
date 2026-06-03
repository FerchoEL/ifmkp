<?php

require_once __DIR__ . '/reporting.php';

$filters = report_filters();
$months = report_month_periods($filters);

$sql = "
SELECT
    Verificacion.usuario,
    MAX(Ubicacion.direccion) AS direccion,
    MAX(Ubicacion.gerencia) AS gerencia,
    MAX(Verificacion.ubicacion) AS ubicacion,
    COUNT(*) AS TOTAL
FROM Verificacion
INNER JOIN Ubicacion ON Verificacion.ubicacion = Ubicacion.ubicacion
WHERE 1 = 1" .
report_between_dates('Verificacion.fecha_real', $filters, true) .
report_equal_filter($filters['direccion'], 'Ubicacion.direccion') .
report_equal_filter($filters['gerencia'], 'Ubicacion.gerencia') .
report_equal_filter($filters['cadena'], 'Verificacion.cadena') .
report_equal_filter($filters['verificador'], 'Verificacion.usuario') .
" GROUP BY Verificacion.usuario
ORDER BY TOTAL DESC, Verificacion.usuario";

[, $baseRows] = report_run($sql);
$headers = ['direccion', 'gerencia', 'ubicacion', 'Verificador', 'TOTAL'];
foreach ($months as $month) {
    $headers[] = $month['label'];
}

$rows = [];
foreach ($baseRows as $baseRow) {
    $row = [
        'direccion' => $baseRow['direccion'],
        'gerencia' => $baseRow['gerencia'],
        'ubicacion' => $baseRow['ubicacion'],
        'Verificador' => $baseRow['usuario'],
        'TOTAL' => $baseRow['TOTAL'],
    ];

    foreach ($months as $month) {
        $countSql = "
        SELECT COUNT(*) AS total
        FROM Verificacion
        INNER JOIN Ubicacion ON Verificacion.ubicacion = Ubicacion.ubicacion
        WHERE Verificacion.usuario = " . report_quote($baseRow['usuario']) . "
          AND Verificacion.fecha_real >= " . report_quote($month['start']) . "
          AND Verificacion.fecha_real < " . report_quote($month['end']) .
          report_equal_filter($filters['direccion'], 'Ubicacion.direccion') .
          report_equal_filter($filters['gerencia'], 'Ubicacion.gerencia') .
          report_equal_filter($filters['cadena'], 'Verificacion.cadena') .
          report_equal_filter($filters['verificador'], 'Verificacion.usuario');

        [, $countRows] = report_run($countSql);
        $row[$month['label']] = $countRows[0]['total'] ?? 0;
    }

    $rows[] = $row;
}

report_export_xlsx('VerifxMes', $headers, $rows);
