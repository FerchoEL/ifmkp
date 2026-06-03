<?php

 require_once("dbcontroller.php");
 $db_handle = new DBController();



$query_centro ="SELECT
configuracion,
(SELECT  count(DISTINCT ID_unidad) FROM  Uni_Potenciadas  WHERE Direccion='centro' and Uni_Potenciadas.Configuracion=U.configuracion ) AS 'Cant_Un',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='centro' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' ) AS 'NO_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='centro' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='SI' ) AS 'SI_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='centro' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' ) AS 'NO_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='centro' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='SI' ) AS 'SI_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='centro' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' and Uni_Potenciadas.criticidad='Alta' ) AS 'ALTA_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='centro' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' and Uni_Potenciadas.criticidad='Media' ) AS 'MEDIA_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='centro' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' and Uni_Potenciadas.criticidad='Baja' ) AS 'BAJA_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='centro' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' and Uni_Potenciadas.criticidad='Alta' ) AS 'ALTA_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='centro' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' and Uni_Potenciadas.criticidad='Media' ) AS 'MEDIA_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='centro' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' and Uni_Potenciadas.criticidad='Baja' ) AS 'BAJA_P'
FROM Uni_Potenciadas as U
GROUP BY U.configuracion
order by configuracion;";




      
$query_sureste ="SELECT
configuracion,
(SELECT  count(DISTINCT ID_unidad) FROM  Uni_Potenciadas WHERE Direccion='sureste' and Uni_Potenciadas.Configuracion=U.configuracion ) AS 'Cant_Un',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='sureste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' ) AS 'NO_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='sureste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='SI' ) AS 'SI_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='sureste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' ) AS 'NO_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='sureste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='SI' ) AS 'SI_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='sureste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' and Uni_Potenciadas.criticidad='Alta' ) AS 'ALTA_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='sureste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' and Uni_Potenciadas.criticidad='Media' ) AS 'MEDIA_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='sureste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' and Uni_Potenciadas.criticidad='Baja' ) AS 'BAJA_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='sureste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' and Uni_Potenciadas.criticidad='Alta' ) AS 'ALTA_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='sureste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' and Uni_Potenciadas.criticidad='Media' ) AS 'MEDIA_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='sureste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' and Uni_Potenciadas.criticidad='Baja' ) AS 'BAJA_P'
FROM Uni_Potenciadas as U
GROUP BY U.configuracion
order by configuracion;";

$query_noreste ="SELECT
configuracion,
(SELECT  count(DISTINCT ID_unidad) FROM  Uni_Potenciadas  WHERE Direccion='noreste' and Uni_Potenciadas.Configuracion=U.configuracion ) AS 'Cant_Un',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='noreste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' ) AS 'NO_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='noreste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='SI' ) AS 'SI_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='noreste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' ) AS 'NO_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='noreste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='SI' ) AS 'SI_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='noreste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' and Uni_Potenciadas.criticidad='Alta' ) AS 'ALTA_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='noreste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' and Uni_Potenciadas.criticidad='Media' ) AS 'MEDIA_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='noreste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' and Uni_Potenciadas.criticidad='Baja' ) AS 'BAJA_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='noreste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' and Uni_Potenciadas.criticidad='Alta' ) AS 'ALTA_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='noreste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' and Uni_Potenciadas.criticidad='Media' ) AS 'MEDIA_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='noreste' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' and Uni_Potenciadas.criticidad='Baja' ) AS 'BAJA_P'
FROM Uni_Potenciadas as U
GROUP BY U.configuracion
order by configuracion;";
        
$query_pacifico ="SELECT
configuracion,
(SELECT  count(DISTINCT ID_unidad) FROM  Uni_Potenciadas  WHERE Direccion='pacifico' and Uni_Potenciadas.Configuracion=U.configuracion ) AS 'Cant_Un',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='pacifico' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' ) AS 'NO_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='pacifico' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='SI' ) AS 'SI_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='pacifico' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' ) AS 'NO_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='pacifico' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='SI' ) AS 'SI_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='pacifico' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' and Uni_Potenciadas.criticidad='Alta' ) AS 'ALTA_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='pacifico' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' and Uni_Potenciadas.criticidad='Media' ) AS 'MEDIA_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='pacifico' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.FrenoAuxiliar='NO' and Uni_Potenciadas.criticidad='Baja' ) AS 'BAJA_F',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='pacifico' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' and Uni_Potenciadas.criticidad='Alta' ) AS 'ALTA_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='pacifico' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' and Uni_Potenciadas.criticidad='Media' ) AS 'MEDIA_P',
(SELECT  count(DISTINCT ID_unidad ) FROM Uni_Potenciadas WHERE Direccion='pacifico' and Uni_Potenciadas.Configuracion=U.configuracion  and  Uni_Potenciadas.Potenciada='NO' and Uni_Potenciadas.criticidad='Baja' ) AS 'BAJA_P'
FROM Uni_Potenciadas as U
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
      <th Colspan='2'></th>
      <th Colspan='2'>FrenoAuxiliar</th>
      <th Colspan='2'>Potenciadas</th>
      <th Colspan='3'>Criticidad FrenoAuxiliar</th>
      <th Colspan='3'>Criticidad Potenciadas</th>
      </tr>";
$html.="<tr>
<th>Configuracion</th>
      <th>Unidades</th>
      <th>NO</th>
      <th>SI</th>
      <th>NO</th>
      <th>SI</th>
      <th>Alta</th>
      <th>Media</th>
      <th>Baja</th>
      <th>Alta</th>
      <th>Media</th>
      <th>Baja</th>
      </tr>";

      foreach($rcentro as $rcentro1)
      {
        
      $html.="<tr>";
       $html.="<th>".$rcentro1["Configuracion"]."</th>";
      $html.="<th>".$rcentro1["Cant_Un"]."</th>";
      $html.="<th>".$rcentro1["NO_F"]."</th>";
      $html.="<th>".$rcentro1["SI_F"]."</th>";
      $html.="<th>".$rcentro1["NO_P"]."</th>";
      $html.="<th>".$rcentro1["SI_P"]."</th>";
      $html.="<th>".$rcentro1["ALTA_F"]."</th>";
      $html.="<th>".$rcentro1["MEDIA_F"]."</th>";
      $html.="<th>".$rcentro1["BAJA_F"]."</th>";
      $html.="<th>".$rcentro1["ALTA_P"]."</th>";
      $html.="<th>".$rcentro1["MEDIA_P"]."</th>";
      $html.="<th>".$rcentro1["BAJA_P"]."</th>";
      $html.="</tr>";
       $indices[]=$x;
        $x++;
      }
       $html.="<tr>
<th colspan='2'>  CENTRO TOTAL </th>
      <th>=SUMA(C4:C7)</th>
      <th>=SUMA(D4:D7)</th>
      <th>=SUMA(E4:E7)</th>
      <th>=SUMA(F4:F7)</th>
      <th>=SUMA(G4:G7)</th>
      <th>=SUMA(H4:H7)</th>
      <th>=SUMA(I4:I7)</th>
      <th>=SUMA(J4:J7)</th>
      <th>=SUMA(K4:K7)</th>
      <th>=SUMA(L4:L7)</th>
      
      </tr>";
      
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
      <th Colspan='2'></th>
      <th Colspan='2'>FrenoAuxiliar</th>
      <th Colspan='2'>Potenciadas</th>
      <th Colspan='3'>Criticidad FrenoAuxiliar</th>
      <th Colspan='3'>Criticidad Potenciadas</th>
      </tr>";
$html.="<tr>
<th>Configuracion</th>
      <th>Unidades</th>
      <th>NO</th>
      <th>SI</th>
      <th>NO</th>
      <th>SI</th>
      <th>Alta</th>
      <th>Media</th>
      <th>Baja</th>
      <th>Alta</th>
      <th>Media</th>
      <th>Baja</th>
      </tr>";


      foreach($rpacifico as $rpacifico1)
      {
        
      $html.="<tr>";
       $html.="<th>".$rpacifico1["Configuracion"]."</th>";
       $html.="<th>".$rpacifico1["Cant_Un"]."</th>";
      $html.="<th>".$rpacifico1["NO_F"]."</th>";
      $html.="<th>".$rpacifico1["SI_F"]."</th>";
      $html.="<th>".$rpacifico1["NO_P"]."</th>";
      $html.="<th>".$rpacifico1["SI_P"]."</th>";
      $html.="<th>".$rpacifico1["ALTA_F"]."</th>";
      $html.="<th>".$rpacifico1["MEDIA_F"]."</th>";
      $html.="<th>".$rpacifico1["BAJA_F"]."</th>";
      $html.="<th>".$rpacifico1["ALTA_P"]."</th>";
      $html.="<th>".$rpacifico1["MEDIA_P"]."</th>";
      $html.="<th>".$rpacifico1["BAJA_P"]."</th>";
      $html.="</tr>";
       $indices[]=$x;
        $x++;
      }
        $html.="<tr>
<th colspan='2'>  PACIFICO TOTAL </th>
      <th>=SUMA(C13:C16)</th>
      <th>=SUMA(D13:D16)</th>
      <th>=SUMA(E13:E16)</th>
      <th>=SUMA(F13:F16)</th>
      <th>=SUMA(G13:G16)</th>
      <th>=SUMA(H13:H16)</th>
      <th>=SUMA(I13:I16)</th>
      <th>=SUMA(J13:J16)</th>
      <th>=SUMA(K13:K16)</th>
      <th>=SUMA(L13:L16)</th>
      
      </tr>";
      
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
      <th Colspan='2'></th>
      <th Colspan='2'>FrenoAuxiliar</th>
      <th Colspan='2'>Potenciadas</th>
      <th Colspan='3'>Criticidad FrenoAuxiliar</th>
      <th Colspan='3'>Criticidad Potenciadas</th>
      </tr>";
$html.="<tr>
<th>Configuracion</th>
      <th>Unidades</th>
      <th>NO</th>
      <th>SI</th>
      <th>NO</th>
      <th>SI</th>
      <th>Alta</th>
      <th>Media</th>
      <th>Baja</th>
      <th>Alta</th>
      <th>Media</th>
      <th>Baja</th>
      </tr>";

      foreach($rnoreste as $rnoreste1)
      {
        
      $html.="<tr>";
       $html.="<th>".$rnoreste1["configuracion"]."</th>";
          $html.="<th>".$rnoreste1["Cant_Un"]."</th>";
      $html.="<th>".$rnoreste1["NO_F"]."</th>";
      $html.="<th>".$rnoreste1["SI_F"]."</th>";
      $html.="<th>".$rnoreste1["NO_P"]."</th>";
      $html.="<th>".$rnoreste1["SI_P"]."</th>";
      $html.="<th>".$rnoreste1["ALTA_F"]."</th>";
      $html.="<th>".$rnoreste1["MEDIA_F"]."</th>";
      $html.="<th>".$rnoreste1["BAJA_F"]."</th>";
      $html.="<th>".$rnoreste1["ALTA_P"]."</th>";
      $html.="<th>".$rnoreste1["MEDIA_P"]."</th>";
      $html.="<th>".$rnoreste1["BAJA_P"]."</th>";
      $html.="</tr>";
       $indices[]=$x;
        $x++;
      }
      $html.="<tr>
<th colspan='2'>  NORESTE TOTAL </th>
      <th>=SUMA(C22:C25)</th>
      <th>=SUMA(D22:D25)</th>
      <th>=SUMA(E22:E25)</th>
      <th>=SUMA(F22:F25)</th>
      <th>=SUMA(G22:G25)</th>
      <th>=SUMA(H22:H25)</th>
      <th>=SUMA(I22:I25)</th>
      <th>=SUMA(J22:J25)</th>
      <th>=SUMA(K22:K25)</th>
      <th>=SUMA(L22:L25)</th>
      
      </tr>";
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
      <th Colspan='2'></th>
      <th Colspan='2'>FrenoAuxiliar</th>
      <th Colspan='2'>Potenciadas</th>
      <th Colspan='3'>Criticidad FrenoAuxiliar</th>
      <th Colspan='3'>Criticidad Potenciadas</th>
      </tr>";
$html.="<tr>
<th>Configuracion</th>
      <th>Unidades</th>
      <th>NO</th>
      <th>SI</th>
      <th>NO</th>
      <th>SI</th>
      <th>Alta</th>
      <th>Media</th>
      <th>Baja</th>
      <th>Alta</th>
      <th>Media</th>
      <th>Baja</th>
      </tr>";


      foreach($rsureste as $rsureste1)
      {
        
      $html.="<tr>";
      $html.="<th>".$rsureste1["configuracion"]."</th>";
            $html.="<th>".$rsureste1["Cant_Un"]."</th>";
      $html.="<th>".$rsureste1["NO_F"]."</th>";
      $html.="<th>".$rsureste1["SI_F"]."</th>";
      $html.="<th>".$rsureste1["NO_P"]."</th>";
      $html.="<th>".$rsureste1["SI_P"]."</th>";
      $html.="<th>".$rsureste1["ALTA_F"]."</th>";
      $html.="<th>".$rsureste1["MEDIA_F"]."</th>";
      $html.="<th>".$rsureste1["BAJA_F"]."</th>";
      $html.="<th>".$rsureste1["ALTA_P"]."</th>";
      $html.="<th>".$rsureste1["MEDIA_P"]."</th>";
      $html.="<th>".$rsureste1["BAJA_P"]."</th>";
      $html.="</tr>";
       $indices[]=$x;
        $x++;
      }
      
      
   $html.="<tr>
<th colspan='2'>  SURESTE TOTAL </th>
      <th>=SUMA(C31:C34)</th>
      <th>=SUMA(D31:D34)</th>
      <th>=SUMA(E31:E34)</th>
      <th>=SUMA(F31:F34)</th>
      <th>=SUMA(G31:G34)</th>
      <th>=SUMA(H31:H34)</th>
      <th>=SUMA(I31:I34)</th>
      <th>=SUMA(J31:J34)</th>
      <th>=SUMA(K31:K34)</th>
      <th>=SUMA(L31:L34)</th>
      
      </tr>";
$html.="<tr>
        <td colspan='12'><br></td>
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