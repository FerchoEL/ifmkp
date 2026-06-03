<?php

require_once __DIR__ . '/reporting.php';

$filters = report_filters();
$sql = "
SELECT
    Unidad.ID_unidad,
    Ubicacion.direccion AS Direccion,
    Ubicacion.gerencia AS Gerencia,
    Unidad.ubicacion AS UN,
    Unidad.placa AS Placa,
    Unidad.qr AS Calcomania,
    Unidad.configuracion AS Configuracion,
    Unidad.tipo AS Tipo,
    Unidad.modelo AS Modelo,
    IF(Unidad.modificado, 'SI', 'NO') AS UnidadModificada,
    Unidad.mod_tipo AS ModChasis,
    Unidad.mod_eje AS ModEjes,
    Unidad.mod_freno AS ModFreno,
    Unidad.mod_motor AS ModMotor,
    Unidad.mod_suspension AS ModSuspension,
    Unidad.motor AS MotorElectronico,
    IF(CAST(Unidad.hp AS SIGNED) >= CAST(Potencia.hp AS SIGNED), 'SI', 'NO') AS Caballaje,
    IF(CAST(Unidad.torque AS SIGNED) >= CAST(Potencia.torque AS SIGNED), 'SI', 'NO') AS Torque,
    IF(Unidad.traccion = '6x4', 'SI', 'NO') AS Traccion,
    IF(Unidad.abs = 'ABS', 'SI', 'NO') AS ABS,
    IF(Unidad.suspension = 'Neumatica', 'SI', 'NO') AS Suspension,
    IF(CAST(Unidad.capacidad AS SIGNED) >= CAST(Potencia.capacidad AS SIGNED), 'SI', 'NO') AS CapacidadDeTraccion,
    Unidad.auxiliar AS FrenoAuxiliar,
    Unidad.camara AS CamaraDeFrenado,
    Unidad.regulador AS Gobernador,
    Unidad.cinta AS Cintas,
    IF(
        Unidad.motor <> Potencia.motor
        OR CAST(Unidad.hp AS SIGNED) < CAST(Potencia.hp AS SIGNED)
        OR CAST(Unidad.torque AS SIGNED) < CAST(Potencia.torque AS SIGNED)
        OR Unidad.traccion <> Potencia.traccion
        OR CAST(Unidad.capacidad AS SIGNED) < CAST(Potencia.capacidad AS SIGNED)
        OR Unidad.auxiliar <> Potencia.auxiliar
        OR Unidad.camara <> Potencia.camara
        OR Unidad.regulador <> Potencia.regulador
        OR Unidad.cinta <> Potencia.cinta
        OR Unidad.abs <> 'ABS'
        OR Unidad.suspension <> 'Neumatica',
        'NO',
        'SI'
    ) AS Potencializada,
    CONCAT_WS(
        ', ',
        CASE WHEN Unidad.motor <> Potencia.motor THEN 'Motor electronico' END,
        CASE WHEN CAST(Unidad.hp AS SIGNED) < CAST(Potencia.hp AS SIGNED) THEN 'HP' END,
        CASE WHEN CAST(Unidad.torque AS SIGNED) < CAST(Potencia.torque AS SIGNED) THEN 'Torque' END,
        CASE WHEN Unidad.traccion <> Potencia.traccion THEN 'Traccion' END,
        CASE WHEN Unidad.abs <> 'ABS' THEN 'ABS' END,
        CASE WHEN Unidad.suspension <> 'Neumatica' THEN 'Suspension' END,
        CASE WHEN CAST(Unidad.capacidad AS SIGNED) < CAST(Potencia.capacidad AS SIGNED) THEN 'Capacidad de ejes' END,
        CASE WHEN Unidad.auxiliar <> Potencia.auxiliar THEN 'Freno auxiliar' END,
        CASE WHEN Unidad.camara <> Potencia.camara THEN 'Camara de frenado' END,
        CASE WHEN Unidad.regulador <> Potencia.regulador THEN 'Regulador de velocidad' END,
        CASE WHEN Unidad.cinta <> Potencia.cinta THEN 'Cintas reflejantes' END
    ) AS Comentarios
FROM Unidad
INNER JOIN Potencia ON Unidad.configuracion = Potencia.tipo
INNER JOIN Ubicacion ON Unidad.ubicacion = Ubicacion.ubicacion
WHERE Unidad.activo = 1
  AND (Unidad.tipo = 'Tractocamion' OR Unidad.tipo LIKE '%Unitario%')" .
report_between_dates('Unidad.fecha', $filters) .
report_equal_filter($filters['direccion'], 'Ubicacion.direccion') .
report_equal_filter($filters['gerencia'], 'Ubicacion.gerencia') .
report_equal_filter($filters['cadena'], 'Unidad.cadena') .
report_equal_filter($filters['verificador'], 'Unidad.usuario') .
" ORDER BY Ubicacion.direccion, Unidad.placa";

[$headers, $rows] = report_run($sql);
report_export_xlsx('UnidadesPotenciadas', $headers, $rows);
