<?php
require_once __DIR__ . "/mysql_compat.php";
$direccion=$_POST['direccion'];
$gerencia=$_POST['gerencia'];
$inicio=$_POST['inicio'];
$fin=$_POST['fin'];
$fecha = date_create($fin);
date_add($fecha, date_interval_create_from_date_string('1 days'));
$fin=date_format($fecha, 'Y-m-d');
//echo "<br>fin = ".$_POST['fin']." / fin + 1 =".$fin."<br>" ;
$cadena=$_POST['cadena'];
$verificador=$_POST['verificador'];
?>
<?php
/*******EDIT LINES 3-8*******/
$DB_Server = "localhost"; //MySQL Server
$DB_Username = "kpcertif_verific"; //MySQL Username
$DB_Password = "kplogistics@2017";             //MySQL Password
$DB_DBName = "kpcertif_verificacion";         //MySQL Database Name
$filename = "Verificaciones";         //File Name
/*******YOU DO NOT NEED TO EDIT ANYTHING BELOW THIS LINE*******/
//create MySQL connection

$Connect = @mysql_connect($DB_Server, $DB_Username, $DB_Password) or die("Couldn't connect to MySQL:<br>" . mysql_error() . "<br>" . mysql_errno());
//select database
mysql_set_charset('utf8', $Connect);
$Db = @mysql_select_db($DB_DBName, $Connect) or die("Couldn't select database:<br>" . mysql_error(). "<br>" . mysql_errno());

$nv1=substr(str_shuffle(MD5(microtime())), 0, 5);

$sql2="CREATE VIEW $nv1 AS ( SELECT
Verificacion.ID_verificacion,
Verificacion.fecha,
Verificacion.fecha_prox,
Verificacion.usuario,
Verificacion.ubicacion,
Ubicacion.direccion,
Ubicacion.gerencia,
Verificacion.cadena,
Verificacion.operador,
Verificacion.configuracion,
Verificacion.transportista,
Verificacion.p_motriz,
Verificacion.s_motriz,
Verificacion.p_semirremolque,
Verificacion.s_semirremolque,
Verificacion.p_convertidor,
Verificacion.s_convertidor,
Verificacion.p_remolque,
Verificacion.s_remolque,
Verificacion.estatus,
Verificacion.comentarios
FROM
Verificacion
INNER JOIN Ubicacion ON Verificacion.ubicacion = Ubicacion.ubicacion
where 1 $direccion $gerencia and usuario='".$_POST['nombre']."' ); ";
//echo "Vista = <br> $sql2 <br>";
$result = @mysql_query($sql2,$Connect) or die("Couldn't execute query:<br>" . mysql_error(). "<br>" . mysql_errno());

 $sql = "SELECT
  $nv1.ID_verificacion AS FOLIO,
  DATE_FORMAT(
    $nv1.fecha,
    '%d/%m/%Y'
  ) AS FECHA,

IF (
  $nv1.estatus = 'NO APROBADO',
  'INMEDIATA',
  DATE_FORMAT(
    $nv1.fecha_prox,
    '%d/%m/%Y'
  )
) AS PROXIMA,
 $nv1.usuario AS VERIFICADOR,
 $nv1.ubicacion AS UN,
 $nv1.cadena AS CADENA,
 $nv1.operador AS OPERADOR,
 $nv1.configuracion AS CONF,
 $nv1.p_motriz AS UMOTRIZ,
 $nv1.p_semirremolque AS SEMIRREMOLQUE,
 $nv1.p_convertidor AS DOLLY,
 $nv1.p_remolque AS REMOLQUE,
 $nv1.estatus AS RESULTADO,
 $nv1.comentarios AS COMENTARIOS,
 $nv1.transportista AS TRANSPORTISTA
FROM
  $nv1
";

//execute query
$result = @mysql_query($sql,$Connect) or die("Couldn't execute query:<br>" . mysql_error(). "<br>" . mysql_errno());
$file_ending = "xls";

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
    
$sql="DROP VIEW $nv1;";
//execute query
$result = @mysql_query($sql,$Connect) or die("Couldn't execute query:<br>" . mysql_error(). "<br>" . mysql_errno());
?>