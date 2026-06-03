<?php

require_once __DIR__ . '/reporting.php';

$filters = report_filters();
$sql = "
SELECT
    Verificacion.p_motriz,
    Verificacion.transportista,
    Ubicacion.direccion,
    Ubicacion.gerencia,
    Verificacion.cadena,
    SUM(CASE WHEN Campo.sistema = 'BÁSICOS ESPEJOS' THEN 1 ELSE 0 END) AS `BÁSICOS ESPEJOS`,
    SUM(CASE WHEN Campo.sistema = 'BÁSICOS MOTOR' THEN 1 ELSE 0 END) AS `BÁSICOS MOTOR`,
    SUM(CASE WHEN Campo.sistema = 'SISTEMA DE ILUMINACIÓN' THEN 1 ELSE 0 END) AS `SISTEMA DE ILUMINACIÓN`,
    SUM(CASE WHEN Campo.sistema = 'BÁSICOS SISTEMA ELÉCTRICO' THEN 1 ELSE 0 END) AS `BÁSICOS SISTEMA ELÉCTRICO`,
    SUM(CASE WHEN Campo.sistema = 'CABINA' THEN 1 ELSE 0 END) AS CABINA,
    SUM(CASE WHEN Campo.sistema = 'DISPOSITIVOS DE SEGURIDAD' THEN 1 ELSE 0 END) AS `DISPOSITIVOS DE SEGURIDAD`,
    SUM(CASE WHEN Campo.sistema = 'FUNCIONAL FRENOS' THEN 1 ELSE 0 END) AS `FUNCIONAL FRENOS`,
    SUM(CASE WHEN Campo.sistema = 'LLANTAS/RINES/RODAMIENTOS' THEN 1 ELSE 0 END) AS `LLANTAS/RINES/RODAMIENTOS`,
    SUM(CASE WHEN Campo.sistema = 'MOTOR Y FLUIDOS' THEN 1 ELSE 0 END) AS `MOTOR Y FLUIDOS`,
    SUM(CASE WHEN Campo.sistema = 'SISTEMA DE FRENOS NEUMÁTICOS' THEN 1 ELSE 0 END) AS `SISTEMA DE FRENOS NEUMÁTICOS`,
    SUM(CASE WHEN Campo.sistema = 'SUSPENSIÓN' THEN 1 ELSE 0 END) AS `SUSPENSIÓN`,
    SUM(CASE WHEN Campo.sistema = 'SISTEMA DE DESCARGA (VOLTEO)' THEN 1 ELSE 0 END) AS `SISTEMA DE DESCARGA (VOLTEO)`
FROM Detalle
INNER JOIN Campo ON Detalle.ID_campo = Campo.ID_campo
INNER JOIN Verificacion ON Detalle.ID_verificacion = Verificacion.ID_verificacion
INNER JOIN Ubicacion ON Verificacion.ubicacion = Ubicacion.ubicacion
WHERE Detalle.estatus = 'NO CUMPLE'
  AND Verificacion.p_motriz IS NOT NULL
  AND TRIM(Verificacion.p_motriz) <> ''" .
report_between_dates('Verificacion.fecha_real', $filters) .
report_equal_filter($filters['direccion'], 'Ubicacion.direccion') .
report_equal_filter($filters['gerencia'], 'Ubicacion.gerencia') .
report_equal_filter($filters['cadena'], 'Verificacion.cadena') .
report_equal_filter($filters['verificador'], 'Verificacion.usuario') .
" GROUP BY Verificacion.p_motriz, Verificacion.transportista, Ubicacion.direccion, Ubicacion.gerencia, Verificacion.cadena
ORDER BY Verificacion.p_motriz";

[$headers, $rows] = report_run($sql);
report_export_xlsx('FallasxSistemaxPlaca', $headers, $rows);
