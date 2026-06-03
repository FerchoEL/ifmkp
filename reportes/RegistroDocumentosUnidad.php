<?php

require_once __DIR__ . '/reporting.php';

$filters = report_filters();
$sql = "
SELECT
    Unidad.ID_unidad,
    Unidad.fecha,
    Unidad.usuario,
    Unidad.ubicacion,
    Ubicacion.direccion,
    Ubicacion.gerencia,
    Unidad.idsap,
    Transportista.nombre AS transportista,
    Unidad.configuracion,
    Unidad.placa_tracto,
    Unidad.tipo,
    Unidad.serie,
    Unidad.placa,
    Unidad.qr AS calcomania,
    Unidad.t_placa AS `tipo de placa`,
    Unidad.entidad,
    Unidad.permiso,
    COALESCE(Documentos_unidad.vig_cer_FM, '') AS vig_certificado_FM,
    COALESCE(Documentos_unidad.vig_pol_seg, '') AS vig_poliza_seg,
    COALESCE(Documentos_unidad.vig_cer_Nem, '') AS vig_certificado_NOem,
    COALESCE(Documentos_unidad.vig_Mtto, '') AS vig_Mtto
FROM Unidad
INNER JOIN Ubicacion ON Unidad.ubicacion = Ubicacion.ubicacion
LEFT JOIN Transportista ON Unidad.idsap = Transportista.idsap
LEFT JOIN Documentos_unidad ON Unidad.ID_unidad = Documentos_unidad.ID_unidad
WHERE 1 = 1" .
report_between_dates('Unidad.fecha', $filters) .
report_equal_filter($filters['direccion'], 'Ubicacion.direccion') .
report_equal_filter($filters['gerencia'], 'Ubicacion.gerencia') .
report_equal_filter($filters['cadena'], 'Unidad.cadena') .
report_equal_filter($filters['verificador'], 'Unidad.usuario') .
" ORDER BY Unidad.ID_unidad DESC";

[$headers, $rows] = report_run($sql);
report_export_xlsx('RegistroDocumentos', $headers, $rows);
