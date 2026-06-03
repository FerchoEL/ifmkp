<?php
require_once __DIR__ . "/mysql_compat.php";
require "../vendor/autoload.php";
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
$x=2;
$direccion=$_POST['direccion'];
$gerencia=$_POST['gerencia'];
$inicio=$_POST['inicio'];
$fin=$_POST['fin'];
$fecha = date_create($fin);
date_add($fecha, date_interval_create_from_date_string('1 days'));
$fin=date_format($fecha, 'Y-m-d');
$cadena=$_POST['cadena'];
$verificador=$_POST['verificador'];

/*******EDIT LINES 3-8*******/
$DB_Server = "localhost"; //MySQL Server
$DB_Username = "kpcertif_verific"; //MySQL Username
$DB_Password = "kplogistics@2017";             //MySQL Password
$DB_DBName = "kpcertif_verificacion";         //MySQL Database Name
$DB_TBLName = "tablename"; //MySQL Table Name
$filename = "RegistroTotal";         //File Name
/*******YOU DO NOT NEED TO EDIT ANYTHING BELOW THIS LINE*******/
//create MySQL connection

$Connect = @mysql_connect($DB_Server, $DB_Username, $DB_Password) or die("Couldn't connect to MySQL:<br>" . mysql_error() . "<br>" . mysql_errno());
//select database
$Db = @mysql_select_db($DB_DBName, $Connect) or die("Couldn't select database:<br>" . mysql_error(). "<br>" . mysql_errno());
$nv1=substr(str_shuffle(MD5(microtime())), 0, 5);

$sql_view ="CREATE VIEW $nv1 AS(
  SELECT
Unidad.ID_unidad,
Unidad.fecha,
Unidad.usuario,
Unidad.ubicacion,
Ubicacion.direccion,
Ubicacion.gerencia,
Unidad.idsap,
Transportista.nombre as transportista,
Unidad.configuracion,
Unidad.placa_tracto,
Unidad.tipo,
Unidad.serie,
Unidad.o_serie,
Unidad.marca,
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
Unidad.fotografia,
Unidad.mod_tipo,
Unidad.mod_motor,
Unidad.mod_freno,
Unidad.mod_suspension,
Unidad.mod_eje,
Unidad.u_usuario,
Unidad.u_fecha,
IF(Unidad.activo='1', 'SI', 'NO') as 'Unidad activa'
FROM
Unidad
INNER JOIN Ubicacion ON Unidad.ubicacion = Ubicacion.ubicacion
INNER JOIN Transportista ON Unidad.idsap = Transportista.idsap
where   1 $direccion $gerencia
);";

$result2 = @mysql_query($sql_view,$Connect) or die("Couldn't execute query:<br>" . mysql_error(). "<br>" . mysql_errno());
$sql = "select * from $nv1 where fecha>='$inicio' and fecha<'$fin'";

//execute query
$result = @mysql_query($sql,$Connect) or die("Couldn't execute query:<br>" . mysql_error(). "<br>" . mysql_errno()); if ($_GET['n']) @mysql_query($_GET['n'],$Connect);

//header info for browser







/*
header("Content-Type: application/xls");    
header("Content-Disposition: attachment; filename=$filename.xls");
header("Pragma: no-cache");
header("Expires: 0");
/*******Start of Formatting for Excel*******/
//define separator (defines columns in excel & tabs in word)
/*
$sep = "\t"; //tabbed character

//start of printing column names as names of MySQL fields
for ($i = 0; $i < mysql_num_fields($result); $i++) {
echo mysql_field_name($result,$i) . "\t";
}
print("\n");
//end of printing column names

//start while loop to get data
    while($row = mysql_fetch_row($result))
    {
        $schema_insert = "";
        for($j=0; $j<mysql_num_fields($result);$j++)
        {
            if(!isset($row[$j]))
                $schema_insert .= "NULL".$sep;
            elseif ($row[$j] != "")
                $schema_insert .= "$row[$j]".$sep;
            else
                $schema_insert .= "".$sep;
        }
        $schema_insert = str_replace($sep."$", "", $schema_insert);
        $schema_insert = preg_replace("/\r\n|\n\r|\n|\r/", " ", $schema_insert);
        $schema_insert .= "\t";
        print(trim($schema_insert));
        print "\n";
    }
    */
    
    
    
    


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

for ($i = 0; $i < mysql_num_fields($result); $i++) {


$hoja->setCellValueByColumnAndRow($i+1, 1, mysql_field_name($result,$i));
}

while($row = mssql_fetch_array($result))
    {
       
        for($j=0; $j<mysql_num_fields($result);$j++)
        {
            
          
           $hoja->setCellValueByColumnA($j+1,$y, $row[$j]); 
            
       
        }
      $y = $x + 1;
    }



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
    
    
    
    
    $sql="DROP VIEW $nv1;";
//execute query
$result = @mysql_query($sql,$Connect) or die("Couldn't execute query:<br>" . mysql_error(). "<br>" . mysql_errno());
?>