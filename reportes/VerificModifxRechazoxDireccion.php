<?php

require_once __DIR__ . '/reporting.php';

$filters = report_filters();
$verificacionesSql = "
SELECT
    Verificacion.ID_verificacion,
    Ubicacion.direccion AS Direccion
FROM Verificacion
INNER JOIN Ubicacion ON Verificacion.ubicacion = Ubicacion.ubicacion
INNER JOIN (
    SELECT DISTINCT placa
    FROM Unidad
    WHERE placa IS NOT NULL
      AND TRIM(placa) <> ''
      AND (modificado = 1 OR modelo < 2004)
) AS UnidadesMod ON UnidadesMod.placa = Verificacion.p_motriz
WHERE Verificacion.estatus = 'NO APROBADO'" .
report_between_dates('Verificacion.fecha_real', $filters) .
report_equal_filter($filters['direccion'], 'Ubicacion.direccion') .
report_equal_filter($filters['gerencia'], 'Ubicacion.gerencia') .
report_equal_filter($filters['cadena'], 'Verificacion.cadena') .
report_equal_filter($filters['verificador'], 'Verificacion.usuario') .
" ORDER BY Verificacion.ID_verificacion";

[, $verificaciones] = report_run($verificacionesSql);

$headers = ['Direccion', 'Basicos', 'Funcionales', 'Nom', 'Total'];
$rows = [];

if ($verificaciones !== []) {
    $ids = array_map(
        static fn(array $row): int => (int) $row['ID_verificacion'],
        $verificaciones
    );

    $detalleSql = "
    SELECT
        ID_verificacion,
        ID_campo
    FROM Detalle
    WHERE ID_verificacion IN (" . implode(',', $ids) . ")";

    [, $detalles] = report_run($detalleSql);

    $detalleMap = [];
    foreach ($detalles as $detalle) {
        $id = (int) $detalle['ID_verificacion'];
        $campo = (int) $detalle['ID_campo'];

        if (!isset($detalleMap[$id])) {
            $detalleMap[$id] = [
                'Basicos' => 0,
                'Funcionales' => 0,
                'Nom' => 0,
            ];
        }

        if ($campo > 0 && $campo < 15) {
            $detalleMap[$id]['Basicos'] = 1;
        } elseif ($campo > 14 && $campo < 46) {
            $detalleMap[$id]['Funcionales'] = 1;
        } elseif ($campo > 45 && $campo < 455) {
            $detalleMap[$id]['Nom'] = 1;
        }
    }

    $resumen = [];
    foreach ($verificaciones as $verificacion) {
        $direccion = $verificacion['Direccion'];
        $id = (int) $verificacion['ID_verificacion'];
        $flags = $detalleMap[$id] ?? ['Basicos' => 0, 'Funcionales' => 0, 'Nom' => 0];

        if (!isset($resumen[$direccion])) {
            $resumen[$direccion] = [
                'Direccion' => $direccion,
                'Basicos' => 0,
                'Funcionales' => 0,
                'Nom' => 0,
                'Total' => 0,
            ];
        }

        $resumen[$direccion]['Basicos'] += $flags['Basicos'];
        $resumen[$direccion]['Funcionales'] += $flags['Funcionales'];
        $resumen[$direccion]['Nom'] += $flags['Nom'];
        $resumen[$direccion]['Total']++;
    }

    ksort($resumen);
    $rows = array_values($resumen);
}

report_export_xlsx('VerificModifxRechazoxDireccion', $headers, $rows);
