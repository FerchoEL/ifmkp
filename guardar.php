<!DOCTYPE HTML>

<html>

<head>
<title>Guardar Componente</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie-edge">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <link rel="stylesheet" href="estilo.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.27.0/moment.min.js"></script>
  <!-- Website Font style -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
  <link rel="stylesheet" href="../style.css">
  <!-- Google Fonts -->
  <link href='https://fonts.googleapis.com/css?family=Passion+One' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Oxygen' rel='stylesheet' type='text/css'>
  <script>    
    function activa() {
      document.getElementById(tag).hidden = false;
      document.getElementById(tag2).required = true;
      document.getElementById(tag3).style.backgroundColor = color;
    }

    function IdentificarUnidadesFederales(){

      let tipo_motor = document.getElementById("tipo").value;
      let t_placa = document.getElementById("t_placa").value;
      let permiso = document.getElementById("permiso").value;
      let cer_FM = document.getElementById("cer_FM");
      let pol_seg =document.getElementById("pol_seg");
      let cer_Nem = document.getElementById("cer_Nem");
      let Mtto =document.getElementById("Mtto");
      cer_FM.style.display  = "none";
      pol_seg.style.display = "none";
      cer_Nem.style.display = "none";
      Mtto.style.display    = "none";

      if (tipo_motor.match('Unitario') || tipo_motor == 'Tractocamion' || tipo_motor == 'Camioneta') { 
          // contains illegal characters 
          if ( t_placa == 'Federal' || permiso == 'SI') {          
            Mtto.style.display     = "block";
            cer_FM.style.display   = "block";
            pol_seg.style.display  = "block";
            cer_Nem.style.display  = "block";
          }
          else{
            Mtto.style.display  = "block";
            pol_seg.style.display = "block";
            
          }
      } 
      moment().local('es');
      let hoy = moment().format('YYYY-MM-DD');
          
      let max_fecha_Mtto = moment().add(3,'M').format('YYYY-MM-DD');
      let max_fecha_cer_Nem = moment().add(6,'M').format('YYYY-MM-DD');
      let max_fecha = moment().add(12,'M').format('YYYY-MM-DD');
      document.getElementById("vig_cer_FM").max = max_fecha;
      document.getElementById("vig_pol_seg").max = max_fecha;
      document.getElementById("vig_cer_Nem").max = max_fecha_cer_Nem;
      document.getElementById("vig_Mtto").max = max_fecha_Mtto;
      document.getElementById("vig_cer_FM").min = hoy ;
      document.getElementById("vig_pol_seg").min = hoy ;
      document.getElementById("vig_cer_Nem").min = hoy ;
      document.getElementById("vig_Mtto").min = hoy ;
      

    }
  </script>
</head>
<body bgcolor="#FFFFFF" onload="IdentificarUnidadesFederales();">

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

  if($_POST['finalizar']||$_POST['nuevo'])
  {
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
    $eje=$_POST['eje'];
    $eje_dir=$_POST['eje_dir'];
    $eje_arr1=$_POST['eje_arr1'];
    $eje_arr2=$_POST['eje_arr2'];
    $eje_arr3=$_POST['eje_arr3'];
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
    $mod_tipo=$_POST['mod_tipo'];
    $mod_motor=$_POST['mod_motor'];
    $mod_freno=$_POST['mod_freno'];
    $mod_suspension=$_POST['mod_suspension'];
    $mod_eje=$_POST['mod_eje'];
    $vig_cer_FM=$_POST['vig_cer_FM'];
    $vig_pol_seg=$_POST['vig_pol_seg'];
    $vig_cer_Nem=$_POST['vig_cer_Nem'];
    $vig_Mtto=$_POST['vig_Mtto'];
    $bcn=$_POST['bcn'];
    $fspl=$_POST['fspl'];
    $sbg=$_POST['sbg']; 

    if ($mod_tipo=="SI" || $mod_motor=="SI" || $mod_freno=="SI" || $mod_suspension=="SI" || $mod_eje=="SI") $modificado=1;
    else $modificado=0;
    $qr=$_POST['qr'];
    $fotografia=$_POST['fotografia'];
    $q_fecha="select NOW() as fecha";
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

    
    $fspl = (empty($_POST['fspl'])) ? 0 : $_POST['fspl'];
    $sbg = (empty($_POST['sbg'])) ? 0 : $_POST['sbg'];
    $q_guardar="INSERT INTO Unidad (fecha, idsap, usuario, ubicacion, configuracion, placa_tracto,
          tipo, serie, o_serie, marca, modelo, placa, o_placa, t_placa, entidad, eje,
          permiso, motor, hp, torque, traccion, capacidad, abs, suspension, alto, ancho, 
          largo, peso, auxiliar, cadena, t_convertidor, camara, regulador, cinta, modificado,
          mod_tipo, mod_motor, mod_freno, mod_suspension, mod_eje, qr, fotografia,activo,eje_dir,
          eje_arr1,eje_arr2,eje_arr3 ,bcn,fspl,sbg) 
       VALUES ('$fecha', '$idsap', '$user', '$ubicacion', '$configuracion', '$placa_tracto',
          '$tipo', '$serie', '$o_serie', '$marca', '$modelo', '$placa', '$o_placa', '$t_placa', '$entidad', '$eje',
          '$permiso', '$motor', '$hp', '$torque', '$traccion', '$capacidad', '$abs', '$suspension', '$alto', '$ancho',
          '$largo', '$peso', '$auxiliar', '$cadena', '$t_convertidor', '$camara', '$regulador', '$cinta', '$modificado', 
          '$mod_tipo', '$mod_motor', '$mod_freno', '$mod_suspension', '$mod_eje', '$qr', '$fotografia', '1','$eje_dir',
          '$eje_arr1','$eje_arr2','$eje_arr3' ,'$bcn',$fspl,$sbg);";



    $id=$db_handle->runInsert($q_guardar);
    $q_id="SELECT LAST_INSERT_ID();";
    $r_id=$db_handle->runQuery($q_id);
    foreach ($r_id as $rid)
    {
      $sid=$rid['LAST_INSERTED_ID()'];
    }
    $msg="Unidad registrada con exito. Folio: ".implode("','",$rid);
    
    $num=implode("','",$rid);
    
    
    
      $carpeta_placa = $_SERVER['DOCUMENT_ROOT'].'/fotos/'.$num.'/';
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


        $nombre_img_cer_FM=$_FILES['img_cer_FM']['name']; 
        $nombre_temp_img_cer_FM=$_FILES['img_cer_FM']['tmp_name']; 
        $tipo_img_cer_FM=$_FILES['img_cer_FM']['type'];
        $tamano_img_cer_FM=$_FILES['img_cer_FM']['size'];
        $extension_img_cer_FM = pathinfo($nombre_img_cer_FM, PATHINFO_EXTENSION);
        $archivo_img_cer_FM='img_cer_FM';
        //var_dump($_FILES['img_cer_FM']);
        if(!empty($nombre_img_cer_FM)){
            
            $Up_img_cer_FM = new UploaderIMG();  
            echo  $result=$Up_img_cer_FM ->upLoadImg($carpeta_placa,$nombre_img_cer_FM,$nombre_temp_img_cer_FM,$tamano_img_cer_FM,$archivo_img_cer_FM);
            $Re_img_cer_FM  = new Resizer();    
            echo   $result=$Re_img_cer_FM ->resize_image($carpeta_placa,$archivo_img_cer_FM.'.'.$extension_img_cer_FM,$extension_img_cer_FM);
        }
        echo  "<br>";  
        echo  "<hr>";  
        echo  "<br>"; 
        
        $nombre_img_pol_seg=$_FILES['img_pol_seg']['name']; 
        $nombre_temp_img_pol_seg=$_FILES['img_pol_seg']['tmp_name']; 
        $tipo_img_pol_seg=$_FILES['img_pol_seg']['type'];
        $tamano_img_pol_seg=$_FILES['img_pol_seg']['size'];
        $extension_img_pol_seg = pathinfo($nombre_img_pol_seg, PATHINFO_EXTENSION);
        $archivo_img_pol_seg='img_pol_seg';
        //var_dump($_FILES['img_pol_seg']);
        if(!empty($nombre_img_pol_seg)){
            
            $Up_img_pol_seg = new UploaderIMG();  
            echo  $result=$Up_img_pol_seg ->upLoadImg($carpeta_placa,$nombre_img_pol_seg,$nombre_temp_img_pol_seg,$tamano_img_pol_seg,$archivo_img_pol_seg);
            $Re_img_pol_seg  = new Resizer();    
            echo   $result=$Re_img_pol_seg ->resize_image($carpeta_placa,$archivo_img_pol_seg.'.'.$extension_img_pol_seg,$extension_img_pol_seg);
        }
        echo  "<br>";  
        echo  "<hr>";  
        echo  "<br>";   

        $nombre_img_cer_Nem=$_FILES['img_cer_Nem']['name']; 
        $nombre_temp_img_cer_Nem=$_FILES['img_cer_Nem']['tmp_name']; 
        $tipo_img_cer_Nem=$_FILES['img_cer_Nem']['type'];
        $tamano_img_cer_Nem=$_FILES['img_cer_Nem']['size'];
        $extension_img_cer_Nem = pathinfo($nombre_img_cer_Nem, PATHINFO_EXTENSION);
        $archivo_img_cer_Nem='img_cer_Nem';
        //var_dump($_FILES['img_cer_Nem']);
        if(!empty($nombre_img_cer_Nem)){
            
            $Up_img_cer_Nem = new UploaderIMG();  
            echo  $result=$Up_img_cer_Nem ->upLoadImg($carpeta_placa,$nombre_img_cer_Nem,$nombre_temp_img_cer_Nem,$tamano_img_cer_Nem,$archivo_img_cer_Nem);
            
            $Re_img_cer_Nem  = new Resizer();    
            echo   $result=$Re_img_cer_Nem ->resize_image($carpeta_placa,$archivo_img_cer_Nem.'.'.$extension_img_cer_Nem,$extension_img_cer_Nem);
        }
        echo  "<br>";  
        echo  "<hr>";  
        echo  "<br>";  

        $nombre_img_Mtto=$_FILES['img_Mtto']['name']; 
        $nombre_temp_img_Mtto=$_FILES['img_Mtto']['tmp_name']; 
        $tipo_img_Mtto=$_FILES['img_Mtto']['type'];
        $tamano_img_Mtto=$_FILES['img_Mtto']['size'];
        $extension_img_Mtto = pathinfo($nombre_img_Mtto, PATHINFO_EXTENSION);
        $archivo_img_Mtto='img_Mtto';
        //var_dump($_FILES['img_Mtto']);
        if(!empty($nombre_img_Mtto)){
            
            $Up_img_Mtto = new UploaderIMG();  
            echo  $result=$Up_img_Mtto ->upLoadImg($carpeta_placa,$nombre_img_Mtto,$nombre_temp_img_Mtto,$tamano_img_Mtto,$archivo_img_Mtto);
            
            $Re_img_Mtto  = new Resizer();    
            echo   $result=$Re_img_Mtto ->resize_image($carpeta_placa,$archivo_img_Mtto.'.'.$extension_img_Mtto,$extension_img_Mtto);
        }
        echo  "<br>";  
        echo  "<hr>";  
        echo  "<br>";  
        !empty($nombre_foto) ?         $foto1="'".$archivo_foto.'.'.$extension_foto."'" : $foto1='NULL';
        !empty($nombre_img_cer_FM) ?   $foto2="'".$archivo_img_cer_FM.'.'.$extension_img_cer_FM."'" : $foto2='NULL';
        !empty($nombre_img_pol_seg) ?  $foto3="'".$archivo_img_pol_seg.'.'.$extension_img_pol_seg."'" : $foto3='NULL';
        !empty($nombre_img_cer_Nem) ?  $foto4="'".$archivo_img_cer_Nem.'.'.$extension_img_cer_Nem."'" : $foto4='NULL';
        !empty($nombre_img_Mtto) ?     $foto5="'".$archivo_img_Mtto.'.'.$extension_img_Mtto."'" : $foto5='NULL';
        !empty($vig_cer_FM) ? $vig_cer_FM="'$vig_cer_FM'" : $vig_cer_FM='NULL';
        !empty($vig_cer_Nem) ? $vig_cer_Nem="'$vig_cer_Nem'" : $vig_cer_Nem='NULL';


         $q_guardar_doc="INSERT INTO `Documentos_unidad` (`ID_doc`, `ID_unidad`, `foto_unidad`,`img_cer_FM`, `vig_cer_FM`, `img_pol_seg`, `vig_pol_seg`,
         `img_cer_Nem`,`vig_cer_Nem`, `img_Mtto`, `vig_Mtto`)  
         VALUES (NULL, '$num',$foto1,
         $foto2,$vig_cer_FM,
         $foto3,'$vig_pol_seg',
         $foto4,$vig_cer_Nem,
         $foto5,'$vig_Mtto');";
         
         

        echo $id=$db_handle->runInsert($q_guardar_doc);  

       /*  if($user=="verificentrohuauchinango@yahoo.com.mx"){

          echo $q_guardar;
          echo "<hr>";
          var_dump($r_id);
          echo "<hr>";
          echo $q_guardar_doc;
          echo "<hr>";
          var_dump($id);
          echo "<hr>";
          die();
        } */
       
  }
  
  if($_POST['finalizar'])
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
  if($_POST['nuevo'])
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

  <form action="guardar.php" name="guardar" method="post" enctype="multipart/form-data" >
  <input type="hidden" name="idsap" value="<?php echo $idsap; ?>" />
  <input type="hidden" name="user" value="<?php echo $user; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
  <input type="hidden"   name="tipo" id="tipo" value="<?php echo $tipo; ?>" />
  <input type="hidden" name="t_placa"  id="t_placa" value="<?php echo $t_placa; ?>" />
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
  <input type="hidden" name="permiso" id="permiso" value="<?php echo $_POST['permiso']; ?>" />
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
  <input type="hidden" name="bcn" value="<?php echo $_POST['bcn'];?>" />
  <input type="hidden" name="fspl" value="<?php echo $_POST['fspl']; ?>" />
  <input type="hidden" name="sbg" value="<?php echo $_POST['sbg']; ?>" />
 
  
  
<div class="container">
    <div class="row main">
		<div class="main-login main-center">  
     		<div class="form-group"  align="center">
					  <h3> Finalizar Registro del Componente</h3> <h4> (<?php echo $tipo; ?>)</h4>
			</div>
  
        <div class="form-group">
            <label for="foto_comp" class="cols-sm-2 control-label">Fotografia del componente:</label>
                  <div class="cols-sm-10 ">	
                    <button name="boton" id="continuar"  onclick="document.getElementById('foto').click();document.getElementById('foto').required = true;"  class="form-control btn btn-primary btn-lg btn-block login-button">
                        <i class="fa fa-camera"></i> Foto del componente</button><input type="file" id="foto" name="foto" required style="position:relative; z-index:-1 ;left: 0px; top: -15px;" >
                  </div>
        </div>
        <!---- Nuevo codigo ---->
                        <div class="form-group" id="cer_FM">
                          <div class="row">
                            <div class="col-lg-6">
                            <label for="img_cer_FM" class="cols-sm-2 control-label">Certificado de condiciones fisico-mecánicas: </label>
                              <div class="cols-sm-10 ">	
                                  <button name="boton_cer_FM" id="boton_cer_FM"  onclick="document.getElementById('img_cer_FM').click();"  class="form-control btn btn-primary btn-lg btn-block login-button">
                                      <i class="fa fa-camera"></i>Certificado de condiciones FM
                                  </button>
                                  <input type="file" id="img_cer_FM" name="img_cer_FM" style="position:relative; z-index:-1 ;left: 0px; top: -15px;">
                              </div>
                            </div>
                            <div class="col-lg-6">
                              <label  class="cols-sm-2 control-label" for="vig_cer_FM">Vigencia Certificado de condiciones fisico-mecánica:</label>
                              <input type="date" id="vig_cer_FM" name="vig_cer_FM"   class="form-control">
                            </div>
                          </div>
                        </div>
                        <!-- <div class="form-group">
                               
                            
                        </div>
                      
                    -->      
                        <div class="form-group" id="pol_seg">
                          <div class="row">
                              <div class="col-lg-6">
                                <label for="img_pol_seg" class="cols-sm-2 control-label">Póliza de seguros (Daños a terceros): </label>
                                <div class="cols-sm-10 ">	
                                    <button name="boton_pol_seg" id="boton_pol_seg"  onclick="document.getElementById('img_pol_seg').click();"  class="form-control btn btn-primary btn-lg btn-block login-button">
                                        <i class="fa fa-camera"></i>Póliza de seguros
                                    </button>
                                    <input type="file" id="img_pol_seg" name="img_pol_seg"  style="position:relative; z-index:-1 ;left: 0px; top: -15px;">
                                </div>
                              </div>
                              <div class="col-lg-6">
                                <label  class="control-label" for="vig_pol_seg">Vigencia póliza de seguros (Daños a terceros):</label>
                                <input type="date" id="vig_pol_seg" name="vig_pol_seg"   class="form-control">
                              </div>
                          </div>
                        </div>
                       <!--  <div class="form-group">
                            
                        
                        </div>
                        
                    -->    
                        <div class="form-group" id="cer_Nem">
                          <div class="row">
                              <div class="col-lg-6">
                                <label for="img_cer_Nem" class="cols-sm-2 control-label">Certificado no emisiones:  </label>
                                <div class="cols-sm-10 ">	
                                    <button name="boton_cer_Nem" id="boton_cer_Nem"  onclick="document.getElementById('img_cer_Nem').click();"  class="form-control btn btn-primary btn-lg btn-block login-button">
                                        <i class="fa fa-camera"></i>Certificado no emisiones
                                    </button>
                                    <input type="file" id="img_cer_Nem" name="img_cer_Nem" style="position:relative; z-index:-1 ;left: 0px; top: -15px;">
                                </div>
                              </div>
                              <div class="col-lg-6">
                                <label  class="cols-sm-2 control-label" for="vig_cer_Nem">Vigencia certificado no emisiones:</label>
                                <input type="date" id="vig_cer_Nem" name="vig_cer_Nem"   class="form-control">
                              </div>
                          </div>
                        </div> 
                        <div class="form-group" id="Mtto">
                          <div class="row">
                            <div class="col-lg-6">
                              <label for="img_Mtto" class="cols-sm-2 control-label">Rutinas de mantenimiento:  </label>
                              <div class="cols-sm-10 ">	
                                  <button name="boton_Mtto" id="boton_Mtto"  onclick="document.getElementById('img_Mtto').click();"  class="form-control btn btn-primary btn-lg btn-block login-button">
                                      <i class="fa fa-camera"></i>Rutinas de mantenimiento
                                  </button>
                                  <input type="file" id="img_Mtto" name="img_Mtto"  style="position:relative; z-index:-1 ;left: 0px; top: -15px;">
                              </div>
                            </div>
                            <div class="col-lg-6">
                              <label  class="cols-sm-2 control-label" for="vig_Mtto">Vigencia rutinas de mantenimiento:</label>
                              <input type="date" id="vig_Mtto" name="vig_Mtto"   class="form-control">
                            </div>
                          </div>
                        </div>
                       
                        
                        
        <!---  fin nuevo codigo---->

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
                          
                      </div>

            <div align="center">
              <input type="submit" name="finalizar" value="Guardar y Finalizar" class=" btn btn-primary btn-lg btn-block login-button" id="continuar" />
              <input type="submit" name="nuevo" value="Guardar y agregar otro componente" class=" btn btn-primary btn-lg btn-block login-button" id="continuar"/>
            </div>
            </form>
  <form action="menu.php" name="menu" method="post">
  <input type="hidden" name="user" value="<?php echo $user; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
  <div align="center">
    <input type="submit" name="regresar" value="Regresar a Men&uacute; Principal" class=" btn btn-primary btn-lg btn-block login-button" id="continuar"/>
  </div>
</form>
</div>
</div>
</div>

</body>

</html>
