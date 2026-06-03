<?php

require_once __DIR__ . '/reporting.php';

$filters = report_filters();
$sql = "
SELECT
    Verificacion.ID_verificacion,
    Verificacion.fecha,
    Verificacion.usuario,
    Verificacion.ubicacion,
    Verificacion.cadena,
    Verificacion.operador,
    Verificacion.configuracion,
    Verificacion.transportista,
    Verificacion.p_motriz,
    Verificacion.s_motriz,
    Verificacion.p_semirremolque,
    Verificacion.s_semirremolque,
    Verificacion.p_convertidor,
    Verificacion.s_convertidor,
    Verificacion.p_remolque,
    Verificacion.s_remolque,
    Verificacion.estatus,
    Verificacion.comentarios,
    (
        SELECT u.modelo
        FROM Unidad AS u
        WHERE u.placa = Verificacion.p_motriz
        ORDER BY u.ID_unidad DESC
        LIMIT 1
    ) AS modelo,
    (
        SELECT u.modificado
        FROM Unidad AS u
        WHERE u.placa = Verificacion.p_motriz
        ORDER BY u.ID_unidad DESC
        LIMIT 1
    ) AS modificado
FROM Verificacion
INNER JOIN Ubicacion ON Verificacion.ubicacion = Ubicacion.ubicacion
WHERE EXISTS (
    SELECT 1
    FROM Unidad AS u
    WHERE u.placa = Verificacion.p_motriz
      AND (u.modelo < 2003 OR u.modificado = 1)
)" .
report_between_dates('Verificacion.fecha', $filters) .
report_equal_filter($filters['direccion'], 'Ubicacion.direccion') .
report_equal_filter($filters['gerencia'], 'Ubicacion.gerencia') .
report_equal_filter($filters['cadena'], 'Verificacion.cadena') .
report_equal_filter($filters['verificador'], 'Verificacion.usuario') .
" GROUP BY Verificacion.ID_verificacion
ORDER BY Verificacion.ID_verificacion DESC";

[$headers, $rows] = report_run($sql);
report_export_xlsx('VerificacionesModificado', $headers, $rows);
