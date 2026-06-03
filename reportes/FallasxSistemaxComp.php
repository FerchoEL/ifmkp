<?php
require_once __DIR__ . "/mysql_compat.php";
    $direccion=$_POST['direccion'];
    $gerencia=$_POST['gerencia'];
    $inicio=$_POST['inicio'];
    $fin=$_POST['fin'];
    $fecha = date_create($fin);date_add($fecha, date_interval_create_from_date_string('1 days'));
    $fin=date_format($fecha, 'Y-m-d');
    $cadena=$_POST['cadena'];
    $verificador=$_POST['verificador'];
    /*******EDIT LINES 3-8*******/
    $DB_Server = "localhost";
    //MySQL Server
    $DB_Username = "kpcertif_verific";
    //MySQL Username
    $DB_Password = "kplogistics@2017";             
    //MySQL Password
    $DB_DBName = "kpcertif_verificacion";         
    //MySQL Database Name
    $DB_TBLName = "tablename"; 
    //MySQL Table Name
    $filename = "FallasxSistemaxComp";         
    //File Name/*******YOU DO NOT NEED TO EDIT ANYTHING BELOW THIS LINE*******///create MySQL connection
    $Connect = @mysql_connect($DB_Server, $DB_Username, $DB_Password) or die("Couldn't connect to MySQL:<br>" . mysql_error() . "<br>" . mysql_errno());
    //select database
    $Db = @mysql_select_db($DB_DBName, $Connect) or die("Couldn't select database:<br>" . mysql_error(). "<br>" . mysql_errno());$nv1=substr(str_shuffle(MD5(microtime())), 0, 5);
    $sql2="CREATE VIEW $nv1 AS(
            SELECT 
            Detalle.ID_detalle,
            Detalle.ID_verificacion,
            Detalle.ID_campo,
            Detalle.estatus,
            Campo.sistema,
            Ubicacion.direccion,
            Verificacion.fecha_real AS fecha,
            Ubicacion.gerencia,
            Ubicacion.ubicacion,
            Verificacion.cadena,
            Verificacion.configuracion,
            Campo.up,
            Campo.ut,
            Campo.uv,
            Campo.uq,
            Campo.c,
            Campo.mup,
            Campo.mut,
            Campo.muv,
            Campo.muq,
            Campo.tracto,
            Campo.rp,
            Campo.rt,
            Campo.rv,
            Campo.rq,
            Campo.convertidor,
            Unidad.tipo
            FROM
            Detalle
            INNER JOIN Campo ON Detalle.ID_campo = Campo.ID_campo
            INNER JOIN Verificacion ON Detalle.ID_verificacion = Verificacion.ID_verificacion
            INNER JOIN Ubicacion ON Verificacion.ubicacion = Ubicacion.ubicacion
            INNER JOIN Unidad ON Verificacion.p_motriz = Unidad.placa
            WHERE  Detalle.estatus = 'NO CUMPLE' 
            and Verificacion.fecha_real>='$inicio' 
            and Verificacion.fecha_real<'$fin' $direccion $gerencia $cadena) ";
    //echo "Vista = <br> $sql2 <br><br>";
    $result = @mysql_query($sql2,$Connect) or die("Couldn't execute query:<br>" . mysql_error(). "<br>" . mysql_errno());
    $mesini=substr($inicio,5,2);
    $mesfin=substr($fin,5,2);
    $coma="";
    $sql = "SELECT 
            sistema AS Sistema,
            (SELECT  count(*) FROM  $nv1 WHERE  sistema = U.sistema  AND tipo = 'Camioneta') AS `Camioneta`,
            (SELECT  count(*) FROM  $nv1 WHERE  sistema = U.sistema  AND tipo like '%Unitario%') AS `Unitario`,
            (SELECT  count(*) FROM  $nv1 WHERE  sistema = U.sistema  AND tipo = 'Tractocamion') AS `Tractocamion`,
            (SELECT  count(*) FROM  $nv1 WHERE  sistema = U.sistema  AND tipo like '%Remolque%') AS `Remolque`,
            (SELECT  count(*) FROM  $nv1 WHERE  sistema = U.sistema  AND tipo = 'Convertidor') AS `Convertidor`
            FROM $nv1 AS U 
            GROUP BY U.sistema";
            //echo $sql;
            //execute query
            $result = @mysql_query($sql,$Connect) or die("Couldn't execute query:<br>" . mysql_error(). "<br>" . mysql_errno());
            $file_ending = "xls";
            //header info for browser
            header("Content-Type: application/xls");
            header("Content-Disposition: attachment; filename=$filename.xls");
            header("Pragma: no-cache");header("Expires: 0");
            /*******Start of Formatting for Excel*******/
            //define separator (defines columns in excel & tabs in word)
            $sep = "\t"; 
            //tabbed character
            //start of printing column names as names of MySQL fields
            for ($i = 0; $i < mysql_num_fields($result); $i++) {
                echo mysql_field_name($result,$i) . "\t";
            }
            print("\n");
            //end of printing column names
            //start while loop to get data   
            while($row = mysql_fetch_row($result)){        
                $schema_insert = "";        
                for($j=0; $j<mysql_num_fields($result);$j++){            
                    if(!isset($row[$j]))                
                        $schema_insert .= "NULL".$sep;            
                    elseif ($row[$j] != "")                
                    $schema_insert .= "$row[$j]".$sep;            
                    else                
                    $schema_insert .= "".$sep;        
                }        
                $schema_insert = str_replace($sep."$", "", $schema_insert);        
                $schema_insert = preg_replace("/\r\n|\n\r|\n|\r/", " ", $schema_insert);        
                $schema_insert .= "\t";        print(trim($schema_insert));        
                print "\n";    
            }
            $sql="DROP VIEW $nv1;";
            //execute query
        $result = @mysql_query($sql,$Connect) or die("Couldn't execute query:<br>" . mysql_error(). "<br>" . mysql_errno());
?>