<?php
require "../vendor/autoload.php";
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

$today = getdate();

 
$documento = new Spreadsheet();
$documento
    ->getProperties()
    ->setCreator("Fernando Espinosa")
    ->setLastModifiedBy($today) // última vez modificado por
    ->setTitle('Reporte 1')
    ->setSubject('')
    ->setDescription('Este documento fue generado por KPLOGISTICS')
    ->setKeywords('')
    ->setCategory('');

$hoja = $documento->getActiveSheet();


$hoja->setTitle("El título de la hoja");
$hoja->setCellValueByColumnAndRow(1, 1, "Un valor en 1, 1");
$hoja->setCellValue("B2", "Este va en B2");
$hoja->setCellValue("A3", "Parzibyte");


$nombreDelDocumento = "Mi primer archivo.xlsx";
/**
 * Los siguientes encabezados son necesarios para que
 * el navegador entienda que no le estamos mandando
 * simple HTML
 * Por cierto: no hagas ningún echo ni cosas de esas; es decir, no imprimas nada
 */
 
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $nombreDelDocumento . '"');
header('Cache-Control: max-age=0');
 
$writer = IOFactory::createWriter($documento, 'Xlsx');
$writer->save('php://output');
exit;
?>