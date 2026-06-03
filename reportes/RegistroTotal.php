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
    Unidad.o_serie,
    Marca.marca,
    Unidad.modelo,
    Unidad.placa,
    Unidad.o_placa,
    Unidad.t_placa,
    Unidad.entidad,
    Unidad.eje,
    Unidad.permiso,
    Unidad.motor,
    Unidad.hp,
    Unidad.torque,
    Unidad.traccion,
    Unidad.capacidad,
    Unidad.abs,
    Unidad.suspension,
    Unidad.alto,
    Unidad.ancho,
    Unidad.largo,
    Unidad.peso,
    Unidad.auxiliar,
    Unidad.cadena,
    Unidad.t_convertidor,
    Unidad.camara,
    Unidad.regulador,
    Unidad.cinta,
    Unidad.modificado,
    Unidad.qr,
    Unidad.mod_tipo,
    Unidad.mod_motor,
    Unidad.mod_freno,
    Unidad.mod_suspension,
    Unidad.mod_eje,
    COALESCE(Unidad.u_usuario, '') AS u_usuario,
    COALESCE(Unidad.u_fecha, '') AS u_fecha,
    IF(Unidad.activo = '1', 'SI', 'NO') AS `Unidad activa`,
    COALESCE(Documentos_unidad.vig_cer_FM, '') AS vig_cer_FM,
    COALESCE(Documentos_unidad.vig_pol_seg, '') AS vig_pol_seg,
    COALESCE(Documentos_unidad.vig_cer_Nem, '') AS vig_cer_Nem,
    COALESCE(Documentos_unidad.vig_Mtto, '') AS vig_Mtto
FROM Unidad
INNER JOIN Ubicacion ON Unidad.ubicacion = Ubicacion.ubicacion
LEFT JOIN Transportista ON Unidad.idsap = Transportista.idsap
LEFT JOIN Marca ON Unidad.marca = Marca.ID_marca
LEFT JOIN Documentos_unidad ON Unidad.ID_unidad = Documentos_unidad.ID_unidad
WHERE 1 = 1" .
report_between_dates('Unidad.fecha', $filters) .
report_equal_filter($filters['direccion'], 'Ubicacion.direccion') .
report_equal_filter($filters['gerencia'], 'Ubicacion.gerencia') .
report_equal_filter($filters['cadena'], 'Unidad.cadena') .
report_equal_filter($filters['verificador'], 'Unidad.usuario') .
" ORDER BY Unidad.ID_unidad DESC";

[$headers, $rows] = report_run($sql);
report_export_xlsx('RegistroTotal', $headers, $rows);
