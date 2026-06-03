<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>

<head>
<title>Guardar Componente</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 <meta http-equiv="x-ua-compatible" content="ie-edge">
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
 <link rel="stylesheet" href="estilo.css">
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
 <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
 <!-- Website Font style -->
	    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
		<link rel="stylesheet" href="../style.css">
		<!-- Google Fonts -->
		<link href='https://fonts.googleapis.com/css?family=Passion+One' rel='stylesheet' type='text/css'>
		<link href='https://fonts.googleapis.com/css?family=Oxygen' rel='stylesheet' type='text/css'>

</head>
<body bgcolor="#FFFFFF">

<?php
  $tipo=$_POST['tipo'];
  $t_placa=$_POST['t_placa'];
  $user=$_POST['user'];
  $ubicacion=$_POST['ubicacion'];
  if (!$user || !$ubicacion)
  {
    ?>
      <script>
        window.location.href="http://kpcertification.com/verificacion/";
      </script>
    <?php
  }
  $ID_transportista=$_POST['ID_transportista'];
  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $q_idsap="select idsap from Transportista where ID_transportista='$ID_transportista';";
  $r_idsap=$db_handle->runQuery($q_idsap);
  $configuracion=$_POST['configuracion'];
  foreach ($r_idsap as $r2)
  {
    $idsap=$r2['idsap'];
  }
  //print_r ($_POST);

  if (!empty($_POST['finalizar']) || !empty($_POST['nuevo']))
  {
    $autoenlonado = $_POST['autoenlonado'] ?? '';
    $id_unidad=$_POST['id_unidad'];  
      $num_marca=$_POST['marca'];
    $idsap=$_POST['idsap'];
    $configuracion=$_POST['configuracion'];
    $placa_tracto=$_POST['placa_tracto'];
    $tipo=$_POST['tipo'];
    $serie=$_POST['serie'];
    $o_serie=$_POST['o_serie'];
    $marca=$_POST['marca'];
    $modelo=$_POST['modelo'];
    $placa=$_POST['placa'];
    $o_placa=$_POST['o_placa'];
    $t_placa=$_POST['t_placa'];
    $entidad=$_POST['entidad'];
    $eje_dir=$_POST['eje_dir'];
    $eje_arr1=$_POST['eje_arr1'];
    $eje_arr2=$_POST['eje_arr2'];
    $eje_arr3=$_POST['eje_arr3'];
    $eje=$_POST['eje'];
    $permiso=$_POST['permiso'];
    $motor=$_POST['motor'];
    $hp=$_POST['HP'];
    $torque=$_POST['torque'];
    $traccion=$_POST['traccion'];
    $capacidad=$_POST['capacidad'];
    $abs=$_POST['abs'];
    $suspension=$_POST['suspension'];
    $alto=$_POST['alto'];
    $ancho=$_POST['ancho'];
    $largo=$_POST['largo'];
    $peso=$_POST['peso'];
    $auxiliar=$_POST['auxiliar'];
    $cadena=$_POST['cadena'];
    $t_convertidor=$_POST['t_convertidor'];
    $camara=$_POST['camara'];
    $regulador=$_POST['regulador'];
    $cinta=$_POST['cinta'];
    $qr=$_POST['qr'];
    $fotografia = $_POST['fotografia'] ?? '';
    $mod_tipo=$_POST['mod_tipo'];
    $mod_motor=$_POST['mod_motor'];
    $mod_freno=$_POST['mod_freno'];
    $mod_suspension=$_POST['mod_suspension'];
    $mod_eje=$_POST['mod_eje'];
    $bcn=$_POST['bcn'];
    $fspl=$_POST['fspl'];
    $sbg=$_POST['sbg'];

    if ($mod_tipo=="SI" || $mod_motor=="SI" || $mod_freno=="SI" || $mod_suspension=="SI" || $mod_eje=="SI") {$modificado=1;}
    else{$modificado=0;}
    $q_fecha="select DATE_ADD(NOW(), INTERVAL 2 HOUR) as fecha";
    $r_fecha=$db_handle->runQuery($q_fecha);
    foreach ($r_fecha as $rfecha)
    {
      $fecha=$rfecha['fecha'];
    }
    if(!$user || !$ubicacion)
    {
      ?>
        <script>
          window.alert('ERROR AL REGISTRAR LA UNIDAD, INTENTE DE NUEVO');
          window.location.href = 'http://kpcertification.com/verificacion/';
        </script>
      <?php
    }
 /*   $q_guardar="INSERT INTO Unidad (fecha, idsap, usuario, ubicacion, configuracion, placa_tracto, tipo, serie, o_serie, marca, modelo, placa, o_placa, t_placa, entidad, eje, permiso, motor, hp, torque, traccion, capacidad, abs, suspension, alto, ancho, largo, peso, auxiliar, cadena, t_convertidor, camara, regulador, cinta, modificado, mod_tipo, mod_motor, mod_freno, mod_suspension, mod_eje, qr, fotografia) VALUES ('$fecha', '$idsap', '$user', '$ubicacion', '$configuracion', '$placa_tracto', '$tipo', '$serie', '$o_serie', '$marca', '$modelo', '$placa', '$o_placa', '$t_placa', '$entidad', '$eje', '$permiso', '$motor', '$hp', '$torque', '$traccion', '$capacidad', '$abs', '$suspension', '$alto', '$ancho', '$largo', '$peso', '$auxiliar', '$cadena', '$t_convertidor', '$camara', '$regulador', '$cinta', '$modificado', '$mod_tipo', '$mod_motor', '$mod_freno', '$mod_suspension', '$mod_eje', '$qr', '$fotografia');";
//    echo $q_guardar;
    $id=$db_handle->runInsert($q_guardar);
    $q_id="SELECT LAST_INSERT_ID();";
    $r_id=$db_handle->runQuery($q_id);
    foreach ($r_id as $rid)
    {
      $sid=$rid['LAST_INSERTED_ID()'];
    }
      $msg="Unidad registrada con exito. Folio: ".implode("','",$rid); */
      
      $fspl = (empty($_POST['fspl'])) ? 0 : $_POST['fspl'];
      $sbg = (empty($_POST['sbg'])) ? 0 : $_POST['sbg'];  
    $q_modificar="UPDATE `Unidad` SET    `placa_tracto` = '$placa_tracto', `tipo` = '$tipo', `serie` = '$serie', `o_serie` = '$o_serie',  `modelo` = $modelo, `placa` = '$placa', `o_placa` = '$o_placa', `t_placa` = '$t_placa', `entidad` = '$entidad', `eje` = $eje, `permiso` = '$permiso', `motor` = '$motor', `hp` = '$hp', `torque` = '$torque', `traccion` = '$traccion', `capacidad` = '$capacidad', `abs` = '$abs', `suspension` = '$suspension', `alto` = '$alto', `ancho` = '$ancho', `largo` = '$largo', `peso` = '$peso', `auxiliar` = '$auxiliar', `cadena` = '$cadena', `t_convertidor` = '$t_convertidor', `camara` = '$camara', `regulador` = '$regulador', `cinta` = '$cinta', `modificado` = $modificado, `qr` = '$qr', `mod_tipo` = '$mod_tipo', `mod_motor` = '$mod_motor', `mod_freno` = '$mod_freno', `mod_suspension` = '$mod_suspension', `mod_eje` = '$mod_eje', `up_user` = '$user', `up_date` = '$fecha', `activo` = '1',`autoenlonado` = '$autoenlonado',`eje_dir` = '$eje_dir',`eje_arr1` = '$eje_arr1',`eje_arr2` = '$eje_arr2',`eje_arr3` = '$eje_arr3',`bcn` = '$bcn',`fspl` = '$fspl',`sbg` = '$sbg' WHERE `Unidad`.`ID_unidad` = $id_unidad;";
    $db_handle->runInsert($q_modificar);

    
  
          $carpeta_placa = $_SERVER['DOCUMENT_ROOT'].'/fotos/'.$id_unidad.'/';
          if (!file_exists($carpeta_placa)) {
                mkdir($carpeta_placa, 0777, true);
          }
                       
            require_once("uploadimg.php");
            require_once("resize.php");
            $nombre_foto=$_FILES['foto']['name']; 
            $nombre_temp_foto=$_FILES['foto']['tmp_name']; 
            $tipo_foto=$_FILES['foto']['type'];
            $tamano_foto=$_FILES['foto']['size'];
            $extension_foto = pathinfo($nombre_foto, PATHINFO_EXTENSION);
            $archivo_foto='foto';
            //var_dump($_FILES['img_cer_FM']);
            if(!empty($nombre_foto)){
                
                $Up_foto = new UploaderIMG();  
                echo  $result=$Up_foto ->upLoadImg($carpeta_placa,$nombre_foto,$nombre_temp_foto,$tamano_foto,$archivo_foto);
                $Re_foto  = new Resizer();    
                echo   $result=$Re_foto ->resize_image($carpeta_placa,$archivo_foto.'.'.$extension_foto,$extension_foto);
            }
            echo  "<br>";  
            echo  "<hr>";  
            echo  "<br>";
          //////////////

   $msg="Unidad actualizada con exito.Folio:".$id_unidad;
 //$msg="Temp_file: ".$_FILES['foto']['tmp_name']." file: ".$carpeta_idunidad.$archivo;
    
  }
  if (!empty($_POST['finalizar']))
  {
    ?>
      <form action="menu.php" name="menu" id="menu" method="post">
      <input type="hidden" name="user" value="<?php echo $user; ?>" />
      <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
      <script>
        window.alert('<?php echo $msg; ?>');
        document.getElementById("menu").submit();
      </script>
      </form>
    <?php
  }
  if (!empty($_POST['nuevo']))
  {
    ?>
      <form action="tipo.php" name="tipo" id="tipo" method="get">
      <input type="hidden" name="user" value="<?php echo $user; ?>" />
      <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
      <input type="hidden" name="idsap" value="<?php echo $idsap; ?>" />
      <script>
        window.alert('<?php echo $msg; ?>');
        document.getElementById("tipo").submit();
      </script>
      </form>
    <?php
  }
?>


  
  <form action="guardar_comp.php" name="guardar" method="post" enctype="multipart/form-data" >
  <input type="hidden" name="idsap" value="<?php echo $idsap; ?>" />
  <input type="hidden" name="user" value="<?php echo $user; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
  <input type="hidden" name="tipo" value="<?php echo $tipo; ?>" />
  <input type="hidden" name="t_placa" value="<?php echo $t_placa; ?>" />
  <input type="hidden" name="ID_transportista" value="<?php echo $ID_transportista; ?>" />
  <input type="hidden" name="serie" value="<?php echo $_POST['serie']; ?>" />
  <input type="hidden" name="o_serie" value="<?php echo $_POST['o_serie']; ?>" />
  <input type="hidden" name="marca" value="<?php echo $_POST['marca']; ?>" />
  <input type="hidden" name="modelo" value="<?php echo $_POST['modelo']; ?>" />
  <input type="hidden" name="placa" value="<?php echo $_POST['placa']; ?>" />
  <input type="hidden" name="o_placa" value="<?php echo $_POST['o_placa']; ?>" />
  <input type="hidden" name="eje" value="<?php echo $_POST['eje']; ?>" />
  <input type="hidden" name="eje_dir" value="<?php echo $_POST['eje_dir'];?>" />
  <input type="hidden" name="eje_arr1" value="<?php echo $_POST['eje_arr1'] ;?>" />
  <input type="hidden" name="eje_arr2" value="<?php echo $_POST['eje_arr2'];?>" />
  <input type="hidden" name="eje_arr3" value="<?php echo $_POST['eje_arr3'] ;?>" />
  <input type="hidden" name="permiso" value="<?php echo $_POST['permiso']; ?>" />
  <input type="hidden" name="motor" value="<?php echo $_POST['motor']; ?>" />
  <input type="hidden" name="HP" value="<?php echo $_POST['HP']; ?>" />
  <input type="hidden" name="torque" value="<?php echo $_POST['torque']; ?>" />
  <input type="hidden" name="capacidad" value="<?php echo $_POST['capacidad']; ?>" />
  <input type="hidden" name="abs" value="<?php echo $_POST['abs']; ?>" />
  <input type="hidden" name="suspension" value="<?php echo $_POST['suspension']; ?>" />
  <input type="hidden" name="alto" value="<?php echo $_POST['alto']; ?>" />
  <input type="hidden" name="ancho" value="<?php echo $_POST['ancho']; ?>" />
  <input type="hidden" name="largo" value="<?php echo $_POST['largo']; ?>" />
  <input type="hidden" name="peso" value="<?php echo $_POST['peso']; ?>" />
  <input type="hidden" name="auxiliar" value="<?php echo $_POST['auxiliar']; ?>" />
  <input type="hidden" name="cadena" value="<?php echo $_POST['cadena']; ?>" />
  <input type="hidden" name="camara" value="<?php echo $_POST['camara']; ?>" />
  <input type="hidden" name="regulador" value="<?php echo $_POST['regulador']; ?>" />
  <input type="hidden" name="cinta" value="<?php echo $_POST['cinta']; ?>" />
  <input type="hidden" name="entidad" value="<?php echo $_POST['entidad']; ?>" />
  <input type="hidden" name="placa_tracto" value="<?php echo $_POST['placa_tracto']; ?>" />
  <input type="hidden" name="traccion" value="<?php echo $_POST['traccion']; ?>" />
  <input type="hidden" name="t_convertidor" value="<?php echo $_POST['t_convertidor']; ?>" />
  <input type="hidden" name="configuracion" value="<?php echo $configuracion; ?>" />
  <input type="hidden" name="mod_tipo" value="<?php echo $_POST['mod_tipo']; ?>" />
  <input type="hidden" name="mod_motor" value="<?php echo $_POST['mod_motor']; ?>" />
  <input type="hidden" name="mod_freno" value="<?php echo $_POST['mod_freno']; ?>" />
  <input type="hidden" name="mod_suspension" value="<?php echo $_POST['mod_suspension']; ?>" />
  <input type="hidden" name="mod_eje" value="<?php echo $_POST['mod_eje']; ?>" />
  <input type="hidden" name="autoenlonado" value="<?php echo $_POST['autoenlonado']; ?>" />
  <input type="hidden" name="id_unidad" value="<?php echo $_POST['id_unidad']; ?>" />
  <input type="hidden" name="bcn" value="<?php echo $_POST['bcn'];?>" />
  <input type="hidden" name="fspl" value="<?php echo $_POST['fspl']; ?>" />
  <input type="hidden" name="sbg" value="<?php echo $_POST['sbg']; ?>" />
  
  
  
  
  <div class="container">
    <div class="row main">
		<div class="main-login main-center">  
     		<div class="form-group"  align="center">
					  <h3> FINALIZAR MODIFICACIÓN </h3> <h4> (<?php echo $tipo; ?>)</h4>
			</div>
  
  	<div class="form-group">
				<label for="foto_comp" class="cols-sm-2 control-label">Fotografia del componente:</label>
	            <div class="cols-sm-10 ">	
           	     <button name="boton" id="continuar"  onclick="document.getElementById('foto').click();document.getElementById('foto').required = true;"  class="form-control btn btn-primary btn-lg btn-block login-button">
           	         <i class="fa fa-camera"></i> Subir foto</button><input type="file" id="foto" name="foto" required style="position:relative; z-index:-1 ;left: 0px; top: -15px;" >

           		</div>
	</div>	
   	<div class="form-group">
				<label for="folio_comp" class="cols-sm-2 control-label">Folio de la Calcomania:</label>
				<div class="cols-sm-10">
					<div class="input-group">
						<span class="input-group-addon"><span class="glyphicon">&#xe040;</span></span>
						 <input type="text" name="qr" value="" minlength="7" maxlength="8" required class="form-control" />
					</div>
				</div>
			</div>
 
	<div class="form-group">
    <input type="submit" name="finalizar" value="Guardar y Finalizar" class=" btn btn-primary btn-lg btn-block login-button" id="continuar" />
     </div>
  
   
  </form>
  <form action="menu.php" name="menu" method="post">
  <input type="hidden" name="user" value="<?php echo $user; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
	<div class="form-group">
    <input type="submit" name="regresar" value="Regresar a Men&uacute; Principal" class=" btn btn-primary btn-lg btn-block login-button" id="continuar" />
  </div>
</form>

</div>
</div>
</div>
</body>

</html>
