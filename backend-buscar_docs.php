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
    t1.ID_unidad,
    t1.placa,
    t1.qr,
    t2.img_cer_FM,
    t2.img_pol_seg,
    t2.img_cer_Nem,
    t2.img_Mtto
FROM Unidad AS t1
LEFT JOIN Documentos_unidad AS t2
    ON t1.ID_unidad = t2.ID_unidad
WHERE t1.placa='$safe_term' OR t1.qr='$safe_term'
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
$base_path = 'fotos/' . $row['ID_unidad'] . '/';

$response = [
    'error' => false,
    'ID_Unidad' => $row['ID_unidad'],
    'placa' => $row['placa'],
    'qr' => $row['qr'],
    'img_cer_FM' => !empty($row['img_cer_FM']) ? $base_path . basename($row['img_cer_FM']) : '',
    'img_pol_seg' => !empty($row['img_pol_seg']) ? $base_path . basename($row['img_pol_seg']) : '',
    'img_cer_Nem' => !empty($row['img_cer_Nem']) ? $base_path . basename($row['img_cer_Nem']) : '',
    'img_Mtto' => !empty($row['img_Mtto']) ? $base_path . basename($row['img_Mtto']) : '',
];

echo json_encode($response);
