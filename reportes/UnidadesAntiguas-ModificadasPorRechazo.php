<?php

 require_once("dbcontroller.php");
 $db_handle = new DBController();



$query_centro ="SELECT
configuracion,
(SELECT  count(DISTINCT ID_unidad) FROM  indicadores_d  WHERE direccion='centro' and configuracion=U.configuracion and (modelo<2009 or modificado=1 )) AS 'UMod',
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE direccion='centro' and configuracion=U.configuracion and (modelo<2009 or modificado=1) and ID_verificacion <>''  ) AS 'Verif',
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE  direccion = 'centro' and configuracion=U.configuracion  AND (ID_campo>0 and ID_campo<15) and (modelo<2009 or modificado=1) and ID_verificacion <>''  and estatus like 'NO aprobado') AS Basicos,
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE  direccion = 'centro' and configuracion=U.configuracion   AND (ID_campo>14 and ID_campo<46) and (modelo<2009 or modificado=1) and ID_verificacion <>'' and estatus like 'NO aprobado') AS Funcionales,
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE  direccion = 'centro' and configuracion=U.configuracion  AND (ID_campo>45 and ID_campo<515) and (modelo<2009 or modificado=1 )and ID_verificacion <>''  and estatus like 'NO aprobado') AS 'Nom-68',
(SELECT  count(DISTINCT indicadores_d.ID_unidad ) FROM  TMV_ant_mod, indicadores_d  WHERE  TMV_ant_mod.ID_MV =indicadores_d.ID_verificacion and TMV_ant_mod.ID_unidad=indicadores_d.ID_unidad and indicadores_d.direccion='centro'  and indicadores_d.configuracion=U.configuracion  and indicadores_d.estatus like 'Aprobado%' ORDER BY ID_MV) AS 'Aprobadas',
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE direccion='centro' and configuracion=U.configuracion and (modelo<2009 or modificado=1) and estatus like 'NO aprobado' ) AS 'No Aprobadas',
(SELECT  count(DISTINCT indicadores_d.ID_unidad ) FROM  TMVR_ant_mod, indicadores_d  WHERE  TMVR_ant_mod.ID_unidad=indicadores_d.ID_unidad and TMVR_ant_mod.ID_unidad=indicadores_d.ID_unidad and indicadores_d.direccion='centro'  and indicadores_d.configuracion=U.configuracion  and TMVR_ant_mod.ID_MVR <indicadores_d.ID_verificacion ORDER BY ID_MVR) AS 'Ya trabajando'

FROM U
GROUP BY U.configuracion
order by configuracion;";




      
$query_sureste ="SELECT
configuracion,
(SELECT  count(DISTINCT ID_unidad) FROM  indicadores_d  WHERE direccion='sureste' and configuracion=U.configuracion and (modelo<2009 or modificado=1 )) AS 'UMod',
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE direccion='sureste' and configuracion=U.configuracion and (modelo<2009 or modificado=1) and ID_verificacion <>''  ) AS 'Verif',
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE  direccion = 'sureste' and configuracion=U.configuracion  AND (ID_campo>0 and ID_campo<15) and (modelo<2009 or modificado=1) and ID_verificacion <>''  and estatus like 'NO aprobado') AS Basicos,
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE  direccion = 'sureste' and configuracion=U.configuracion   AND (ID_campo>14 and ID_campo<46) and (modelo<2009 or modificado=1) and ID_verificacion <>'' and estatus like 'NO aprobado') AS Funcionales,
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE  direccion = 'sureste' and configuracion=U.configuracion  AND (ID_campo>45 and ID_campo<515) and (modelo<2009 or modificado=1 )and ID_verificacion <>''  and estatus like 'NO aprobado') AS 'Nom-68',
(SELECT  count(DISTINCT indicadores_d.ID_unidad ) FROM  TMV_ant_mod, indicadores_d  WHERE  TMV_ant_mod.ID_MV =indicadores_d.ID_verificacion and TMV_ant_mod.ID_unidad=indicadores_d.ID_unidad and indicadores_d.direccion='sureste'  and indicadores_d.configuracion=U.configuracion  and indicadores_d.estatus like 'Aprobado%' ORDER BY ID_MV) AS 'Aprobadas',
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE direccion='sureste' and configuracion=U.configuracion and (modelo<2009 or modificado=1) and estatus like 'NO aprobado' ) AS 'No Aprobadas',
(SELECT  count(DISTINCT indicadores_d.ID_unidad ) FROM  TMVR_ant_mod, indicadores_d  WHERE  TMVR_ant_mod.ID_unidad=indicadores_d.ID_unidad and TMVR_ant_mod.ID_unidad=indicadores_d.ID_unidad and indicadores_d.direccion='sureste'  and indicadores_d.configuracion=U.configuracion  and TMVR_ant_mod.ID_MVR <indicadores_d.ID_verificacion ORDER BY ID_MVR) AS 'Ya trabajando'

FROM U
GROUP BY U.configuracion
order by configuracion;";

$query_noreste ="SELECT
configuracion,
(SELECT  count(DISTINCT ID_unidad) FROM  indicadores_d  WHERE direccion='noreste' and configuracion=U.configuracion and (modelo<2009 or modificado=1 )) AS 'UMod',
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE direccion='noreste' and configuracion=U.configuracion and (modelo<2009 or modificado=1) and ID_verificacion <>''  ) AS 'Verif',
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE  direccion = 'noreste' and configuracion=U.configuracion  AND (ID_campo>0 and ID_campo<15) and (modelo<2009 or modificado=1) and ID_verificacion <>''  and estatus like 'NO aprobado') AS Basicos,
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE  direccion = 'noreste' and configuracion=U.configuracion   AND (ID_campo>14 and ID_campo<46) and (modelo<2009 or modificado=1) and ID_verificacion <>'' and estatus like 'NO aprobado') AS Funcionales,
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE  direccion = 'noreste' and configuracion=U.configuracion  AND (ID_campo>45 and ID_campo<515) and (modelo<2009 or modificado=1 )and ID_verificacion <>''  and estatus like 'NO aprobado') AS 'Nom-68',
(SELECT  count(DISTINCT indicadores_d.ID_unidad ) FROM  TMV_ant_mod, indicadores_d  WHERE  TMV_ant_mod.ID_MV =indicadores_d.ID_verificacion and TMV_ant_mod.ID_unidad=indicadores_d.ID_unidad and indicadores_d.direccion='noreste'  and indicadores_d.configuracion=U.configuracion  and indicadores_d.estatus like 'Aprobado%' ORDER BY ID_MV) AS 'Aprobadas',
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE direccion='noreste' and configuracion=U.configuracion and (modelo<2009 or modificado=1) and estatus like 'NO aprobado' ) AS 'No Aprobadas',
(SELECT  count(DISTINCT indicadores_d.ID_unidad ) FROM  TMVR_ant_mod, indicadores_d  WHERE  TMVR_ant_mod.ID_unidad=indicadores_d.ID_unidad and TMVR_ant_mod.ID_unidad=indicadores_d.ID_unidad and indicadores_d.direccion='noreste'  and indicadores_d.configuracion=U.configuracion  and TMVR_ant_mod.ID_MVR <indicadores_d.ID_verificacion ORDER BY ID_MVR) AS 'Ya trabajando'

FROM U
GROUP BY U.configuracion
order by configuracion;";
        
$query_pacifico ="SELECT
configuracion,
(SELECT  count(DISTINCT ID_unidad) FROM  indicadores_d  WHERE direccion='pacifico' and configuracion=U.configuracion and (modelo<2009 or modificado=1 )) AS 'UMod',
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE direccion='pacifico' and configuracion=U.configuracion and (modelo<2009 or modificado=1) and ID_verificacion <>''  ) AS 'Verif',
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE  direccion = 'pacifico' and configuracion=U.configuracion  AND (ID_campo>0 and ID_campo<15) and (modelo<2009 or modificado=1) and ID_verificacion <>''  and estatus like 'NO aprobado') AS Basicos,
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE  direccion = 'pacifico' and configuracion=U.configuracion   AND (ID_campo>14 and ID_campo<46) and (modelo<2009 or modificado=1) and ID_verificacion <>'' and estatus like 'NO aprobado') AS Funcionales,
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE  direccion = 'pacifico' and configuracion=U.configuracion  AND (ID_campo>45 and ID_campo<515) and (modelo<2009 or modificado=1 )and ID_verificacion <>''  and estatus like 'NO aprobado') AS 'Nom-68',
(SELECT  count(DISTINCT indicadores_d.ID_unidad ) FROM  TMV_ant_mod, indicadores_d  WHERE  TMV_ant_mod.ID_MV =indicadores_d.ID_verificacion and TMV_ant_mod.ID_unidad=indicadores_d.ID_unidad and indicadores_d.direccion='pacifico'  and indicadores_d.configuracion=U.configuracion  and indicadores_d.estatus like 'Aprobado%' ORDER BY ID_MV) AS 'Aprobadas',
(SELECT  count(DISTINCT ID_unidad ) FROM  indicadores_d  WHERE direccion='pacifico' and configuracion=U.configuracion and (modelo<2009 or modificado=1) and estatus like 'NO aprobado' ) AS 'No Aprobadas',
(SELECT  count(DISTINCT indicadores_d.ID_unidad ) FROM  TMVR_ant_mod, indicadores_d  WHERE  TMVR_ant_mod.ID_unidad=indicadores_d.ID_unidad and TMVR_ant_mod.ID_unidad=indicadores_d.ID_unidad and indicadores_d.direccion='pacifico'  and indicadores_d.configuracion=U.configuracion  and TMVR_ant_mod.ID_MVR <indicadores_d.ID_verificacion ORDER BY ID_MVR) AS 'Ya trabajando'

FROM U
GROUP BY U.configuracion
order by configuracion;";


$indices=array();
$tflota=$tins=$tnins=$tpen=$tinsm="=SUMA(";
$x=4;

$html="<table border='1' class='table_design' id='report_ins_x_dir'>";
//$html.="<tr><td colspan='9'><br></td></tr>    ";





    $rcentro = $db_handle->runQuery($query_centro);
    if ($rcentro)
    {
 $html.="<tr>
      <th Colspan='2'>CENTRO</th>
      <th Colspan='10'></th>
      </tr>";
$html.="<tr>
      <th Colspan='2'>Unidades Antiguas </th>
      <th Colspan='7'>No aprobadas</th>
      <th Colspan='3'></th>
      </tr>";
$html.="<tr>
<th>Configuracion</th>
      <th>UMod</th>
      <th>Verificadas</th>
      <th>Basicos</th>
      <th>%</th>
      <th>Prueba Funcional</th>
      <th>%</th>
      <th>NOM-68</th>
      <th>%</th>
      <th>Aprobados</th>
      <th>Reprobados</th>
      <th>Ya trabajando</th>
      </tr>";

      foreach($rcentro as $rcentro1)
      {
        
      $html.="<tr>";
       $html.="<th>".$rcentro1["configuracion"]."</th>";
      $html.="<th>".$rcentro1["UMod"]."</th>";
      $html.="<th>".$rcentro1["Verif"]."</th>";
      $html.="<th>".$rcentro1["Basicos"]."</th>";
      $html.="<th>%</th>";
      $html.="<th>".$rcentro1["Funcionales"]."</th>";
      $html.="<th>%</th>";
      $html.="<th>".$rcentro1["Nom-68"]."</th>";
      $html.="<th>%</th>";
      $html.="<th>".$rcentro1["Aprobadas"]."</th>";
      $html.="<th>".$rcentro1["No Aprobadas"]."</th>";
      $html.="<th>".$rcentro1["Ya trabajando"]."</th>";
      $html.="</tr>";
       $indices[]=$x;
        $x++;
      }
$html.="<tr>
        <td colspan='11'><br></td>
        </tr>";
  }
  
  


$rpacifico = $db_handle->runQuery($query_pacifico);
    if ($rpacifico)
    {
 $html.="<tr>
      <th Colspan='2'>PACIFICO</th>
      <th Colspan='10'></th>
      </tr>";
$html.="<tr>
      <th Colspan='2'>Unidades Antiguas </th>
      <th Colspan='7'>No aprobadas</th>
      <th Colspan='3'></th>
      </tr>";
$html.="<tr>
<th>Configuracion</th>
      <th>UMod</th>
      <th>Verificadas</th>
      <th>Basicos</th>
      <th>%</th>
      <th>Prueba Funcional</th>
      <th>%</th>
      <th>NOM-68</th>
      <th>%</th>
      <th>Aprobados</th>
      <th>Reprobados</th>
      <th>Ya trabajando</th>
      </tr>";

      foreach($rpacifico as $rpacifico1)
      {
        
      $html.="<tr>";
       $html.="<th>".$rpacifico1["configuracion"]."</th>";
      $html.="<th>".$rpacifico1["UMod"]."</th>";
      $html.="<th>".$rpacifico1["Verif"]."</th>";
      $html.="<th>".$rpacifico1["Basicos"]."</th>";
      $html.="<th>%</th>";
      $html.="<th>".$rpacifico1["Funcionales"]."</th>";
      $html.="<th>%</th>";
      $html.="<th>".$rpacifico1["Nom-68"]."</th>";
      $html.="<th>%</th>";
      $html.="<th>".$rpacifico1["Aprobadas"]."</th>";
      $html.="<th>".$rpacifico1["No Aprobadas"]."</th>";
      $html.="<th>".$rpacifico1["Ya trabajando"]."</th>";
      $html.="</tr>";
       $indices[]=$x;
        $x++;
      }
$html.="<tr>
        <td colspan='11'><br></td>
        </tr>";
}



$rnoreste = $db_handle->runQuery($query_noreste);
    if ($rnoreste)
    {
 $html.="<tr>
      <th Colspan='2'>NORESTE</th>
      <th Colspan='10'></th>
      </tr>";
$html.="<tr>
      <th Colspan='2'>Unidades Antiguas </th>
      <th Colspan='7'>No aprobadas</th>
      <th Colspan='3'></th>
      </tr>";
$html.="<tr>
<th>Configuracion</th>
      <th>UMod</th>
      <th>Verificadas</th>
      <th>Basicos</th>
      <th>%</th>
      <th>Prueba Funcional</th>
      <th>%</th>
      <th>NOM-68</th>
      <th>%</th>
      <th>Aprobados</th>
      <th>Reprobados</th>
      <th>Ya trabajando</th>
      </tr>";

      foreach($rnoreste as $rnoreste1)
      {
        
      $html.="<tr>";
       $html.="<th>".$rnoreste1["configuracion"]."</th>";
      $html.="<th>".$rnoreste1["UMod"]."</th>";
      $html.="<th>".$rnoreste1["Verif"]."</th>";
      $html.="<th>".$rnoreste1["Basicos"]."</th>";
      $html.="<th>%</th>";
      $html.="<th>".$rnoreste1["Funcionales"]."</th>";
      $html.="<th>%</th>";
      $html.="<th>".$rnoreste1["Nom-68"]."</th>";
      $html.="<th>%</th>";
      $html.="<th>".$rnoreste1["Aprobadas"]."</th>";
      $html.="<th>".$rnoreste1["No Aprobadas"]."</th>";
      $html.="<th>".$rnoreste1["Ya trabajando"]."</th>";
      $html.="</tr>";
       $indices[]=$x;
        $x++;
      }
$html.="<tr>
        <td colspan='11'><br></td>
        </tr>";
}

$rsureste = $db_handle->runQuery($query_sureste);
    if ($rsureste)
    {
 $html.="<tr>
      <th Colspan='2'>SURESTE</th>
      <th Colspan='10'></th>
      </tr>";
$html.="<tr>
      <th Colspan='2'>Unidades Antiguas </th>
      <th Colspan='7'>No aprobadas</th>
      <th Colspan='3'></th>
      </tr>";
$html.="<tr>
 <th>Configuracion</th>
      <th>UMod</th>
      <th>Verificadas</th>
      <th>Basicos</th>
      <th>%</th>
      <th>Prueba Funcional</th>
      <th>%</th>
      <th>NOM-68</th>
      <th>%</th>
      <th>Aprobados</th>
      <th>Reprobados</th>
      <th>Ya trabajando</th>
      </tr>";

      foreach($rsureste as $rsureste1)
      {
        
      $html.="<tr>";
      $html.="<th>".$rsureste1["configuracion"]."</th>";
      $html.="<th>".$rsureste1["UMod"]."</th>";
      $html.="<th>".$rsureste1["Verif"]."</th>";
      $html.="<th>".$rsureste1["Basicos"]."</th>";
      $html.="<th>%</th>";
      $html.="<th>".$rsureste1["Funcionales"]."</th>";
      $html.="<th>%</th>";
      $html.="<th>".$rsureste1["Nom-68"]."</th>";
      $html.="<th>%</th>";
      $html.="<th>".$rsureste1["Aprobadas"]."</th>";
      $html.="<th>".$rsureste1["No Aprobadas"]."</th>";
      $html.="<th>".$rsureste1["Ya trabajando"]."</th>";
      $html.="</tr>";
       $indices[]=$x;
        $x++;
      }
$html.="<tr>
        <td colspan='11'><br></td>
        </tr>";
}

$file_ending = "xls";
//header info for browser
header("Content-Type: application/xls");
header("Content-Disposition: attachment; filename=UnidadesMod.xls");
header("Pragma: no-cache");
header("Expires: 0");
  echo $html;
?>