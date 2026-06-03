<!DOCTYPE HTML >
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Resumen de Verificacion</title>


<script type="text/javascript" src="moment.js"></script>

<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 <meta http-equiv="x-ua-compatible" content="ie-edge">
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
 <link rel="stylesheet" href="estilo.css">
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
 <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
 <!-- Website Font style -->
	    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
	
		<!-- Google Fonts -->
		<link href='https://fonts.googleapis.com/css?family=Passion+One' rel='stylesheet' type='text/css'>
		<link href='https://fonts.googleapis.com/css?family=Oxygen' rel='stylesheet' type='text/css'>

<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
</head>
<body bgcolor="#FFFFFF">
    <script>
      function myFunction() {
          var fecha_cap = document.getElementById("fecha_prox").value;
          var ss=document.getElementById("fecha_prox").value;
          var seg=document.getElementById("segundos").value;
          fecha_cap=fecha_cap.substr(0,10);
          var fech=ss.substr(0,16);


          var prox =moment().add(3, 'months').format('YYYY-MM-DD');
        // document.getElementById("demo").innerHTML=fecha_cap;
          var hoy=moment().format('YYYY-MM-DD');
          if(fecha_cap>prox){ alert("NO PUEDES CAPTURAR UNA FECHA MAYOR A 90 DIAS");
          document.getElementById('guardar').disabled=true;}
          else{
              if(fecha_cap<hoy){
          alert("NO PUEDES CAPTURAR UNA FECHA ANTERIOR");
                  document.getElementById('guardar').disabled=true;
              }
          else{
                if(fecha_cap<=prox){
                  var fecha_comp=fech+":"+seg;
                  document.getElementById("fecha_prox").value= String(fecha_comp);
                  console.log(fecha_comp);
                  document.getElementById('guardar').disabled=false;

                }
              }
          }
      }
    </script>
<?php

  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $q_fecha="select DATE_ADD(NOW(), INTERVAL 1 SECOND) as fecha;";
  $r_fecha=$db_handle->runQuery($q_fecha);

 
  foreach ($r_fecha as $rfecha)
  {
    $fecha=$rfecha['fecha'];
  }
  $user=$_POST['usuario'];
  $ubicacion=$_POST['ubic'];
  $fecha_real=$_POST['fecha_real'];
  $fecha_real=str_replace("T"," ",$fecha_real);

  $q_fechap="select DATE_ADD('$fecha_real', INTERVAL 3 MONTH) as fecha_prox;";
  //echo $q_fechap;
  //echo "<br>";
  $r_fechap=$db_handle->runQuery($q_fechap);
  foreach ($r_fechap as $rfechap)
  {
    $fechap=$rfechap['fecha_prox'];
  }
  //echo $fechap;
  //echo "<br>";
//  $fecha_real=("Y-m-d H:i:s",strtotime($fecha_real));
  if (!$user || !$ubicacion)
  {
    ?>
      <script>
        window.location.href="http://kpcertification.com/verificacion/";
      </script>
    <?php
  }

  $q_transportista="SELECT Unidad.idsap, tipo, placa, Transportista.nombre FROM Unidad inner join Transportista where Unidad.idsap=Transportista.idsap and qr='".$_POST['motriz']."'";
  $r_transportista=$db_handle->runQuery($q_transportista);
  foreach ($r_transportista as $rtransportista)
  {
    $nombre=$rtransportista['nombre'];
  }
  $q_verificador="SELECT nombre FROM Usuario where usuario='".$_POST['usuario']."'";
  $r_verificador=$db_handle->runQuery($q_verificador);
  foreach ($r_verificador as $rverificador)
  {
    $verificador=$rverificador['nombre'];
  }
  if(strchr($_POST['conf'],'m'))
  {
    $conf=substr($_POST['conf'],1);
  }
  else
  {
    $conf=$_POST['conf'];
  }
  $q_configuracion="SELECT configuracion FROM Configuracion where clave='".$conf."'";
  $r_configuracion=$db_handle->runQuery($q_configuracion);
  foreach ($r_configuracion as $rconfiguracion)
  {
    $configuracion=$rconfiguracion['configuracion'];
  }
  $res=3;
  $resultado="APROBADO";
  $p_semirremolque = '';
  $s_semirremolque = '';
  $p_convertidor = '';
  $s_convertidor = '';
  $p_remolque = '';
  $s_remolque = '';
  $verif_anterior = 0;
  $ult_verificacion = null;
  $q_ult_verificacion="SELECT MAX(ID_verificacion) as ID_verif from Verificacion WHERE s_motriz='".$_POST['motriz']."'";
  $r_ult_verificacion=$db_handle->runQuery($q_ult_verificacion);
  foreach ($r_ult_verificacion as $ultima_verificacion)
  {
    $ult_verificacion=$ultima_verificacion['ID_verif'];
  }
?>

<form action="guardar_v.php" name="verificacion" method="post" enctype="multipart/form-data">
<input type="hidden" name="conf" value="<?php echo $_POST['conf']; ?>" />
<input type="hidden" name="ubic" value="<?php echo $_POST['ubic']; ?>" />
<input type="hidden" name="cadena" value="<?php echo $_POST['cadena']; ?>" />
<input type="hidden" name="usuario" value="<?php echo $_POST['usuario']; ?>" />
<input type="hidden" name="operador" value="<?php echo $_POST['operador']; ?>" />
<input type="hidden" name="ult_verificacion_t" value="<?php echo $ult_verificacion; ?>" />
<input type="hidden" name="latitud" value="<?php echo $_POST['latitud']; ?>" />
<input type="hidden" name="longitud" value="<?php echo $_POST['longitud']; ?>" />
<input type="hidden" id="segundos" value="<?php echo substr($fechap,-2); ?>" />
<table width="100%" border="1" align="center">
  <tr>
     <td align="center" valign="middle" bgcolor="#DEDEDE">
       <b>Cadena:</b>
     </td>
     <td align="center" valign="middle" bgcolor="#DEDEDE">
       <b>Verificador:</b>
     </td>
     <td align="center" valign="middle" bgcolor="#DEDEDE">
       <b>U.N.:</b>
     </td>
     <td align="center" valign="middle" bgcolor="#DEDEDE">
      <b> Fecha de Verificacion:</b>
     </td>
  </tr>
  <tr  bgcolor="#FFFFFF">
     <td align="center" valign="middle">
       <?php echo $_POST['cadena']; $cadena=$_POST['cadena']; ?>
     </td>
     <td align="center" valign="middle">
       <?php echo $verificador; ?>
     </td>
     <td align="center" valign="middle">
       <?php echo $_POST['ubic']; $ubicacion=$_POST['ubic']; ?>
     </td>
     <td align="center" valign="middle">
       <?php echo $fecha_real; ?>
     </td>
  </tr>
  <tr>
     <td align="center" valign="middle" bgcolor="#DEDEDE">
       <b>Configuracion:</b>
     </td>
     <td align="center" valign="middle" colspan="2" bgcolor="#DEDEDE">
       <b>Transportista:</b>
     </td>
     <td align="center" valign="middle" bgcolor="#DEDEDE">
       <b>Operador:</b>
     </td>
  </tr>
  <tr bgcolor="#FFFFFF">
     <td align="center" valign="middle">
       <?php echo $configuracion; ?>
     </td>
     <td align="center" valign="middle" colspan="2">
       <?php echo $nombre; $transportista=$nombre; ?>
     </td>
     <td align="center" valign="middle">
       <?php echo $_POST['operador']; $operador=$_POST['operador']; ?>
     </td>
  </tr>
  <tr>
     <td align="center" valign="middle" bgcolor="#DEDEDE">
      <b>P. Motriz / C. Motriz</b>
     </td>
     <td align="center" valign="middle" bgcolor="#DEDEDE">
      <b>P. Semirremolque / C. Semirremolque</b>
     </td>
     <td align="center" valign="middle" bgcolor="#DEDEDE">
     <b>  P. Convertidor / C. Convertidor</b>
     </td>
     <td align="center" valign="middle" bgcolor="#DEDEDE">
      <b> P. Remolque / C. Remolque</b>
     </td>
  </tr>
  <tr bgcolor="#FFFFFF">
     <td align="center" valign="middle">
       <?php
         $s_motriz=$_POST['motriz'];
         $q_placa="select placa from Unidad where qr='$s_motriz'";
         $r_placa=$db_handle->runQuery($q_placa);
         foreach ($r_placa as $rplaca)
         {
           $p_motriz=$rplaca['placa'];
         }
         echo "$p_motriz / $s_motriz";
       ?>
       <input type="hidden" name="p_motriz" value="<?php echo $p_motriz; ?>" />
       <input type="hidden" name="s_motriz" value="<?php echo $s_motriz; ?>" />
     </td>
     <td align="center" valign="middle">
       <?php
       if (!empty($_POST['semirremolque'])) {
             
         $s_semirremolque=$_POST['semirremolque'];
         $q_placa="select placa from Unidad where qr='$s_semirremolque'";
         $r_placa=$db_handle->runQuery($q_placa);
         foreach ($r_placa as $rplaca)
         {
           $p_semirremolque=$rplaca['placa'];
         }
         echo "$p_semirremolque / $s_semirremolque";
 }
       ?>
       <input type="hidden" name="p_semirremolque" value="<?php echo $p_semirremolque; ?>" />
       <input type="hidden" name="s_semirremolque" value="<?php echo $s_semirremolque; ?>" />
     </td>
     <td align="center" valign="middle">
       <?php
       if (!empty($_POST['convertidor'])) {
         $s_convertidor=$_POST['convertidor'];
         $q_placa="select placa from Unidad where qr='$s_convertidor'";
         $r_placa=$db_handle->runQuery($q_placa);
         foreach ($r_placa as $rplaca)
         {
           $p_convertidor=$rplaca['placa'];
         }
         echo "$p_convertidor / $s_convertidor";
      }
       ?>
       <input type="hidden" name="p_convertidor" value="<?php echo $p_convertidor; ?>" />
       <input type="hidden" name="s_convertidor" value="<?php echo $s_convertidor; ?>" />
     </td>
     <td align="center" valign="middle">
       <?php
       if (!empty($_POST['convertidor'])) {
         $s_remolque=$_POST['remolque'];
         $q_placa="select placa from Unidad where qr='$s_remolque'";
         $r_placa=$db_handle->runQuery($q_placa);
         foreach ($r_placa as $rplaca)
         {
           $p_remolque=$rplaca['placa'];
         }
         echo "$p_remolque / $s_remolque";
      }
       ?>
       <input type="hidden" name="p_remolque" value="<?php echo $p_remolque; ?>" />
       <input type="hidden" name="s_remolque" value="<?php echo $s_remolque; ?>" />
     </td>
  </tr>
</table>
<br>
<br>
<div align="center">
  <font size="5" >RESULTADO:</font><div id="resultado"></div>
  
</div>


<div align="center">
  <font size="4" > <b>DETALLE VERIFICACION</b></font>
</div>
<table border="1" width="50%" align="center" id="tabla_detalle">
  <tr bgcolor="#C0C0C0">
    <td align="center" valign="middle">
      <b>Componente</b>
    </td>
    <td align="center" valign="middle">
      <b>Seccion</b>
    </td>
    <td align="center" valign="middle">
      <b>Concepto</b>
    </td>
    <td align="center" valign="middle">
      <b>Criticidad</b>
    </td>
    <td align="center" valign="middle">
      <b>Estatus</b>
    </td>
    <td align="center" valign="middle">
      <b>Comentario</b>
    </td>
    <td align="center" valign="middle">
      <b>Medida</b>
    </td>
  </tr>

  
<?php

  foreach($_POST as $key=>$value)
  {
  
  if ($value=="1") {$cumple="CUMPLE";}
  if ($value=="0") {$cumple="N/A";/* $color="#E5AEE1";*/}
  if ($value=="-1") {$cumple="NO CUMPLE"; /*$color="#FF0000";*/}

  
  /*  
  if($value!="1")
  {

    if(strstr($key,"cumple"))
    {
     //echo "$key=$value <br>"; 
      $id=substr($key,6);

   $comentario = $_POST["comentario".$id];
   $sel = $_POST["val_num".$id];
   // var_dump($_POST);
  
      //echo "ID = $id<br>";
      $q="select * from Campo where ID_campo=$id";
      $r=$db_handle->runQuery($q);
      foreach($r as $r1)
      {
        if ($r1['criticidad']==5)
        {
          $criticidad="FC";
        }
        else
        {
          $criticidad="";
         // $color="#FFFF00";
        }
      ?>
        <tr bgcolor="#FFFFFF">
          <td valign="middle">
            <?php echo $r1['categoria']; ?>
          </td>
          <td valign="middle">
            <?php echo $r1['subcategoria']; ?>
          </td>
          <td valign="middle">
            <?php echo $r1['campo']; ?>
          </td>
          <td align="center" valign="middle" nowrap>
            <?php echo $criticidad; ?>
          </td>
          <td align="center" valign="middle" nowrap>
            <?php echo $cumple; ?>
            <?php
              if ($cumple=="NO CUMPLE" && $criticidad=="FC") {$res=1; $resultado="NO APROBADO"; $fechap=$fecha_real;}
              if ($cumple=="NO CUMPLE" && $criticidad=="" && $res!=1) {$res=2; $resultado="APROBADO - CONDICIONADO";}

            ?>
          </td>
          <td align="center" valign="middle" nowrap>
            <?php echo $comentario; ?>
          </td>
           <td align="center" valign="middle" nowrap>
              <?php 
               $q1="select descripcion from Valor_Detalle WHERE Valor_Detalle.ID_valor=$sel";
              $resul=$db_handle->runQuery($q1);
              foreach($resul as $r1)
              {
              $valor_des=$r1['descripcion'];
              }

              echo $valor_des ;
              
              ?>
            </td>
        </tr>
      <?php
      }
    }
  }
  if($value=="1")
  {
    if(strstr($key,"cumple"))
      {
       //echo "$key=$value <br>"; 
        $id=substr($key,6);
        $q="select * from Campo where ID_campo=$id";
        $r=$db_handle->runQuery($q);
     $comentario = $_POST["comentario".$id];
     // var_dump($_POST);
      if(strlen($comentario)>=20 or $id==661){
            //echo "ID = $id<br>";
         $sel = $_POST["val_num".$id];
        foreach($r as $r1)
        {
          if ($r1['criticidad']==5)
          {
            $criticidad="FC";
          }
          else
          {
            $criticidad="";
           // $color="#FFFF00";
          }
        ?>
          <tr bgcolor="#FFFFFF">
            <td valign="middle">
              <?php echo $r1['categoria']; ?>
            </td>
            <td valign="middle">
              <?php echo $r1['subcategoria']; ?>
            </td>
            <td valign="middle">
              <?php echo $r1['campo']; ?>
            </td>
            <td align="center" valign="middle" nowrap>
              <?php echo $criticidad; ?>
            </td>
            <td align="center" valign="middle" nowrap>
              <?php echo $cumple; ?>
              <?php
                if ($cumple=="NO CUMPLE" && $criticidad=="FC") {$res=1; $resultado="NO APROBADO"; $fechap=$fecha_real;}
                if ($cumple=="NO CUMPLE" && $criticidad=="" && $res!=1) {$res=2; $resultado="APROBADO - CONDICIONADO";}

              ?>
            </td>
            <td align="center" valign="middle" nowrap>
              <?php echo $comentario; ?>
            </td>
            <td align="center" valign="middle" nowrap>
              <?php 
               $q1="select descripcion from Valor_Detalle WHERE Valor_Detalle.ID_valor=$sel";
              $resul=$db_handle->runQuery($q1);
              foreach($resul as $r1)
              {
              $valor_des=$r1['descripcion'];
              }

              echo $valor_des ;$valor_des="";
              
              ?>
            </td>
          </tr>
        <?php
        
        }
      }//sicomentario
      else{
          $id=substr($key,6);
          $sel = $_POST["val_num".$id];
          
         if(!empty($sel)){ 
          foreach($r as $r1)
          {
          $i++;
          if ($r1['criticidad']==5)
          {
            $criticidad="FC";
          }
          else
          {
            $criticidad="";
          }
          
           ?>
          <tr bgcolor="#FFFFFF">
            <td valign="middle">
              <?php echo $r1['categoria']; ?>
            </td>
            <td valign="middle">
              <?php echo $r1['subcategoria']; ?>
            </td>
            <td valign="middle">
              <?php echo $r1['campo']; ?>
            </td>
            <td align="center" valign="middle" nowrap>
              <?php echo $criticidad; ?>
            </td>
            <td align="center" valign="middle" nowrap>
              <?php echo $cumple; ?>
              <?php
                if ($cumple=="NO CUMPLE" && $criticidad=="FC") {$res=1; $resultado="NO APROBADO"; $fechap=$fecha_real;}
                if ($cumple=="NO CUMPLE" && $criticidad=="" && $res!=1) {$res=2; $resultado="APROBADO - CONDICIONADO";}

              ?>
            </td>
            <td align="center" valign="middle" nowrap>
              <?php echo $comentario; ?>
            </td>
             <td align="center" valign="middle" nowrap>
              <?php 
               $q1="select descripcion from Valor_Detalle WHERE Valor_Detalle.ID_valor=$sel";
              $resul=$db_handle->runQuery($q1);
              foreach($resul as $r1)
              {
              $valor_des=$r1['descripcion'];
              }

              echo $valor_des ;$valor_des="";
              
              ?>
            </td>
          </tr>

      <?php
         }
        }

      }
    }
  } */

     /* ==============================
       CASO: NO CUMPLE / N.A. (value != 1)
       ============================== */
    if ($value != "1") {

        if (strstr($key, "cumple")) {

            $id = substr($key, 6);

            // Evitar undefined index
            $comentario = isset($_POST["comentario".$id]) ? $_POST["comentario".$id] : '';
            $sel        = isset($_POST["val_num".$id])   ? $_POST["val_num".$id]   : '';

            // Traer info del campo
            $q = "SELECT * FROM Campo WHERE ID_campo = ".intval($id);
            $r = $db_handle->runQuery($q);

            foreach ($r as $r1) {

                $criticidad = ($r1['criticidad'] == 5) ? "FC" : "";

                ?>
                <tr bgcolor="#FFFFFF">
                    <td valign="middle">
                        <?php echo $r1['categoria']; ?>
                    </td>
                    <td valign="middle">
                        <?php echo $r1['subcategoria']; ?>
                    </td>
                    <td valign="middle">
                        <?php echo $r1['campo']; ?>
                    </td>
                    <td align="center" valign="middle" nowrap>
                        <?php echo $criticidad; ?>
                    </td>
                    <td align="center" valign="middle" nowrap>
                        <?php echo $cumple; ?>
                        <?php
                        // Mantienes tu lógica de resultado
                        if ($cumple == "NO CUMPLE" && $criticidad == "FC") {
                            $res       = 1;
                            $resultado = "NO APROBADO";
                            $fechap    = $fecha_real;
                        }
                        if ($cumple == "NO CUMPLE" && $criticidad == "" && $res != 1) {
                            $res       = 2;
                            $resultado = "APROBADO - CONDICIONADO";
                        }
                        ?>
                    </td>
                    <td align="center" valign="middle" nowrap>
                        <?php echo $comentario; ?>
                    </td>
                    <td align="center" valign="middle" nowrap>
                        <?php
                        // =====================
                        //  Aquí estaba el trueno
                        // =====================
                        $valor_des = '';

                        // Solo consultar Valor_Detalle si $sel tiene algo numérico
                        if ($sel !== '' && ctype_digit((string)$sel)) {
                            $q1    = "SELECT descripcion FROM Valor_Detalle WHERE ID_valor = ".intval($sel);
                            $resul = $db_handle->runQuery($q1);
                            foreach ($resul as $r2) {
                                $valor_des = $r2['descripcion'];
                            }
                        }

                        echo $valor_des;
                        ?>
                    </td>
                </tr>
                <?php
            }
        }
    }

    /* ==============================
       CASO: CUMPLE (value == 1)
       ============================== */
    if ($value == "1") {

        if (strstr($key, "cumple")) {

            $id = substr($key, 6);

            $q = "SELECT * FROM Campo WHERE ID_campo = ".intval($id);
            $r = $db_handle->runQuery($q);

            $comentario = isset($_POST["comentario".$id]) ? $_POST["comentario".$id] : '';

            // Si comentario largo o caso especial 661
            if (strlen($comentario) >= 20 || $id == 661) {

                $sel = isset($_POST["val_num".$id]) ? $_POST["val_num".$id] : '';

                foreach ($r as $r1) {

                    $criticidad = ($r1['criticidad'] == 5) ? "FC" : "";

                    ?>
                    <tr bgcolor="#FFFFFF">
                        <td valign="middle">
                            <?php echo $r1['categoria']; ?>
                        </td>
                        <td valign="middle">
                            <?php echo $r1['subcategoria']; ?>
                        </td>
                        <td valign="middle">
                            <?php echo $r1['campo']; ?>
                        </td>
                        <td align="center" valign="middle" nowrap>
                            <?php echo $criticidad; ?>
                        </td>
                        <td align="center" valign="middle" nowrap>
                            <?php echo $cumple; ?>
                            <?php
                            if ($cumple == "NO CUMPLE" && $criticidad == "FC") {
                                $res       = 1;
                                $resultado = "NO APROBADO";
                                $fechap    = $fecha_real;
                            }
                            if ($cumple == "NO CUMPLE" && $criticidad == "" && $res != 1) {
                                $res       = 2;
                                $resultado = "APROBADO - CONDICIONADO";
                            }
                            ?>
                        </td>
                        <td align="center" valign="middle" nowrap>
                            <?php echo $comentario; ?>
                        </td>
                        <td align="center" valign="middle" nowrap>
                            <?php
                            $valor_des = '';
                            if ($sel !== '' && ctype_digit((string)$sel)) {
                                $q1    = "SELECT descripcion FROM Valor_Detalle WHERE ID_valor = ".intval($sel);
                                $resul = $db_handle->runQuery($q1);
                                foreach ($resul as $r2) {
                                    $valor_des = $r2['descripcion'];
                                }
                            }
                            echo $valor_des;
                            ?>
                        </td>
                    </tr>
                    <?php
                }

            } else {

                // Caso CUMPLE sin comentario largo
                $sel = isset($_POST["val_num".$id]) ? $_POST["val_num".$id] : '';

                if (!empty($sel)) {

                    foreach ($r as $r1) {

                        $i++;
                        $criticidad = ($r1['criticidad'] == 5) ? "FC" : "";

                        ?>
                        <tr bgcolor="#FFFFFF">
                            <td valign="middle">
                                <?php echo $r1['categoria']; ?>
                            </td>
                            <td valign="middle">
                                <?php echo $r1['subcategoria']; ?>
                            </td>
                            <td valign="middle">
                                <?php echo $r1['campo']; ?>
                            </td>
                            <td align="center" valign="middle" nowrap>
                                <?php echo $criticidad; ?>
                            </td>
                            <td align="center" valign="middle" nowrap>
                                <?php echo $cumple; ?>
                                <?php
                                if ($cumple == "NO CUMPLE" && $criticidad == "FC") {
                                    $res       = 1;
                                    $resultado = "NO APROBADO";
                                    $fechap    = $fecha_real;
                                }
                                if ($cumple == "NO CUMPLE" && $criticidad == "" && $res != 1) {
                                    $res       = 2;
                                    $resultado = "APROBADO - CONDICIONADO";
                                }
                                ?>
                            </td>
                            <td align="center" valign="middle" nowrap>
                                <?php echo $comentario; ?>
                            </td>
                            <td align="center" valign="middle" nowrap>
                                <?php
                                $valor_des = '';
                                if ($sel !== '' && ctype_digit((string)$sel)) {
                                    $q1    = "SELECT descripcion FROM Valor_Detalle WHERE ID_valor = ".intval($sel);
                                    $resul = $db_handle->runQuery($q1);
                                    foreach ($resul as $r2) {
                                        $valor_des = $r2['descripcion'];
                                    }
                                }
                                echo $valor_des;
                                ?>
                            </td>
                        </tr>
                        <?php
                    }
                }

            } // fin else sin comentario
        }
    }
}

///Apartir de aqui ya no se ejecuta el codigo

?>
</table>
<script>
  document.getElementById('resultado').innerHTML = "<h2><?php echo $resultado; ?></h2>";
</script>
<?php
  $q_verificacion="INSERT INTO Verificacion (fecha, fecha_real, usuario, ubicacion, cadena, operador, configuracion, transportista, p_motriz, s_motriz, p_semirremolque, s_semirremolque, p_convertidor, s_convertidor, p_remolque, s_remolque, estatus, comentarios, fecha_prox, tipo,device,latitud,longitud) VALUES ('$fecha', '$fecha_real', '$verificador', '$ubicacion', '$cadena', '$operador', '$configuracion', '$transportista', '$p_motriz', '$s_motriz', '$p_semirremolque', '$s_semirremolque', '$p_convertidor', '$s_convertidor', '$p_remolque', '$s_remolque', '$resultado', ";
  $q_ant="Select * from Verificacion where p_motriz='$p_motriz';";
  $r_ant=$db_handle->runQuery($q_ant);
  foreach ($r_ant as $rant)
  {
    $ant_estatus=$rant['estatus'];
    if($ant_estatus=="NO APROBADO")
    {
      $verif_anterior="NO APROBADO";
    }
    else
    {
      $verif_anterior=0;
    }
  }

  //echo "$q_verificacion<br><br>";
  ?>
    <input type="hidden" name="q_verificacion" value="<?php echo htmlspecialchars($q_verificacion, ENT_QUOTES, 'UTF-8'); ?>" />
    <input type="hidden" name="verif_anterior" value="<?php echo $verif_anterior; ?>" />
  <?php
  $i=0;
  foreach($_POST as $key=>$value)
  {
   

    if ($value=="1") {$cumple="CUMPLE";}
    if ($value=="0") {$cumple="N/A";}
    if ($value=="-1") {$cumple="NO CUMPLE";}
    /* if($value!="1")
    {
      if(strstr($key,"cumple"))
      {
        $id=substr($key,6);
        $comentario = $_POST["comentario".$id];
        $sel = $_POST["val_num".$id];
        $q="select * from Campo where ID_campo=$id";
        $r=$db_handle->runQuery($q);

        foreach($r as $r1)
        {
          $i++;
          if ($r1['criticidad']==5)
          {
            $criticidad="FC";
          }
          else
          {
            $criticidad="";
          }
          $criticidad;
          $cumple;
          
          if(empty($sel)){ 
            $q_detalle="INSERT INTO Detalle (ID_campo, estatus, criticidad, comentario,ID_valor, ID_verificacion) VALUES ('$id', '$cumple', '$criticidad', '$comentario',NULL,";}
          else{
          $q_detalle="INSERT INTO Detalle (ID_campo, estatus, criticidad, comentario,ID_valor, ID_verificacion) VALUES ('$id', '$cumple', '$criticidad', '$comentario','$sel',";}


          ?>
            <input type="hidden" name="q_detalle[<?php echo $i; ?>]" value="<?php echo $q_detalle; ?>" />
          <?php
          //echo "$q_detalle<br>";
        }
      }
    }//if!=1

     if($value=="1")
    {
      if(strstr($key,"cumple"))
      {
        $id=substr($key,6);
        $comentario = $_POST["comentario".$id];
         $sel = $_POST["val_num".$id];
        $q="select * from Campo where ID_campo=$id";
        $r=$db_handle->runQuery($q);
      if(strlen($comentario)>=20 or $id==661 ){
        foreach($r as $r1)
        {
          $i++;
          if ($r1['criticidad']==5)
          {
            $criticidad="FC";
          }
          else
          {
            $criticidad="";
          }
          $criticidad;
          $cumple;
          if(empty($sel)){ 
            $q_detalle="INSERT INTO Detalle (ID_campo, estatus, criticidad, comentario,ID_valor, ID_verificacion) VALUES ('$id', '$cumple', '$criticidad', '$comentario',NULL,";}
          else{
          $q_detalle="INSERT INTO Detalle (ID_campo, estatus, criticidad, comentario,ID_valor, ID_verificacion) VALUES ('$id', '$cumple', '$criticidad', '$comentario','$sel',";}
          ?>
            <input type="hidden" name="q_detalle[<?php echo $i; ?>]" value="<?php echo $q_detalle; ?>" />
          <?php
          //echo "$q_detalle<br>";
          }
        } //sicomentario
        else{
          //echo "$key=$value <br>";
          $id=substr($key,6);
          $sel = $_POST["val_num".$id];
          
         if(!empty($sel)){ 
          foreach($r as $r1)
          {
          $i++;
          if ($r1['criticidad']==5)
          {
            $criticidad="FC";
          }
          else
          {
            $criticidad="";
          }
          $criticidad;
          $cumple;
          $q_detalle="INSERT INTO Detalle (ID_campo, estatus, criticidad, comentario,ID_valor, ID_verificacion) VALUES ('$id', '$cumple', '$criticidad', '$comentario', '$sel', ";
          ?>
            <input type="hidden" name="q_detalle[<?php echo $i; ?>]" value="<?php echo $q_detalle; ?>" />
          <?php
          //echo "$q_detalle<br>";
          }
        }

       }

      }
    }//if==1 */

    if ($value != "1") {
    if (strstr($key, "cumple")) {

        $id = substr($key, 6);
        $id_int = (int)$id; // Sanear ID

        // Evitar undefined index
        $comentario = isset($_POST["comentario".$id]) ? $_POST["comentario".$id] : '';
        $sel        = isset($_POST["val_num".$id])   ? $_POST["val_num".$id]   : '';

        $q = "SELECT * FROM Campo WHERE ID_campo = ".$id_int;
        $r = $db_handle->runQuery($q);

        foreach ($r as $r1) {
            $i++;

            if ($r1['criticidad'] == 5) {
                $criticidad = "FC";
            } else {
                $criticidad = "";
            }

            // Armar query parcial para Detalle (sin ID_verificacion aún)
            if (empty($sel)) {
                $q_detalle = "INSERT INTO Detalle (ID_campo, estatus, criticidad, comentario, ID_valor, ID_verificacion) ".
                             "VALUES ('$id_int', '$cumple', '$criticidad', '$comentario', NULL,";
            } else {
                $q_detalle = "INSERT INTO Detalle (ID_campo, estatus, criticidad, comentario, ID_valor, ID_verificacion) ".
                             "VALUES ('$id_int', '$cumple', '$criticidad', '$comentario', '$sel',";
            }
            ?>
            <input type="hidden" name="q_detalle[<?php echo $i; ?>]" value="<?php echo htmlspecialchars($q_detalle, ENT_QUOTES, 'UTF-8'); ?>" />
            <?php
            // echo "$q_detalle<br>";
        }
    }
} // if != 1

if ($value == "1") {
    if (strstr($key, "cumple")) {

        $id = substr($key, 6);
        $id_int = (int)$id;

        // Comentario y valor
        $comentario = isset($_POST["comentario".$id]) ? $_POST["comentario".$id] : '';
        $sel        = isset($_POST["val_num".$id])   ? $_POST["val_num".$id]   : '';

        $q = "SELECT * FROM Campo WHERE ID_campo = ".$id_int;
        $r = $db_handle->runQuery($q);

        if (strlen($comentario) >= 20 || $id_int == 661) {

            foreach ($r as $r1) {
                $i++;

                if ($r1['criticidad'] == 5) {
                    $criticidad = "FC";
                } else {
                    $criticidad = "";
                }

                if (empty($sel)) {
                    $q_detalle = "INSERT INTO Detalle (ID_campo, estatus, criticidad, comentario, ID_valor, ID_verificacion) ".
                                 "VALUES ('$id_int', '$cumple', '$criticidad', '$comentario', NULL,";
                } else {
                    $q_detalle = "INSERT INTO Detalle (ID_campo, estatus, criticidad, comentario, ID_valor, ID_verificacion) ".
                                 "VALUES ('$id_int', '$cumple', '$criticidad', '$comentario', '$sel',";
                }
                ?>
                <input type="hidden" name="q_detalle[<?php echo $i; ?>]" value="<?php echo htmlspecialchars($q_detalle, ENT_QUOTES, 'UTF-8'); ?>" />
                <?php
                // echo "$q_detalle<br>";
            }

        } else {

            // Caso CUMPLE con comentario corto: solo si hay valor seleccionado
            if (!empty($sel)) {
                foreach ($r as $r1) {
                    $i++;

                    if ($r1['criticidad'] == 5) {
                        $criticidad = "FC";
                    } else {
                        $criticidad = "";
                    }

                    $q_detalle = "INSERT INTO Detalle (ID_campo, estatus, criticidad, comentario, ID_valor, ID_verificacion) ".
                                 "VALUES ('$id_int', '$cumple', '$criticidad', '$comentario', '$sel', ";
                    ?>
                    <input type="text" name="q_detalle[<?php echo $i; ?>]" value="<?php echo htmlspecialchars($q_detalle, ENT_QUOTES, 'UTF-8'); ?>" />
                    <?php
                    // echo "$q_detalle<br>";
                }
            }

        } // fin else comentario corto
    }
} 
  }
  //echo $fechap;
  $fechap=str_replace(" ","T",$fechap);
  //echo $fechap;
 ?>
 <p id="demo"></p>
 <input type="hidden" name="i" value="<?php echo $i; ?>" />


<div class="container">
   <div class="row main">
		<div class="main-login main-center"> 
	    	<div class="form-group">
                 <label for="Sin Obser" class="cols-sm-2 control-label"> Observaciones:</label>
				    <div class="cols-sm-10">
    				    <div class="input-group">
    				    	<textarea name="observaciones" rows="3" cols="90" placeholder="Sin Observaciones" <?php if ($resultado=="NO APROBADO") echo " required"; ?>   class="form-control"></textarea>
				        </div>
		        	</div>
		       	


   <?php
     $q_verif="select * from Verificacion where s_motriz='$s_motriz' and tipo='Ordinaria'";
     $r_verif=$db_handle->runQuery($q_verif);
     $estatus=0;
     foreach ($r_verif as $rverif)
     {
       $fecha_real=$rverif['fecha_real'];
       $estatus=$rverif['estatus'];
     }
     if ($fecha_real)
     {
       $q_fr="select datediff(now(), '$fecha_real') as dif";
       $r_fr=$db_handle->runQuery($q_fr);
       foreach ($r_fr as $rfr)
       {
         $dif=$rfr['dif'];
       }
     }

     if (!$estatus) $t_verif="Ordinaria";
     else if ($estatus=="NO APROBADO") $t_verif="Ordinaria";
     else if ($dif>74) $t_verif="Ordinaria";
     else $t_verif="Extraordinaria";

     if ($t_verif=="Extraordinaria")
     {
       $drop="<select class='form-control' name='tipo' size='1' onchange='window.alert(\" Estas cambiando el tipo de verificacion \");'   >
                <option value='Extraordinaria'>Extraordinaria</option>
                <option value='Ordinaria'>Ordinaria</option>
              </select>";
     }
     else
     {
       $drop="<input type='text' name='tipo' value='$t_verif' readonly  class='form-control'>";
     }
     
     
//     echo "estatus = $estatus <br>";
//     echo "estatus = $dif <br>";
 ?>
</div>


<div class="form-group">
				<label for="TipoVerificacion" class="cols-sm-2 control-label"> Tipo de Verificacion::</label>
				<div class="cols-sm-10">
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-angle-down"></i></span>
						
                            
                            
                            <?php echo $drop ?>
					</div>
				</div>
			</div>
                          
<div class="form-group">
                 <label for="ProximaVerificacion" class="cols-sm-2 control-label">  Proxima Verificacion:</label>
				    <div class="cols-sm-10">
    				    <div class="input-group">
    				        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                             <input class="form-control" type="datetime-local" name="fecha_prox" id="fecha_prox" value="<?php echo $fechap ?>" onchange="myFunction()" />
                       </div>
                	</div>
</div>
<div class="form-group">
                 <label for="Correos adicionales" class="cols-sm-2 control-label"> Correos adicionales:</label>
				    <div class="cols-sm-10">
    				    <div class="input-group">
                             <textarea class="form-control" name="correos" rows="3" cols="90" placeholder="Correos electronicos adicionales separados por comas (,). Ej. soporte@kplogistics.com.mx, ayuda@kplogistics.com.mx"></textarea>
                        </div>
                	</div>
</div>

<div class="form-group">
  <input type="submit" name="guardar" id="guardar" value="Guardar Verificacion" class="btn btn-primary btn-lg btn-block login-button" />
</div>

</form>
<div class="form-group">
 
<form action="menu.php" name="menu" method="post">
  <input type="hidden" name="user" value="<?php echo $user; ?>" >
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" >
 
    <input type="submit" name="regresar" value="Regresar a Menu Principal" class="btn btn-primary btn-lg btn-block login-button"  id="continuar">

  
</form>

</div>

</div>
</div>
</div>
</body>

</html>
