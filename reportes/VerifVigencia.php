<?php

require_once __DIR__ . '/reporting.php';

$filters = report_filters();
$sql = "
SELECT
    t1.ID_verificacion,
    DATE_FORMAT(t1.fecha_real, '%d/%m/%Y') AS Fecha,
    DATE_FORMAT(t1.fecha_prox, '%d/%m/%Y') AS Proxima,
    DATEDIFF(t1.fecha_prox, NOW()) AS Vigencia,
    t1.usuario AS Verificador,
    t1.ubicacion AS UN,
    Ubicacion.direccion AS Direccion,
    Ubicacion.gerencia AS Gerencia,
    t1.estatus AS Resultado,
    t1.p_motriz AS PlacaMotriz,
    t1.s_motriz AS CalcomaniaMotriz,
    t1.p_semirremolque AS PlacaSemiremolque,
    t1.s_semirremolque AS CalcomaniaSemiremolque,
    t1.p_convertidor AS PlacaConvertidor,
    t1.s_convertidor AS CalcomaniaConvertidor,
    t1.p_remolque AS PlacaRemolque,
    t1.s_remolque AS CalcomaniaRemolque
FROM Verificacion AS t1
INNER JOIN Ubicacion ON t1.ubicacion = Ubicacion.ubicacion
INNER JOIN (
    SELECT MAX(ID_verificacion) AS ID_verificacion
    FROM Verificacion
    WHERE estatus <> 'NO APROBADO'
      AND p_motriz IS NOT NULL
      AND TRIM(p_motriz) <> ''
    GROUP BY p_motriz
) AS t2 ON t1.ID_verificacion = t2.ID_verificacion
WHERE t1.estatus <> 'NO APROBADO'
  AND DATEDIFF(t1.fecha_prox, NOW()) > 0" .
report_between_dates('t1.fecha_real', $filters, true) .
report_equal_filter($filters['direccion'], 'Ubicacion.direccion') .
report_equal_filter($filters['gerencia'], 'Ubicacion.gerencia') .
report_equal_filter($filters['cadena'], 't1.cadena') .
report_equal_filter($filters['verificador'], 't1.usuario') .
" ORDER BY Vigencia ASC, t1.ID_verificacion ASC";

[$headers, $rows] = report_run($sql);
report_export_xlsx('VerifVigencia', $headers, $rows);
