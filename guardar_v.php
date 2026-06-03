<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include("detect_device.php");
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/vendor/autoload.php';

$mail = new PHPMailer(true);

$latitud=$_POST['latitud'];
$longitud=$_POST['longitud'];
$pagina2=$pagina="";
$pagina2.='<html>
<head>
<title>Terminar Verificacion</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 <meta http-equiv="x-ua-compatible" content="ie-edge">
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
 <link rel="stylesheet" href="estilo.css">
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
 <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
 <!-- Website Font style -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
<link href="https://fonts.googleapis.com/css?family=Passion+One" rel="stylesheet" type="text/css">
<link href="https://fonts.googleapis.com/css?family=Oxygen" rel="stylesheet" type="text/css">
<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
</head>
<body >';

$pagina.= "
<html>
 <head>
 <title>Terminar Verificacion</title>
 </head>
 <body bgcolor='#FFFFFF'>";
require_once("dbcontroller.php");
$db_handle = new DBController();
$observaciones=$_POST['observaciones'];
$tipo=$_POST['tipo'];
  $fecha_prox=$_POST['fecha_prox'];
  $fecha_prox=str_replace("T"," ",$fecha_prox);
  echo $q_verificacion=$_POST['q_verificacion']."'$observaciones', '$fecha_prox', '$tipo','$device','$latitud','$longitud');";
//echo "q_verificacion=  ".$q_verificacion;
  if($_POST['correos']){ $correos=", ".$_POST['correos']; }
  else{ $correos="";}
  //echo $q_verificacion;
  //echo "<br>";
  
    $sql_comp_primer_ver="select COUNT(Verificacion.ID_verificacion)as num_ver from Verificacion where Verificacion.p_motriz='".$_POST['p_motriz']."'";;
    $r_comp_primer_ver=$db_handle->runQuery($sql_comp_primer_ver);
    foreach ($r_comp_primer_ver as $comp_primer_ver)
    {
      $num_verificacion=$comp_primer_ver['num_ver'];
    }
  
  $id=$db_handle->runInsert($q_verificacion);
  $q_id="SELECT LAST_INSERT_ID();";
  $r_id=$db_handle->runQuery($q_id);
  $verif_anterior=$_POST['verif_anterior'];
  foreach ($r_id as $rid)
  {
    $ID_verificacion=$rid['LAST_INSERT_ID()'];
  }
  
 /*  $carpeta_verif = $_SERVER['DOCUMENT_ROOT'].'/verificacion/imagenes/'.$ID_verificacion.'/';
if (!file_exists($carpeta_verif)) {
    mkdir($carpeta_verif, 0777, true);   se crea la carpeta con numero de verificacion como nombre
}
 
  $rutas_archivos = unserialize(stripslashes($_POST['rutas_archivoss']));
  $nombre_archivos = unserialize(stripslashes($_POST['nombre_archivoss']));*/
 
  $i=$_POST['i'];
  for($j=1;$j<=$i;$j++)
  {
   /*$rutas_archivos[$j].$nombre_archivos[$j];
   $carpeta_verif.$nombre_archivos[$j];
   rename($rutas_archivos[$j].$nombre_archivos[$j],$carpeta_verif.$nombre_archivos[$j]); se mueve las fotos de la carpeta con mbre de cplaca y se colocan en la carpeta de verificacion
   
    $q_detalle=$_POST['q_detalle'][$j]."'$ID_verificacion','".$ID_verificacion."/".$nombre_archivos[$j]."');";*/
    $q_detalle=$_POST['q_detalle'][$j]."'$ID_verificacion');";
  // echo "q_detalle= ".$q_detalle;
    $id_detalle=$db_handle->runInsert($q_detalle);
  }
  //$q_ver="SELECT Detalle.ID_detalle, Detalle.estatus, Detalle.criticidad, Verificacion.fecha, Verificacion.ID_verificacion, Verificacion.usuario, Verificacion.ubicacion,Verificacion.cadena, Verificacion.operador, Verificacion.configuracion, Verificacion.transportista, Verificacion.p_motriz, Verificacion.p_semirremolque,Verificacion.p_convertidor, Verificacion.p_remolque, Verificacion.estatus as resultado, Verificacion.comentarios, Campo.categoria, Campo.subcategoria, Campo.campo,Campo.tipo FROM Verificacion LEFT JOIN Detalle ON Verificacion.ID_verificacion = Detalle.ID_verificacion left JOIN Campo ON Detalle.ID_campo = Campo.ID_campo where Verificacion.ID_verificacion='$ID_verificacion' ";
  $q_ver="Select * from Verificacion where ID_verificacion='$ID_verificacion';";
  $r_ver=$db_handle->runQuery($q_ver);
  //echo "$q_ver<br>";
  foreach($r_ver as $rver)
  {
    $resultado=$rver['estatus'];
  }
$pagina.="<div align=\"right\">\nFolio de Verificacion: $ID_verificacion<br></div>\n";
$pagina.= "<table width=\"100%\" border=\"1\" align=\"center\">";
$pagina.= "  <tr>";
$pagina.= "     <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">";
$pagina.= "       <b>Cadena:</b>";
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">";
$pagina.= "       <b>Verificador:</b>";
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">";
$pagina.= "       <b>U.N.:</b>";
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">";
$pagina.= "      <b> Fecha:</b>";
$pagina.= "     </td>";
$pagina.= "  </tr>";
$pagina.= "  <tr>";
$pagina.= "     <td align=\"center\" valign=\"middle\">";
$pagina.= "       ".$CAD=$rver['cadena'];
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\">";
$pagina.= "       ".$rver['usuario'];
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\">";
$pagina.= "       ".$UBICA=$rver['ubicacion'];
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\">";
$pagina.= "       ".$rver['fecha'];
$pagina.= "     </td>";
$pagina.= "  </tr>";
$pagina.= "  <tr>";
$pagina.= "     <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">";
$pagina.= "       <b>Configuracion:</b>";
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\" colspan=\"2\" bgcolor=\"#DEDEDE\">";
$pagina.= "       <b>Transportista:</b>";
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">";
$pagina.= "       <b>Operador:</b>";
$pagina.= "     </td>";
$pagina.= "  </tr>";
$pagina.= "  <tr>";
$pagina.= "     <td align=\"center\" valign=\"middle\">";
$pagina.= "       ".$rver['configuracion'];
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\" colspan=\"2\">";
$pagina.= "       ".$rver['transportista'];
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\">";
$pagina.= "       ".$rver['operador'];
$pagina.= "     </td>";
$pagina.= "  </tr>";
$pagina.= "  <tr>";
$pagina.= "     <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">";
$pagina.= "      <b> P. Motriz / C. Motriz</b>";
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">";
$pagina.= "      <b> P. Semirremolque / C. Semirremolque</b>";
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">";
$pagina.= "     <b>  P. Convertidor / C. Semirremolque</b>";
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">";
$pagina.= "      <b> P. Remolque / C. Remolque</b>";
$pagina.= "     </td>";
$pagina.= "  </tr>";
$pagina.= "  <tr>";
$pagina.= "     <td align=\"center\" valign=\"middle\">";
$pagina.= "       ".$rver['p_motriz']."/".$rver['s_motriz'];
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\">";
$pagina.= "       ".$rver['p_semirremolque']."/".$rver['s_semirremolque'];
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\">";
$pagina.= "       ".$rver['p_convertidor']."/".$rver['s_convertidor'];
$pagina.= "     </td>";
$pagina.= "     <td align=\"center\" valign=\"middle\">";
$pagina.= "       ".$rver['p_remolque']."/".$rver['s_remolque'];
$pagina.= "     </td>";
$pagina.= "  </tr>";
$pagina.= "</table>";
$pagina.= "<br><br>";
$pagina.= "<div align=\"center\">";
$pagina.= "  <font size=\"6\" >RESULTADO: <b><div id=\"resultado\">".$rver['estatus']."</div></b></font>";
$pagina.= "</div>";
$pagina.= "<br><br>";
$pagina.= "<div align=\"center\">";
$pagina.= "  <b>DETALLE DE VERIFICACION</b>";
$pagina.= "</div>";
$pagina.= "<br>";
$pagina.= "<table border=\"1\" width=\"50%\" align=\"center\">";
$pagina.= "  <tr bgcolor=\"#C0C0C0\">";
$pagina.= "    <td align=\"center\" valign=\"middle\">";
$pagina.= "      <b>Componente</b>";
$pagina.= "    </td>";
$pagina.= "    <td align=\"center\" valign=\"middle\">";
$pagina.= "      <b>Seccion</b>";
$pagina.= "    </td>";
$pagina.= "    <td align=\"center\" valign=\"middle\">";
$pagina.= "      <b>Concepto</b>";
$pagina.= "    </td>";
$pagina.= "    <td align=\"center\" valign=\"middle\">";
$pagina.= "      <b>Criticidad</b>";
$pagina.= "    </td>";
$pagina.= "    <td align=\"center\" valign=\"middle\">";
$pagina.= "      <b>Estatus</b>";
$pagina.= "    </td>";
$pagina.= "    <td align=\"center\" valign=\"middle\">";
$pagina.= "       <b>Comentario</b>";
$pagina.= "    </td>";
$pagina.= "    <td align=\"center\" valign=\"middle\">";
$pagina.= "       <b>Medida</b>";
$pagina.= "    </td>";
$pagina.= "  </tr>";


$pagina2.="
<div align=\"right\">\nFolio de Verificacion: $ID_verificacion<br></div>
<table width=\"100%\" border=\"1\" align=\"center\">
    <tr>
        <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">
        <b>Cadena:</b>
        </td>
        <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">
        <b>Verificador:</b>
        </td>
        <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">
        <b>U.N.:</b>
        </td>
        <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">
        <b> Fecha:</b>
        </td>
        </tr>
        <tr bgcolor='#FFFFFF'>
        <td align=\"center\" valign=\"middle\">".$rver['cadena']."
        </td>
        <td align=\"center\" valign=\"middle\">".$rver['usuario']."
        </td>
        <td align=\"center\" valign=\"middle\">
        ".$rver['ubicacion']."
        </td>
        <td align=\"center\" valign=\"middle\">
        ".$rver['fecha']."
        </td>
        </tr>
        <tr>
        <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">
        <b>Configuracion:</b>
        </td>
        <td align=\"center\" valign=\"middle\" colspan=\"2\" bgcolor=\"#DEDEDE\">
        <b>Transportista:</b>
        </td>
        <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">
        <b>Operador:</b>
        </td>
        </tr>
        <tr bgcolor='#FFFFFF'>
        <td align=\"center\" valign=\"middle\">
        ".$rver['configuracion']."
        </td>
        <td align=\"center\" valign=\"middle\" colspan=\"2\">
        ".$rver['transportista']."
        </td>
        <td align=\"center\" valign=\"middle\">
        ".$rver['operador']."
        </td>
        </tr>
        <tr>
        <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">
        <b> P. Motriz / C. Motriz</b>
        </td>
        <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">
        <b> P. Semirremolque / C. Semirremolque</b>
        </td>
        <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">
        <b>  P. Convertidor / C. Semirremolque</b>
        </td>
        <td align=\"center\" valign=\"middle\" bgcolor=\"#DEDEDE\">
        <b> P. Remolque / C. Remolque</b>
        </td>
        </tr>
        <tr bgcolor='#FFFFFF'>
        <td align=\"center\" valign=\"middle\">
        ".$rver['p_motriz']."/".$rver['s_motriz']."
        </td>
        <td align=\"center\" valign=\"middle\">
        ".$rver['p_semirremolque']."/".$rver['s_semirremolque']."
        </td>
        <td align=\"center\" valign=\"middle\">
        ".$rver['p_convertidor']."/".$rver['s_convertidor']."
        </td>
        <td align=\"center\" valign=\"middle\">
        ".$rver['p_remolque']."/".$rver['s_remolque']."
        </td>
        </tr>
        </table>
        <br><br>
        <div align=\"center\">
        <font size=\"6\" >RESULTADO: <b><div id=\"resultado\">".$rver['estatus']."</div></b></font>
        </div>
        <br><br>
        <div align=\"center\">
        <b>DETALLE DE VERIFICACION</b>
        </div>
        <br>
        <table border=\"1\" width=\"50%\" align=\"center\">
        <tr bgcolor=\"#C0C0C0\">
        <td align=\"center\" valign=\"middle\">
        <b>Componente</b>
        </td>
        <td align=\"center\" valign=\"middle\">
        <b>Seccion</b>
        </td>
        <td align=\"center\" valign=\"middle\">
        <b>Concepto</b>
        </td>
        <td align=\"center\" valign=\"middle\">
        <b>Criticidad</b>
        </td>
        <td align=\"center\" valign=\"middle\">
        <b>Estatus</b
        </td>
        <td align=\"center\" valign=\"middle\">
        <b>Comentario</b>
        </td>
        <td align=\"center\" valign=\"middle\">
        <b>Medida</b>
        </td>
        </tr>";


 //anterior consulta 
 // $q_det="SELECT Campo.categoria, Campo.subcategoria, Campo.campo, Detalle.criticidad, Detalle.estatus, Detalle.comentario FROM Detalle LEFT JOIN Campo ON Detalle.ID_campo = Campo.ID_campo where Detalle.ID_verificacion='$ID_verificacion'";
$q_det="SELECT  t1.ID_verificacion,t2.categoria,t2.subcategoria,
t2.campo,t1.comentario,t1.estatus,
t1.criticidad,t3.descripcion 
from ((Detalle as t1 
inner JOIN Campo as t2 on t1.ID_campo = t2.ID_campo)
LEFT OUTER JOIN Valor_Detalle as t3 on t1.ID_valor=t3.ID_valor)
WHERE t1.ID_verificacion='$ID_verificacion'";

  $r_det=$db_handle->runQuery($q_det);
  foreach($r_det as $rdet)
  {
$pagina.= "    <tr>";
$pagina.= "      <td align=\"left\" valign=\"middle\">";
$pagina.= "        ".$rdet['categoria'];
$pagina.= "      </td>";
$pagina.= "      <td align=\"left\" valign=\"middle\">";
$pagina.= "        ".$rdet['subcategoria'];
$pagina.= "      </td>";
$pagina.= "      <td align=\"left\" valign=\"middle\">";
$pagina.= "        ".$rdet['campo'];
$pagina.= "      </td>";
$pagina.= "      <td align=\"center\" valign=\"middle\">";
$pagina.= "        ".$rdet['criticidad'];
$pagina.= "      </td>";
$pagina.= "      <td align=\"left\" valign=\"middle\">";
$pagina.= "        ".$rdet['estatus'];
$pagina.= "      </td>";
$pagina.= "      <td align=\"left\" valign=\"middle\">";
$pagina.= "        ".$rdet['comentario'];
$pagina.= "      </td>";
$pagina.= "      <td align=\"left\" valign=\"middle\">";
$pagina.= "        ".$rdet['descripcion'];
$pagina.= "      </td>";
$pagina.= "    </tr>";


$pagina2.= "    <tr bgcolor='#FFFFFF'>
            <td align=\"left\" valign=\"middle\">
            ".$rdet['categoria']."
            </td><td align=\"left\" valign=\"middle\">
            ".$rdet['subcategoria']."
            </td>
            <td align=\"left\" valign=\"middle\">
            ".$rdet['campo']."
            </td>
            <td align=\"center\" valign=\"middle\">
            ".$rdet['criticidad']."
            </td>
            <td align=\"left\" valign=\"middle\">
            ".$rdet['estatus']."
            </td>
            <td align=\"left\" valign=\"middle\">
            ".$rdet['comentario']."
            </td>
            <td align=\"left\" valign=\"middle\">
            ".$rdet['descripcion']."
            </td>
            </tr>";

  }
$pagina.= "</table>";
$pagina.= "<br>";
$pagina.= "<div align=\"center\">";
$pagina.= "  <textarea name=\"observaciones\" rows=\"4\" cols=\"80\" placeholder=\"Sin Observaciones\" readonly>".$rver['comentarios']."</textarea>";
$pagina.= "  <br>";
$pagina.= "</div>";
$pagina.= "</body>";
$pagina.= "</html>";

$pagina2.= "</table>
            <br>
     <div class='container'>
   <div class='row main'>
		<div class='main-login main-center'> 
	    	<div class='form-group'>
                 <label for='Sin Obser' class='cols-sm-2 control-label'> Observaciones:</label>
				    <div class='cols-sm-10'>
    				    <div class='input-group'>
                         <textarea name=\"observaciones\" rows=\"3\" cols=\"90\" placeholder=\"Sin Observaciones\"  class='form-control' readonly>".$rver['comentarios']."</textarea>
                        </div>
                        
                        <div class='form-group'>
 
<form action='menu.php' name='menu' method='post'>
  <input type='hidden' name='user' value='".$_POST['usuario']."' />
  <input type='hidden' name='ubicacion' value='".$_POST['ubic']."' />
    <input type='submit' name='regresar' value='Regresar a Menu Principal' class='btn btn-primary btn-lg btn-block login-button'  id='continuar' />

</form>

</div>
                        
                        
                        </div>
                        </div>

</div>
</div>
</div>
            </body>
            </html>";

/////////////////////////////

echo $pagina2;
////////////////////////////



$subject="Resultado de Verificacion: $ID_verificacion";
$envia="verificaciones@kpcertification.com";
$headers='From: '.$envia. "\r\n" . 'MIME-Version: 1.0' . "\r\n";
$headers.='Content-type: text/html; charset=utf-8' . "\r\n";
$message=$pagina;
$cet="alfredo.torresr@cemex.com,brandongonzalo.deleon@cemex.com,luceroesmeralda.ayala@cemex.com,abril.cancino@cemex.com,alejandro.pliego@cemex.com,andrea.ramirez@cemex.com,anyregraciela.bocanegra@cemex.com,benjamin.delabra@cemex.com,benjamin.montes@cemex.com,brandongonzalo.deleon@cemex.com,bryan.nieto@cemex.com,cemexcsa@gmail.com,claudiamichel.vargas@cemex.com,damarisyokebed.pacheco@cemex.com,emiliojose.elzaoihra@cemex.com,erFFebed.pacheco@cemex.com,erika.espitia@cemex.com,fernando.espinosa@kplogistics.com.mx,fernando.lopeza@cemex.com,georgina.arias@cemex.com,giovana.rodriguez@cemex.com,gudelia.solis@cemex.com,gustavogilberto.banuelos@cemex.com,hugoyhair.hernandez@cemex.com,jennifer.bustos@cemex.com,jesus.canales@cemex.com,jorge.bravol@cemex.com,karlaconcepcion.elizondo@cemex.com,lenny.valdes@cemex.com,luis.gandara@cemex.com,luisg.martineza@cemex.com,luceroesmeralda.ayala@cemex.com,manueldejesus.gonzalezg@cemex.com,marcela.sanchez@cemex.com,marcos.cervantes@cemex.com,melissajudith.rodriguez@cemex.com,miguelangel.irachetaalvarado@cemex.com,ramsesarturo.chena@cemex.com,ricardo.guerrero@ext.cemex.com,russel.lopez@cemex.com,sergio.lucio@cemex.com,yaritzel.depaz@cemex.com";

$q_direccion="SELECT direccion from Ubicacion where ubicacion='".$rver['ubicacion']."';";
$r_direccion=$db_handle->runQuery($q_direccion);
foreach ($r_direccion as $rdireccion)
{
  $direccion=$rdireccion['direccion'];
}
if ($rver['estatus']=="NO APROBADO")
{
  //$correos.=$correos.",centrodeeficiencia.detransporte@cemex.com,adrian.borbolla@cemex.com,jose.ramirez@ext.cemex.com,carlos.cisneros@ext.cemex.com,miguelangel.irachetaalvarado@ext.cemex.com,fernando.galvangamez@ext.cemex.com,bryan.nieto@ext.cemex.com,leydiyaressi.cruzrico@ext.cemex.com,omarjesus.rodriguezmurillo@ext.cemex.com";
  $correos.=$correos.",".$cet;
  $subject="(Bloqueo de Placa) $subject";
  $r_bloqueo=$db_handle->runQuery("UPDATE Bloqueo SET $direccion = $direccion + 1");
  

}
if ($rver['estatus']!="NO APROBADO" && $verif_anterior=="NO APROBADO")
{
  //$correos.=$correos.",centrodeeficiencia.detransporte@cemex.com,adrian.borbolla@cemex.com,jose.ramirez@ext.cemex.com,carlos.cisneros@ext.cemex.com,miguelangel.irachetaalvarado@ext.cemex.com,fernando.galvangamez@ext.cemex.com,bryan.nieto@ext.cemex.com,leydiyaressi.cruzrico@ext.cemex.com,omarjesus.rodriguezmurillo@ext.cemex.com";
  $correos.=$correos.",".$cet;
  $subject="(Desbloqueo de Placa) $subject";
  $r_desbloqueo=$db_handle->runQuery("UPDATE Desbloqueo SET $direccion = $direccion + 1");
}



switch($CAD)
{
  case "Agregados": $q_mail="select agregados as correos from Ubicacion where ubicacion='".$UBICA."'";
  break;
  case "Granel": $q_mail="select granel as correos from Ubicacion where ubicacion='".$UBICA."'";
  break;
  case "Materia Prima": $q_mail="select materia as correos from Ubicacion where ubicacion='".$UBICA."'";
  break;
  case "Aditivos": $q_mail="select aditivos as correos from Ubicacion where ubicacion='".$UBICA."'";
  break;
  case "Sacos": $q_mail="select sacos as correos from Ubicacion where ubicacion='".$UBICA."'";
  break;
  case "Contenedores": $q_mail="select contenedores as correos from Ubicacion where ubicacion='".$UBICA."'";
  break;
  case "Firsu": $q_mail="select firsu as correos from Ubicacion where ubicacion='".$UBICA."'";
  break;
  case "Construrama Supply": $q_mail="select Construrama as correos from Ubicacion where ubicacion='".$UBICA."'";
  break;
  case "Promexma": $q_mail="select Promexma as correos from Ubicacion where ubicacion='".$UBICA."'";
  break;
  case "Operaciones": $q_mail="select Operaciones as correos from Ubicacion where ubicacion='".$UBICA."'";
  break;
}

$q_usuario="select usuario from Usuario where nombre like '%".$rver['usuario']."%'";
$r_usuario=$db_handle->runQuery($q_usuario);
foreach($r_usuario as $rusuario)
{
  $mailusuario=$rusuario['usuario'];
}
$r_mail=$db_handle->runQuery($q_mail);
foreach($r_mail as $rmail)
{
  $mailcadena=$rmail['correos'];
}
if($mailcadena)
{
  $correos2=$mailusuario.",".$mailcadena;
}
else
{
  $correos2=$mailusuario;
}

$q_mailtrans="select correo from Transportista,Unidad where Transportista.idsap=Unidad.idsap and Unidad.qr like '%".$rver['s_motriz']."%'";
$r_mailtrans=$db_handle->runQuery($q_mailtrans);
foreach($r_mailtrans as $rmailtrans)
{
  $mailtrans=$rmailtrans['correo'];
}


/////////////Primer verif//////////////
if ($rver['estatus']!="NO APROBADO" && $num_verificacion==0)
{
  
       
        $cet.=",".$mailtrans;
        //$cet="lufeesle@gmail.com,lufeesle@hotmail.com,fernando.espinosa@kplogistics.com.mx";
        $list_email_cet_pv = explode(",", str_replace(' ', '',trim($cet)));
        try {
            // Configure PHPMailer
            $mail->isSMTP();
            $mail->SMTPAuth = true;
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;
            // Configure SMTP Server
            $mail->Host = 'kpcertification.com';
            $mail->Username = 'verificaciones@kpcertification.com';
            $mail->Password = 'KPlog2019';
            // Configure Email
            $mail->setFrom('verificaciones@kpcertification.com', 'Verificaciones');
              foreach ($list_email_cet_pv as $val_cet_pv) {
                    if($val_cet_pv <> "" and $val_cet_pv <> " " and $val_cet_pv <> " " and  $val_cet_pv <> null){
                    $mail->addAddress(trim($val_cet_pv));
                    // echo trim($val_cet)."|<br>";
                    }
              }
            $mail->Subject = "(Desbloqueo por PRIMER VERIFICACION)".$subject;
            $mail->isHTML(true);
            $mail->Body =$message;
            echo 'Message has been sent PV';
        } catch (Exception $e) {
            echo 'Mailer Error: PV ' . $mail->ErrorInfo;
        }
    
}

////////////////////////////
if ($rver['estatus']!="NO APROBADO" && $verif_anterior!="NO APROBADO")
{
  $ult_verif=$_POST['ult_verificacion_t'];
  $p_motriz=$_POST['p_motriz'];
  
  $q_comprobar="SELECT  MAX(ID_verif) as ID_verif from Verif_vencidas WHERE placa='".$p_motriz."'";
  $r_comprobar=$db_handle->runQuery($q_comprobar);
  foreach ($r_comprobar as $ultima_v)
  {
    $ult_verif_ven=$ultima_v['ID_verif'];
  }
  $ult_verif_ven;
  $ult_verif;
 if($ult_verif_ven==$ult_verif and $ult_verif != null){
   
      
  $cet="alfredo.torresr@cemex.com,brandongonzalo.deleon@cemex.com,luceroesmeralda.ayala@cemex.com,abril.cancino@cemex.com,alejandro.pliego@cemex.com,andrea.ramirez@cemex.com,anyregraciela.bocanegra@cemex.com,benjamin.delabra@cemex.com,benjamin.montes@cemex.com,brandongonzalo.deleon@cemex.com,bryan.nieto@cemex.com,cemexcsa@gmail.com,claudiamichel.vargas@cemex.com,damarisyokebed.pacheco@cemex.com,emiliojose.elzaoihra@cemex.com,erFFebed.pacheco@cemex.com,erika.espitia@cemex.com,fernando.espinosa@kplogistics.com.mx,fernando.lopeza@cemex.com,georgina.arias@cemex.com,giovana.rodriguez@cemex.com,gudelia.solis@cemex.com,gustavogilberto.banuelos@cemex.com,hugoyhair.hernandez@cemex.com,jennifer.bustos@cemex.com,jesus.canales@cemex.com,jorge.bravol@cemex.com,karlaconcepcion.elizondo@cemex.com,lenny.valdes@cemex.com,luis.gandara@cemex.com,luisg.martineza@cemex.com,luceroesmeralda.ayala@cemex.com,manueldejesus.gonzalezg@cemex.com,marcela.sanchez@cemex.com,marcos.cervantes@cemex.com,melissajudith.rodriguez@cemex.com,miguelangel.irachetaalvarado@cemex.com,ramsesarturo.chena@cemex.com,ricardo.guerrero@ext.cemex.com,russel.lopez@cemex.com,sergio.lucio@cemex.com,yaritzel.depaz@cemex.com";
  $cet.=",".$mailtrans;
 //mail($cet, "(Desbloqueo por RECUPERACION DE VIGENCIA)".$subject, $message, $headers);

    $list_email_cet = explode(",", str_replace(' ', '',trim($cet)));
 try {
    // Configure PHPMailer
    $mail->isSMTP();
    $mail->SMTPAuth = true;
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    // Configure SMTP Server
    $mail->Host = 'kpcertification.com';
    $mail->Username = 'verificaciones@kpcertification.com';
    $mail->Password = 'KPlog2019';

    // Configure Email
    $mail->setFrom('verificaciones@kpcertification.com', 'Verificaciones');
    
    foreach ($list_email_cet as $val_cet) {
        if($val_cet <> "" and $val_cet <> " " and $val_cet <> " " and  $val_cet <> null){
        $mail->addAddress(trim($val_cet));
        }
    }
   
    /*$mail->addAddress('lufeesle@gmail.com');
    $mail->addAddress('lufeesle@hotmail.com');*/
    
    $mail->Subject = "(Desbloqueo por RECUPERACION DE VIGENCIA)".$subject;
    $mail->isHTML(true);
    $mail->Body =$message;

    // send mail
    $mail->Send();
    echo 'Message has been sent  RCV';
    } catch (Exception $e) {
     echo 'Mailer Error: RCV ' . $mail->ErrorInfo;
}




  }
}


$to="fernando.espinosa@kplogistics.com.mx,support@kpcertification.com".$correos;
$to.=",".$correos2;
$to.=",".$mailtrans;
$to.=",".$cet;

//mail($to, $subject, $message, $headers);


$list_email = explode(",", str_replace(' ', '', trim($to)));
try {
    // Configure PHPMailer
    $mail->isSMTP();
    $mail->SMTPAuth = true;
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    // Configure SMTP Server
    $mail->Host = 'kpcertification.com';
    $mail->Username = 'verificaciones@kpcertification.com';
    $mail->Password = 'KPlog2019';

    // Configure Email
    $mail->setFrom('verificaciones@kpcertification.com', 'Verificaciones');
   
    foreach ($list_email as $val) {
        if($val <> ""and $val <> " "and $val <> " " and  $val <> null){
             $mail->addAddress(trim($val));
        }
    }

    $mail->Subject = $subject;
    $mail->isHTML(true);
    $mail->Body =$message;

    // send mail
    $mail->Send();
    echo 'Message has been sent RS';
} catch (Exception $e) {
    echo 'Mailer Error: RS ' . $mail->ErrorInfo;
}




$Mee="|CAD=".$CAD."|UBICA=".$UBICA."| QMAIL=".$q_mail." correos=". $correos." correos2= ". $correos2;

?>
