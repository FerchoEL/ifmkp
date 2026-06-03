<?php
header('Content-Type: application/json; charset=utf-8');

require_once("dbcontroller.php");

$db_handle = new DBController();
$term = trim($_GET['placa'] ?? '');

if ($term === '') {
    echo json_encode([
        'error' => true,
        'message' => 'Consulta vacia',
    ]);
    exit;
}

$term = strtoupper($term);
$safe_term = str_replace("'", "''", $term);

$sql = "SELECT
    ID_unidad,
    placa,
    qr,
    configuracion,
    tipo,
    t_placa,
    permiso
FROM Unidad
WHERE placa='$safe_term' OR qr='$safe_term'
LIMIT 1";

$rows = $db_handle->runQuery($sql);

if (!$rows) {
    echo json_encode([
        'error' => true,
        'message' => 'Unidad no encontrada',
    ]);
    exit;
}

$row = $rows[0];
$tipo = $row['tipo'];
$t_placa = $row['t_placa'];
$permiso = $row['permiso'];

if (preg_match('/Unitario/', $tipo) || $tipo === 'Tractocamion' || $tipo === 'Camioneta') {
    if ($t_placa === 'Federal' || $permiso === 'SI') {
        $opciones = "<option value='1'>Certificado de condiciones fisico-mecánicas</option>
        <option value='2'>Certificado no emisiones</option>
        <option value='3'>Póliza de seguros (Daños a terceros)</option>
        <option value='4'>Rutinas de mantenimiento</option>";
    } else {
        $opciones = "<option value='3'>Póliza de seguros (Daños a terceros)</option>
        <option value='4'>Rutinas de mantenimiento</option>";
    }
} elseif (preg_match('/Remolque/', $tipo)) {
    $opciones = "<option value='4'>Rutinas de mantenimiento</option>";
} else {
    $opciones = "<option value='3'>Póliza de seguros (Daños a terceros)</option>
    <option value='4'>Rutinas de mantenimiento</option>";
}

echo json_encode([
    'error' => false,
    'ID_Unidad' => $row['ID_unidad'],
    'placa' => $row['placa'],
    'qr' => $row['qr'],
    'conf' => $row['configuracion'],
    'tipo_unidad' => $tipo,
    'permiso' => $permiso,
    't_placa' => $t_placa,
    'opciones' => $opciones,
]);
