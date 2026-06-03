<?php

require_once __DIR__ . '/reporting.php';

$filters = report_filters();
$sql = "
SELECT
    t1.ID_verificacion,
    DATE_FORMAT(t1.fecha_real, '%d/%m/%Y') AS Fecha,
    DATE_FORMAT(t1.fecha_prox, '%d/%m/%Y') AS Proxima,
    DATEDIFF(NOW(), t1.fecha_prox) AS Dias_vencidos,
    t1.usuario AS Verificador,
    t1.ubicacion AS UN,
    Ubicacion.direccion AS Direccion,
    Ubicacion.gerencia AS Gerencia,
    t1.estatus AS Resultado,
    t1.p_motriz AS Placa,
    t1.s_motriz AS Calcomania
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
  AND DATEDIFF(NOW(), t1.fecha_prox) > 0" .
report_between_dates('t1.fecha_real', $filters, true) .
report_equal_filter($filters['direccion'], 'Ubicacion.direccion') .
report_equal_filter($filters['gerencia'], 'Ubicacion.gerencia') .
report_equal_filter($filters['cadena'], 't1.cadena') .
report_equal_filter($filters['verificador'], 't1.usuario') .
" ORDER BY Dias_vencidos DESC, t1.ID_verificacion DESC";

[$headers, $rows] = report_run($sql);
report_export_xlsx('VerifVencidas', $headers, $rows);
