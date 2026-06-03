<?php

require_once __DIR__ . '/reporting.php';

$filters = report_filters();
$sql = "
SELECT
    Verificacion.ID_verificacion,
    DATE_FORMAT(Verificacion.fecha_real, '%d/%m/%Y') AS Fecha,
    DATE_FORMAT(Verificacion.fecha_prox, '%d/%m/%Y') AS Proxima,
    Verificacion.usuario AS verificador,
    Verificacion.ubicacion AS UN,
    Ubicacion.direccion,
    Ubicacion.gerencia,
    Verificacion.cadena,
    Verificacion.operador,
    Verificacion.configuracion,
    (
        SELECT u.modelo
        FROM Unidad AS u
        WHERE u.placa = Verificacion.p_motriz
        ORDER BY u.ID_unidad DESC
        LIMIT 1
    ) AS modelo,
    Verificacion.transportista,
    Verificacion.p_motriz,
    Verificacion.s_motriz,
    Verificacion.p_semirremolque,
    Verificacion.s_semirremolque,
    Verificacion.p_convertidor,
    Verificacion.s_convertidor,
    Verificacion.p_remolque,
    Verificacion.s_remolque,
    Verificacion.estatus AS resultado,
    Verificacion.comentarios,
    COALESCE(Detalles.detalles, '') AS detalles,
    COALESCE(Detalles.ComentarioFactor, '') AS ComentarioFactor,
    IF(
        COALESCE((
            SELECT u.activo
            FROM Unidad AS u
            WHERE u.placa = Verificacion.p_motriz
            ORDER BY u.ID_unidad DESC
            LIMIT 1
        ), 0) = '1',
        'SI',
        'NO'
    ) AS `Unidad activa`
FROM Verificacion
INNER JOIN Ubicacion ON Verificacion.ubicacion = Ubicacion.ubicacion
LEFT JOIN (
    SELECT
        Detalle.ID_verificacion,
        GROUP_CONCAT(CONCAT('|', Campo.categoria, '/', Campo.subcategoria, '/', Campo.campo, '|') SEPARATOR '') AS detalles,
        GROUP_CONCAT(CONCAT('|', Campo.campo, ' = ', COALESCE(Detalle.comentario, ''), '|') SEPARATOR '') AS ComentarioFactor
    FROM Detalle
    INNER JOIN Campo ON Detalle.ID_campo = Campo.ID_campo
    WHERE Detalle.estatus <> 'N/A'
    GROUP BY Detalle.ID_verificacion
) AS Detalles ON Verificacion.ID_verificacion = Detalles.ID_verificacion
WHERE 1 = 1" .
report_between_dates('Verificacion.fecha_real', $filters, true) .
report_equal_filter($filters['direccion'], 'Ubicacion.direccion') .
report_equal_filter($filters['gerencia'], 'Ubicacion.gerencia') .
report_equal_filter($filters['cadena'], 'Verificacion.cadena') .
report_equal_filter($filters['verificador'], 'Verificacion.usuario') .
" GROUP BY Verificacion.ID_verificacion
ORDER BY Verificacion.ID_verificacion DESC";

[$headers, $rows] = report_run($sql);
report_export_xlsx('Verificaciones', $headers, $rows);
