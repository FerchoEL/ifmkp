<?php

 require_once("dbcontroller.php");
 $db_handle = new DBController();

   

$query_vista ="CREATE VIEW vista AS(select v2.p_motriz,v2.s_motriz,v2.ubicacion,v2.estatus,v2.cadena,
u1.gerencia,u1.direccion,v2.fecha_real,v2.fecha_prox,v2.tipo,v2.configuracion
from (select DISTINCT(v1.ID_verificacion), v1.p_motriz,v1.s_motriz,v1.ubicacion,v1.estatus,v1.cadena,
v1.fecha_real,v1.fecha_prox,Unidad.tipo,Unidad.configuracion
from Verificacion as v1 LEFT  JOIN Unidad on v1.p_motriz=Unidad.placa  where v1.fecha_real > date_add(NOW(), interval -3 month) and Unidad.configuracion <> '') as v2,
Ubicacion as u1
where u1.ubicacion = v2.ubicacion and  v2.cadena <> ''  ORDER BY v2.cadena );";

$query_granel ="SELECT cadena ,gerencia AS region,
(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Granel' and configuracion='Torton') AS torton,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Granel' and configuracion='Rabon') AS rabon,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Granel' and configuracion='Camioneta') AS camioneta,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Granel' and configuracion='Trailer') AS trailer,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Granel' and configuracion='Full') AS 'full',
    (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Granel') AS ins,
    (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Granel'and vista.estatus='NO APROBADO' ) AS 'no_ap',
    (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Granel' and  Date_format(vista.fecha_real,'%Y/%M') = Date_format(CURDATE(),'%Y/%M' ) )AS 'cap_m'
    FROM
      vista AS U where U.cadena='Granel'
    GROUP BY
      U.gerencia order by U.gerencia;";
$query_agregados ="SELECT cadena , gerencia AS region,
(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Agregados' and configuracion='Torton') AS torton,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Agregados' and configuracion='Rabon') AS rabon,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Agregados' and configuracion='Camioneta') AS camioneta,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Agregados' and configuracion='Trailer') AS trailer,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Agregados' and configuracion='Full') AS 'full',
      (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Agregados') AS ins,
      (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Agregados'and vista.estatus='NO APROBADO' ) AS 'no_ap',
      (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Agregados' and  Date_format(vista.fecha_real,'%Y/%M') = Date_format(CURDATE(),'%Y/%M' ) )AS 'cap_m'
      FROM
        vista AS U where U.cadena='Agregados'
      GROUP BY
        U.gerencia order by U.gerencia;";

$query_materia ="SELECT cadena , gerencia AS region,
(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Materia Prima' and configuracion='Torton') AS torton,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Materia Prima' and configuracion='Rabon') AS rabon,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Materia Prima' and configuracion='Camioneta') AS camioneta,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Materia Prima' and configuracion='Trailer') AS trailer,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Materia Prima' and configuracion='Full') AS 'full',
      (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Materia Prima') AS ins,
      (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Materia Prima'and vista.estatus='NO APROBADO' ) AS 'no_ap',
      (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Materia Prima' and  Date_format(vista.fecha_real,'%Y/%M') = Date_format(CURDATE(),'%Y/%M' ) )AS 'cap_m'
      FROM
        vista AS U where U.cadena='Materia Prima'
      GROUP BY
       U.gerencia order by U.gerencia;";
        
$query_aditivos ="SELECT cadena , gerencia AS region,
(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Aditivos' and configuracion='Torton') AS torton,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Aditivos' and configuracion='Rabon') AS rabon,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Aditivos' and configuracion='Camioneta') AS camioneta,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Aditivos' and configuracion='Trailer') AS trailer,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Aditivos' and configuracion='Full') AS 'full',
      (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Aditivos') AS ins,
      (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Aditivos'and vista.estatus='NO APROBADO' ) AS 'no_ap',
      (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Aditivos' and  Date_format(vista.fecha_real,'%Y/%M') = Date_format(CURDATE(),'%Y/%M' ) )AS 'cap_m'
        FROM
          vista AS U where U.cadena='Aditivos'
        GROUP BY
          U.gerencia order by U.gerencia;";

$query_sacos =" SELECT cadena , gerencia AS region,
(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Sacos' and configuracion='Torton') AS torton,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Sacos' and configuracion='Rabon') AS rabon,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Sacos' and configuracion='Camioneta') AS camioneta,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Sacos' and configuracion='Trailer') AS trailer,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Sacos' and configuracion='Full') AS 'full',
        (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Sacos') AS ins,
        (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Sacos'and vista.estatus='NO APROBADO' ) AS 'no_ap',
        (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Sacos' and  Date_format(vista.fecha_real,'%Y/%M') = Date_format(CURDATE(),'%Y/%M' ) )AS 'cap_m'
        FROM
          vista AS U where U.cadena='Sacos'
        GROUP BY
          U.gerencia order by U.gerencia;";

$query_contenedores ="SELECT cadena , gerencia AS region,
(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Contenedores' and configuracion='Torton') AS torton,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Contenedores' and configuracion='Rabon') AS rabon,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Contenedores' and configuracion='Camioneta') AS camioneta,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Contenedores' and configuracion='Trailer') AS trailer,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Contenedores' and configuracion='Full') AS 'full',
        (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Contenedores') AS ins,
        (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Contenedores'and vista.estatus='NO APROBADO' ) AS 'no_ap',
        (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Contenedores' and  Date_format(vista.fecha_real,'%Y/%M') = Date_format(CURDATE(),'%Y/%M' ) )AS 'cap_m'
      FROM
        vista AS U where U.cadena='Contenedores'
      GROUP BY
        U.gerencia order by U.gerencia;";

$query_firsu ="SELECT cadena , gerencia AS region,
(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Firsu' and configuracion='Torton') AS torton,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Firsu' and configuracion='Rabon') AS rabon,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Firsu' and configuracion='Camioneta') AS camioneta,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Firsu' and configuracion='Trailer') AS trailer,
	(SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Firsu' and configuracion='Full') AS 'full',
      (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Firsu') AS ins,
      (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Firsu'and vista.estatus='NO APROBADO' ) AS 'no_ap',
      (SELECT  count(*) FROM  vista  WHERE gerencia=U.gerencia and  cadena='Firsu' and  Date_format(vista.fecha_real,'%Y/%M') = Date_format(CURDATE(),'%Y/%M' ) )AS 'cap_m'
      FROM
        vista AS U where U.cadena='Firsu'
      GROUP BY
        U.gerencia order by U.gerencia;";
$indices=array();
$tflota=$tins=$tnins=$tpen=$tinsm="=SUMA(";
$x=4;

$html="<table border='1' class='table_design' id='report_ins_x_dir'>";
//$html.="<tr><td colspan='9'><br></td></tr>    ";
$html.="<tr>
      <th Colspan='2'></th>
      <th>ULT. 3 MESES</th>
      <th Colspan='4'></th>
      
      </tr>";


    $db_handle->runQuery($query_vista);


    $rgranel = $db_handle->runQuery($query_granel);
    if ($rgranel)
    {
 $html.="<tr>
      <th>GRANEL</th>
      <th Colspan='6'></th>
      </tr>";

$html.="<tr>
      <th>Direccion</th>
      <th>Total flota</th>
      <th>Tipo de vehiculo</th>
      <th>Inspeccionadas</th>
      <th>No aprobadas</th>
      <th>Pendientes</th>
      <th>Inspeccionadas en el mes</th>
      <th>Avance</th>
      </tr>";

      foreach($rgranel as $rgranel1)
      {
        
        $html.="<tr>";
        $html.="<td>".$rgranel1["region"]."</td>";
        $html.="<td> </td>";
         $html.="<td> Torton: ".$rgranel1["torton"].", Rabon: ".$rgranel1["rabon"].", Sencillo: ".$rgranel1["trailer"].", Camioneta: ".$rgranel1["camioneta"].", Full: ".$rgranel1["full"]." </td>";

        $html.="<td>".$rgranel1["ins"]." </td>";
        $html.="<td>".$rgranel1["no_ap"]."</td>";
        $html.="<td>=B$x-D$x</td>";
        $html.="<td>".$rgranel1["cap_m"]."</td>";
        $html.="<td>=+(B$x-F$x)/B$x</td>";
        $html.="</tr>"; 
        $indices[]=$x;
        $x++;
      
      }
$html.="<tr>
        <td colspan='7'><br></td>
        </tr>";
  }
  
  
    $ragregados = $db_handle->runQuery($query_agregados);
    if ($ragregados)
    {
 $html.="<tr>
      <th>AGREGADOS</th>
      <th Colspan='6'></th>
      </tr>";

$html.="<tr>
      <th>Direccion</th>
      <th>Total flota</th>
      <th>Tipo de vehiculo</th>
      <th>Inspeccionadas</th>
      <th>No aprobadas</th>
      <th>Pendientes</th>
      <th>Inspeccionadas en el mes</th>
      <th>Avance</th>
      </tr>";
if($x>4){$x=$x+3;}
      foreach($ragregados as $ragregados1)
      {

        $html.="<tr>";
        $html.="<td>".$ragregados1["region"]."</td>";
        $html.="<td> </td>";
         $html.="<td> Torton: ".$ragregados1["torton"].", Rabon: ".$ragregados1["rabon"].", Sencillo: ".$ragregados1["trailer"].", Camioneta: ".$ragregados1["camioneta"].", Full: ".$ragregados1["full"]." </td>";
        $html.="<td>".$ragregados1["ins"]." </td>";
        $html.="<td>".$ragregados1["no_ap"]."</td>";
        $html.="<td>=B$x-D$x</td>";
        $html.="<td>".$ragregados1["cap_m"]."</td>";
       $html.="<td>=+(B$x-F$x)/B$x</td>";
        $html.="</tr>"; 
        $indices[]=$x;
        $x++;
      }
$html.="<tr>
        <td colspan='7'><br></td>
        </tr>";
  }
  
  
   $rmateria = $db_handle->runQuery($query_materia);
    if ($rgranel)
    {
 $html.="<tr>
      <th>MATERIA PRIMA</th>
      <th Colspan='6'></th>
      </tr>";

$html.="<tr>
      <th>Direccion</th>
      <th>Total flota</th>
        <th>Tipo de vehiculo</th>
      <th>Inspeccionadas</th>
      <th>No aprobadas</th>
      <th>Pendientes</th>
      <th>Inspeccionadas en el mes</th>
      <th>Avance</th>
      </tr>";
if($x>4){$x=$x+3;}
      foreach($rmateria as $rmateria1)
      {

        $html.="<tr>";
        $html.="<td>".$rmateria1["region"]."</td>";
        $html.="<td> </td>";
        $html.="<td> Torton: ".$rmateria1["torton"].", Rabon: ".$rmateria1["rabon"].", Sencillo: ".$rmateria1["trailer"].", Camioneta: ".$rmateria1["camioneta"].", Full: ".$rmateria1["full"]." </td>";

        $html.="<td>".$rmateria1["ins"]." </td>";
        $html.="<td>".$rmateria1["no_ap"]."</td>";
        $html.="<td>=B$x-D$x</td>";
        $html.="<td>".$rmateria1["cap_m"]."</td>";
        $html.="<td>=+(B$x-F$x)/B$x</td>";
        $html.="</tr>"; 
        $indices[]=$x;
        $x++;
      }
$html.="<tr>
        <td colspan='7'><br></td>
        </tr>";
  }
 
  
 $raditivos = $db_handle->runQuery($query_aditivos);
    if ($raditivos)
    {
 $html.="<tr>
      <th>ADITIVOS</th>
      <th Colspan='6'></th>
      </tr>";

$html.="<tr>
      <th>Direccion</th>
      <th>Total flota</th>
        <th>Tipo de vehiculo</th>
      <th>Inspeccionadas</th>
      <th>No aprobadas</th>
      <th>Pendientes</th>
      <th>Inspeccionadas en el mes</th>
      <th>Avance</th>
      </tr>";
if($x>4){$x=$x+3;}
      foreach($raditivos as $raditivos1)
      {

        $html.="<tr>";
        $html.="<td>".$raditivos1["region"]."</td>";
        $html.="<td> </td>";
   $html.="<td> Torton: ".$raditivos1["torton"].", Rabon: ".$raditivos1["rabon"].", Sencillo: ".$raditivos1["trailer"].", Camioneta: ".$raditivos1["camioneta"].", Full: ".$raditivos1["full"]." </td>";

        $html.="<td>".$raditivos1["ins"]." </td>";
        $html.="<td>".$raditivos1["no_ap"]."</td>";
        $html.="<td>=B$x-D$x</td>";
        $html.="<td>".$raditivos1["cap_m"]."</td>";
        $html.="<td>=+(B$x-F$x)/B$x</td>";
        $html.="</tr>"; 
        $indices[]=$x;
       $x++; 
      }
$html.="<tr>
        <td colspan='7'><br></td>
        </tr>";
  }
  
   $rsacos = $db_handle->runQuery($query_sacos);
    if ($rsacos)
    {
 $html.="<tr>
      <th>SACOS</th>
      <th Colspan='6'></th>
      </tr>";

$html.="<tr>
      <th>Direccion</th>
      <th>Total flota</th>
      <th>Tipo de vehiculo</th>
      <th>Inspeccionadas</th>
      <th>No aprobadas</th>
      <th>Pendientes</th>
      <th>Inspeccionadas en el mes</th>
      <th>Avance</th>
      </tr>";
if($x>4){$x=$x+3;}
      foreach($rsacos as $rsacos1)
      {

        $html.="<tr>";
        $html.="<td>".$rsacos1["region"]."</td>";
        $html.="<td> </td>";
        $html.="<td> Torton: ".$rsacos1["torton"].", Rabon: ".$rsacos1["rabon"].", Sencillo: ".$rsacos1["trailer"].", Camioneta: ".$rsacos1["camioneta"].", Full: ".$rsacos1["full"]." </td>";

        $html.="<td>".$rsacos1["ins"]." </td>";
        $html.="<td>".$rsacos1["no_ap"]."</td>";
        $html.="<td>=B$x-D$x</td>";
        $html.="<td>".$rsacos1["cap_m"]."</td>";
       $html.="<td>=+(B$x-F$x)/B$x</td>";
        $html.="</tr>";
        $indices[]=$x;
        $x++;
      }
$html.="<tr>
        <td colspan='7'><br></td>
        </tr>";
  }
    
    $rcontenedores = $db_handle->runQuery($query_contenedores);
    if ($rcontenedores)
    {
 $html.="<tr>
      <th>CONTENEDORES</th>
      <th Colspan='6'></th>
      </tr>";

$html.="<tr>
      <th>Direccion</th>
      <th>Total flota</th>
      <th>Tipo de vehiculo</th>
      <th>Inspeccionadas</th>
      <th>No aprobadas</th>
      <th>Pendientes</th>
      <th>Inspeccionadas en el mes</th>
      <th>Avance</th>
      </tr>";
if($x>4){$x=$x+3;}
      foreach($rcontenedores as $rcontenedores1)
      {

        $html.="<tr>";
        $html.="<td>".$rcontenedores1["region"]."</td>";
        $html.="<td> </td>";
                $html.="<td> Torton: ".$rcontenedores1["torton"].", Rabon: ".$rcontenedores1["rabon"].", Sencillo: ".$rcontenedores1["trailer"].", Camioneta: ".$rcontenedores1["camioneta"].", Full: ".$rcontenedores1["full"]." </td>";

        $html.="<td>".$rcontenedores1["ins"]." </td>";
        $html.="<td>".$rcontenedores1["no_ap"]."</td>";
        $html.="<td>=B$x-D$x</td>";
        $html.="<td>".$rcontenedores1["cap_m"]."</td>";
        $html.="<td>=+(B$x-F$x)/B$x</td>";
        $html.="</tr>"; 
        $indices[]=$x;
        $x++;
      }
$html.="<tr>
        <td colspan='7'><br></td>
        </tr>";
  }
 
 
  $rfirsu = $db_handle->runQuery($query_firsu);
    if ($rfirsu)
    {
 $html.="<tr>
      <th>FIRSU</th>
      <th Colspan='6'></th>
      </tr>";

$html.="<tr>
      <th>Direccion</th>
      <th>Total flota</th>
      <th>Tipo de vehiculo</th>
      <th>Inspeccionadas</th>
      <th>No aprobadas</th>
      <th>Pendientes</th>
      <th>Inspeccionadas en el mes</th>
      <th>Avance</th>
      </tr>";
if($x>4){$x=$x+3;}
      foreach($rfirsu as $rfirsu1)
      {

        $html.="<tr>";
        $html.="<td>".$rfirsu1["region"]."</td>";
        $html.="<td> </td>";
    $html.="<td> Torton: ".$rfirsu1["torton"].", Rabon: ".$rfirsu1["rabon"].", Sencillo: ".$rfirsu1["trailer"].", Camioneta: ".$rfirsu1["camioneta"].", Full: ".$rfirsu1["full"]." </td>";

        $html.="<td>".$rfirsu1["ins"]." </td>";
        $html.="<td>".$rfirsu1["no_ap"]."</td>";
        $html.="<td>=B$x-D$x</td>";
        $html.="<td>".$rfirsu1["cap_m"]."</td>";
        $html.="<td>=+(B$x-F$x)/B$x</td>";
        $html.="</tr>"; 
        $indices[]=$x;
        $x++;
      }
$html.="<tr>
        <td colspan='7'><br></td>
        </tr>";
  } 

    
  $db_handle->runQuery("DROP VIEW vista;");
  
 
  
for ($i=0;$i<count($indices);$i++){
    
   
    $tflota.="+B".$indices[$i];
    $tins.="+D".$indices[$i];
    $tnins.="+E".$indices[$i];
    $tpen.="+F".$indices[$i];
    $tinsm.="+G".$indices[$i];
}
  $tflota.=")";
  $tins.=")";
  $tnins.=")";
  $tpen.=")";
  $tinsm.=")";
  $x++;
        $html.="<tr>";
        $html.="<td>Total</td>";
        $html.="<td>".$tflota." </td>";
        $html.="<td></td>";
        $html.="<td>".$tins." </td>";
        $html.="<td>".$tnins."</td>";
        $html.="<td>".$tpen."</td>";
        $html.="<td>".$tinsm."</td>";
        $html.="<td>=+(B$x-F$x)/B$x</td>";
        $html.="</tr>"; 
        $html.="</table>";
         echo $html;

$file1.=header('Content-disposition: attachment; filename=filename.xls'); 
$file1.=header("Content-type: application/vnd.ms-excel; name='excel"); 
$file1.=readfile('/file/filename.xls'); 
 $html;

$file1.=$html;

$fp1 = fopen('/home/kpcertification/public_html/verificacion/reportes/file/Resultados_IFM_Trimestral.xls', "w");
fwrite($fp1, $file1);
	fclose($fp1);

////Envio de Email
 $boundary= md5(time()); //valor boundary
	$htmlalt_boundary= $boundary. "_htmlalt"; //boundary suplementario
	$subject="Reporte de verificaciones"; //titulo del correo
 
	//cabeceras para enviar correo en formato HTML
	$headers = "MIME-Version: 1.0\r\n";
	$headers .= "Content-Type: multipart/mixed; boundary=\"". $boundary. "\"\r\n"; //datos mixteados 
	$headers .= "From: <support@kpcertification.com>\r\n"; //correo del que lo envia
 
	//incia cuerpo del mensaje que se visualiza
	$cuerpo="--". $boundary. "\r\n";
	$cuerpo .= "Content-Type: multipart/alternative; boundary=\"". $htmlalt_boundary. "\"\r\n\r\n"; //contenido alternativo: texto o html
	$cuerpo .= "--". $htmlalt_boundary. "\r\n";
	
	$cuerpo .= "Content-Type: text/html; charset=iso-8859-1\r\n";
	$cuerpo .= "Content-Transfer-Encoding: 8bits\r\n\r\n";
    $cuerpo .= "\r\n\r\n";
     $cuerpo .= "Buen día.\n";
     $cuerpo .= "Envio el reporte de verificaciones.\n";
	$cuerpo .= "--". $htmlalt_boundary. "--\r\n\r\n"; //fin cuerpo mensaje a mostrar

	
	//archivos adjuntos
	
		$archivo= "Resultados_IFM_Trimestral.xls";
	$buf_type= "application/vnd.ms-excel"; //obtenemos tipo archivo
 
      echo  $fp= fopen( "/home/kpcertification/public_html/verificacion/reportes/file/".$archivo, "r" ); //abrimos archivo
		$buf= fread( $fp, filesize("/home/kpcertification/public_html/verificacion/reportes/file/".$archivo) ); //leemos archivo completamente
		fclose($fp); //cerramos apuntador;
 
		$cuerpo .= "--". $boundary. "\r\n";
		$cuerpo .= "Content-Type: ". $buf_type. "; name=\"". $archivo. "\"\r\n"; //envio directo de datos
		$cuerpo .= "Content-Transfer-Encoding: base64\r\n";
		$cuerpo .= "Content-Disposition: attachment; filename=\"". $archivo. "\"\r\n\r\n";
		$cuerpo .= base64_encode($buf). "\r\n\r\n";
	
	$cuerpo .= "--". $boundary. "--\r\n\r\n"; 
 
    echo $cuerpo;
	mail("lufeesle@gmail.com", $subject, $cuerpo, $headers) ;
mail("ilianapaulina.ramosluquins@ext.cemex.com,alfonso.suarezl@cemex.com,miguel.ogazon@cemex.com,fernando.espinosa@kplogistics.com.mx", $subject, $cuerpo, $headers) ;
?>