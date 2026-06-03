<?php

require_once __DIR__ . '/reporting.php';

$filters = report_filters();
$sql = "
SELECT
    Campo.sistema AS Sistema,
    SUM(CASE WHEN Ubicacion.direccion = 'NORESTE' THEN 1 ELSE 0 END) AS Noreste,
    SUM(CASE WHEN Ubicacion.direccion = 'CENTRO' THEN 1 ELSE 0 END) AS Centro,
    SUM(CASE WHEN Ubicacion.direccion = 'PACIFICO' THEN 1 ELSE 0 END) AS Pacifico,
    SUM(CASE WHEN Ubicacion.direccion = 'SURESTE' THEN 1 ELSE 0 END) AS Sureste
FROM Detalle
INNER JOIN Campo ON Detalle.ID_campo = Campo.ID_campo
INNER JOIN Verificacion ON Detalle.ID_verificacion = Verificacion.ID_verificacion
INNER JOIN Ubicacion ON Verificacion.ubicacion = Ubicacion.ubicacion
WHERE Detalle.estatus = 'NO CUMPLE'
  AND EXISTS (
      SELECT 1
      FROM Unidad AS u
      WHERE u.placa = Verificacion.p_motriz
        AND COALESCE(u.activo, 0) = 1
        AND COALESCE(u.configuracion, '') <> ''
  )" .
report_between_dates('Verificacion.fecha_real', $filters) .
report_equal_filter($filters['direccion'], 'Ubicacion.direccion') .
report_equal_filter($filters['gerencia'], 'Ubicacion.gerencia') .
report_equal_filter($filters['cadena'], 'Verificacion.cadena') .
report_equal_filter($filters['verificador'], 'Verificacion.usuario') .
" GROUP BY Campo.sistema
ORDER BY Campo.sistema";

[$headers, $rows] = report_run($sql);
report_export_xlsx('FallasxSistema', $headers, $rows);
