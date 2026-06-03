<?php

require_once __DIR__ . '/reporting.php';

$filters = report_filters();
$sql = "
SELECT
    Ubicacion.direccion AS DIRECCION,
    COUNT(*) AS Total,
    SUM(CASE WHEN Unidad.tipo = 'Camioneta' THEN 1 ELSE 0 END) AS Camioneta,
    SUM(CASE WHEN Unidad.tipo = 'Tractocamion' THEN 1 ELSE 0 END) AS Tractocamion,
    SUM(CASE WHEN Unidad.tipo = 'Unitario Plataforma' THEN 1 ELSE 0 END) AS UnitarioPlataforma,
    SUM(CASE WHEN Unidad.tipo = 'Unitario Tanque' THEN 1 ELSE 0 END) AS UnitarioTanque,
    SUM(CASE WHEN Unidad.tipo = 'Unitario Tolva' THEN 1 ELSE 0 END) AS UnitarioTolva,
    SUM(CASE WHEN Unidad.tipo = 'Unitario Volteo' THEN 1 ELSE 0 END) AS UnitarioVolteo
FROM Unidad
INNER JOIN Ubicacion ON Unidad.ubicacion = Ubicacion.ubicacion
WHERE (Unidad.modificado = 1 OR Unidad.modelo < 2004)
  AND Unidad.tipo IN (
      'Camioneta',
      'Tractocamion',
      'Unitario Plataforma',
      'Unitario Tanque',
      'Unitario Tolva',
      'Unitario Volteo'
  )" .
report_between_dates('Unidad.fecha', $filters) .
report_equal_filter($filters['direccion'], 'Ubicacion.direccion') .
report_equal_filter($filters['gerencia'], 'Ubicacion.gerencia') .
report_equal_filter($filters['cadena'], 'Unidad.cadena') .
report_equal_filter($filters['verificador'], 'Unidad.usuario') .
" GROUP BY Ubicacion.direccion
ORDER BY Total DESC, Ubicacion.direccion";

[$headers, $rows] = report_run($sql);
report_export_xlsx('RegxTipoxDireccionM', $headers, $rows);
