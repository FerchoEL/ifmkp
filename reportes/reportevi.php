<?php

 require_once("dbcontroller.php");

    $db_handle = new DBController();

    $query ="SELECT *  from (SELECT t1.ID_verificacion,DATE_FORMAT(t1.fecha_real, '%d/%m/%Y') AS Fecha,
DATE_FORMAT(t1.fecha_prox, '%d/%m/%Y') AS Proxima,DATEDIFF(now(),t1.fecha_prox) AS Dias_vencidos,
t1.usuario AS Verificador,t1.ubicacion AS UN,Ubicacion.direccion AS Direccion,
Ubicacion.gerencia AS Gerencia,t1.estatus AS Resultado,t1.p_motriz AS Placa,
t1.s_motriz AS Calcomania 
FROM Verificacion AS t1 INNER JOIN Ubicacion ON t1.ubicacion = Ubicacion.ubicacion 
WHERE t1.ID_verificacion = (SELECT MAX(t2.ID_verificacion) FROM Verificacion as t2 WHERE t2.p_motriz = t1.p_motriz) 
and t1.estatus !='NO APROBADO' and DATEDIFF(now(),t1.fecha_prox) > 0   ) as vencidas   
left join Verif_vencidas on vencidas.ID_verificacion=Verif_vencidas.ID_verif where Verif_vencidas.ID_verif is null";
$html="<table border='1' class='table_design' id='table_verif_vencidas'>";
$html.="<tr bgcolor='#FFC'><td colspan='9'><strong>UNIDADES CON VERIFICACIONES VENCIDAS</strong></td></tr>
    ";
    $html.="<tr>
      <th>ID_verificacion</th>
      <th>Placa</th>
      <th>Calcomania</th>
      <th>Fecha_verificacion</th>
      <th>Proxima_verificacion</th>
      <th>Dias_vencidos</th>
      <th>Verificador</th>
      <th>UN</th>
      <th>Gerencia</th>
      </tr>";

    $results = $db_handle->runQuery($query);

    if ($results)

    {

      foreach($results as $listado)

      {

        $ID_usuario=$usuario['ID_usuario'];

        $html.="<tr>";
        $html.="<td>".$listado["ID_verificacion"]."</td>";
        $html.="<td>".$listado["Placa"]." </td>";
        $html.="<td>".$listado["Calcomania"]." </td>";
        $html.="<td>".$listado["Fecha"]."</td>";
        $html.="<td>".$listado["Proxima"]."</td>";
        $html.="<td>".$listado["Dias_vencidos"]."</td>";
        $html.="<td>".$listado["Verificador"]."</td>";
        $html.="<td>".$listado["UN"]." </td>";
        $html.="<td>".$listado["Gerencia"]." </td>";
        $html.="</tr>"; 

      }

    $html.="</table>";
    echo $html;
   //echo $to="miguel.ogazon@cemex.com";
   echo $to="alfredo.torresr@cemex.com,brandongonzalo.deleon@cemex.com,luceroesmeralda.ayala@cemex.com,abril.cancino@cemex.com,alejandro.pliego@cemex.com,andrea.ramirez@cemex.com,anyregraciela.bocanegra@cemex.com,benjamin.delabra@cemex.com,benjamin.montes@cemex.com,brandongonzalo.deleon@cemex.com,bryan.nieto@cemex.com,cemexcsa@gmail.com,claudiamichel.vargas@cemex.com,damarisyokebed.pacheco@cemex.com,emiliojose.elzaoihra@cemex.com,erFFebed.pacheco@cemex.com,erika.espitia@cemex.com,fernando.espinosa@kplogistics.com.mx,fernando.lopeza@cemex.com,georgina.arias@cemex.com,giovana.rodriguez@cemex.com,gudelia.solis@cemex.com,gustavogilberto.banuelos@cemex.com,hugoyhair.hernandez@cemex.com,jennifer.bustos@cemex.com,jesus.canales@cemex.com,jorge.bravol@cemex.com,karlaconcepcion.elizondo@cemex.com,lenny.valdes@cemex.com,luis.gandara@cemex.com,luisg.martineza@cemex.com,luceroesmeralda.ayala@cemex.com,manueldejesus.gonzalezg@cemex.com,marcela.sanchez@cemex.com,marcos.cervantes@cemex.com,melissajudith.rodriguez@cemex.com,miguelangel.irachetaalvarado@cemex.com,ramsesarturo.chena@cemex.com,ricardo.guerrero@ext.cemex.com,russel.lopez@cemex.com,sergio.lucio@cemex.com,yaritzel.depaz@cemex.com";
   echo $envia="support@kpcertification.com";

   echo $subject="BLOQUEAR PLACAS POR VERIFACION VENCIDA/";
   echo $headers='From: '.$envia. "\r\n" . 'MIME-Version: 1.0' . "\r\n";
    
   echo $headers .= 'Bcc: fernando.espinosa@kplogistics.com.mx' . "\r\n";
   echo $headers.='Content-type: text/html; charset=iso-8859-1' . "\r\n";
 
   echo mail($to, $subject, $html, $headers);

foreach($results as $listado2)

      {
    $q_guardar="INSERT INTO `kpcertif_verificacion`.`Verif_vencidas` (`ID_verif_vencida`, `ID_verif`,`placa`, `fecha`) VALUES (NULL, '".$listado2["ID_verificacion"]."', '".$listado2["Placa"]."', NULL);";

    $db_handle->runInsert($q_guardar);
        echo $listado2["ID_verificacion"];

    }



}
echo "no hay nada";
  

?>

