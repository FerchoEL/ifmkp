<?php
require_once __DIR__ . "/mysql_compat.php";
$direccion=$_POST['direccion'];
$gerencia=$_POST['gerencia'];
$inicio=$_POST['inicio'];
$fin=$_POST['fin'];
$fecha = date_create($fin);
date_add($fecha, date_interval_create_from_date_string('1 days'));
$fin=date_format($fecha, 'Y-m-d');
$cadena=$_POST['cadena'];
$verificador=$_POST['verificador'];
?>
<?php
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

$sql_view ="
  SELECT
Unidad.ID_unidad,
Unidad.fecha,
Unidad.usuario,
Unidad.ubicacion,
Ubicacion.direccion,
Ubicacion.gerencia,
Unidad.idsap,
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
Unidad.u_fecha
FROM
Unidad
INNER JOIN Ubicacion ON Unidad.ubicacion = Ubicacion.ubicacion
where usuario='".$_POST['usuario']."'
;";
//echo $sql_view;
$result = @mysql_query($sql_view,$Connect) or die("Couldn't execute query:<br>" . mysql_error(). "<br>" . mysql_errno());
//execute query
$file_ending = "xls";
//header info for browser
header("Content-Type: application/xls");
header("Content-Disposition: attachment; filename=$filename.xls");
header("Pragma: no-cache");
header("Expires: 0");
/*******Start of Formatting for Excel*******/
//define separator (defines columns in excel & tabs in word)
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
?>