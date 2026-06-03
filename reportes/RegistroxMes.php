<?php

require_once __DIR__ . '/reporting.php';

$filters = report_filters();
$months = report_month_periods($filters);

$sql = "
SELECT
    Unidad.usuario,
    MAX(Usuario.nombre) AS nombre_verificador,
    MAX(Ubicacion.direccion) AS direccion,
    MAX(Ubicacion.gerencia) AS gerencia,
    MAX(Unidad.ubicacion) AS ubicacion,
    COUNT(*) AS TOTAL
FROM Unidad
INNER JOIN Ubicacion ON Unidad.ubicacion = Ubicacion.ubicacion
LEFT JOIN Usuario ON Unidad.usuario = Usuario.usuario
WHERE 1 = 1" .
report_between_dates('Unidad.fecha', $filters) .
report_equal_filter($filters['direccion'], 'Ubicacion.direccion') .
report_equal_filter($filters['gerencia'], 'Ubicacion.gerencia') .
report_equal_filter($filters['cadena'], 'Unidad.cadena') .
report_equal_filter($filters['verificador'], 'Unidad.usuario') .
" GROUP BY Unidad.usuario
ORDER BY TOTAL DESC, Unidad.usuario";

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
        'Verificador' => $baseRow['nombre_verificador'] !== '' ? $baseRow['nombre_verificador'] : $baseRow['usuario'],
        'TOTAL' => $baseRow['TOTAL'],
    ];

    foreach ($months as $month) {
        $countSql = "
        SELECT COUNT(*) AS total
        FROM Unidad
        INNER JOIN Ubicacion ON Unidad.ubicacion = Ubicacion.ubicacion
        WHERE Unidad.usuario = " . report_quote($baseRow['usuario']) . "
          AND Unidad.fecha >= " . report_quote($month['start']) . "
          AND Unidad.fecha < " . report_quote($month['end']) .
          report_equal_filter($filters['direccion'], 'Ubicacion.direccion') .
          report_equal_filter($filters['gerencia'], 'Ubicacion.gerencia') .
          report_equal_filter($filters['cadena'], 'Unidad.cadena') .
          report_equal_filter($filters['verificador'], 'Unidad.usuario');

        [, $countRows] = report_run($countSql);
        $row[$month['label']] = $countRows[0]['total'] ?? 0;
    }

    $rows[] = $row;
}

report_export_xlsx('RegistroxMes', $headers, $rows);
