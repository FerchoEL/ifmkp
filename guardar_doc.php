<!DOCTYPE HTML PUBLIC "html">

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

          var documento= document.getElementsByName('documentos[]')

          for(i=0;i<documento.length;i++){
          //alert(parseInt(documento[i].value));
            switch (parseInt(documento[i].value)) {

            case 1:
              cer_FM.style.display   = "block";
              document.getElementById('img_cer_FM').required=true;
              break;
            case 2:
              cer_Nem.style.display  = "block";
              document.getElementById('img_cer_Nem').required=true;
              break;
            case 3:
              pol_seg.style.display  = "block";
              document.getElementById('img_pol_seg').required=true;
              break;
            case 4:
              Mtto.style.display     = "block";
              document.getElementById('img_Mtto').required=true;
              break;
            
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
require_once("dbcontroller.php");
$documentos = $_POST["documentos"] ?? [];
//recorremos el array 

for ($i=0;$i<count($documentos);$i++){ 
   echo " <input type='hidden' name='documentos[]' value='$documentos[$i]' />";
} 
  $tipo=$_POST['Tipo_unidad'];
  $t_placa=$_POST['Tipo_placa'];
  $placa=$_POST['placa'];
  $ID_unidad=$_POST['ID_Unidad'];
  $user=$_POST['user'];
  $ubicacion=$_POST['ubicacion'];
  $configuracion=$_POST['configuracion'];
  $exists=false;
  $col_vig_cer_FM='';
  $col_vig_pol_seg='';
  $col_vig_cer_Nem='';
  $col_vig_cer_Mtto='';
  $col_img_cer_FM='';
  $col_img_pol_seg='';
  $col_img_cer_Nem='';
  $col_img_cer_Mtto='';
  if (!$user || !$ubicacion)
  {
    ?>
      <script>
        window.location.href="http://kpcertification.com/verificacion/";
      </script>
    <?php
  }
  

  if (!empty($_POST['finalizar']) || !empty($_POST['nuevo']))
  {
   
    $vig_cer_FM=$_POST['vig_cer_FM'];
    $vig_pol_seg=$_POST['vig_pol_seg'];
    $vig_cer_Nem=$_POST['vig_cer_Nem'];
    $vig_Mtto=$_POST['vig_Mtto'];

    $qr=$_POST['qr'];
    
    /* $q_fecha="select NOW() as fecha";
        $r_fecha=$db_handle->runQuery($q_fecha);
        foreach ($r_fecha as $rfecha)
        {
          $fecha=$rfecha['fecha'];
        }
    */
    if(!$user || !$ubicacion)
    {
      ?>
        <script>
          window.alert('ERROR AL REGISTRAR LA UNIDAD, INTENTE DE NUEVO');
          window.location.href = 'http://kpcertification.com/verificacion/';
        </script>
      <?php
    }

     $_POST['ID_unidad'];
    
    $carpeta_placa = $_SERVER['DOCUMENT_ROOT'].'/fotos/'.$ID_unidad.'/';
      if (!file_exists($carpeta_placa)) {
            mkdir($carpeta_placa, 0777, true);
      }
        $db_handle = new DBController();
        $sql="select ID_unidad from Documentos_unidad where ID_unidad='$ID_unidad';";
        $r_existe=$db_handle->runQuery($sql);

        if (count($r_existe) === 1) {
          $exists = true;
        }
       
        require_once("uploadimg.php");
        require_once("resize.php");
                
        $nombre_img_cer_FM=$_FILES['img_cer_FM']['name']; 
        $nombre_temp_img_cer_FM=$_FILES['img_cer_FM']['tmp_name']; 
        $tipo_img_cer_FM=$_FILES['img_cer_FM']['type'];
        $tamano_img_cer_FM=$_FILES['img_cer_FM']['size'];
        $extension_img_cer_FM = pathinfo($nombre_img_cer_FM, PATHINFO_EXTENSION);
        $archivo_img_cer_FM='img_cer_FM';
        //var_dump($_FILES['img_cer_FM']);
        if(!empty($nombre_img_cer_FM)){
            
            $Up_img_cer_FM = new UploaderIMG();  
            $result=$Up_img_cer_FM ->upLoadImg($carpeta_placa,$nombre_img_cer_FM,$nombre_temp_img_cer_FM,$tamano_img_cer_FM,$archivo_img_cer_FM);
            $Re_img_cer_FM  = new Resizer();    
            $result=$Re_img_cer_FM ->resize_image($carpeta_placa,$archivo_img_cer_FM.'.'.$extension_img_cer_FM,$extension_img_cer_FM);
            if($exists){
              //update
              
               $img_cer_FM="'".$archivo_img_cer_FM.'.'.$extension_img_cer_FM."' ," ;
              
               $vig_cer_FM="'".$vig_cer_FM."'  ";
             
               $col_img_cer_FM=" `img_cer_FM` = ";
               $col_vig_cer_FM=" `vig_cer_FM` = ";
            }else{
              //insert
           
               $img_cer_FM="'".$archivo_img_cer_FM.'.'.$extension_img_cer_FM."' ," ;              
               $vig_cer_FM="'".$vig_cer_FM."'  ";               
               $col_img_cer_FM=" `img_cer_FM` , ";
               $col_vig_cer_FM=" `vig_cer_FM`  ";

            }
        }else{
          //No enviadatos, las variable se igualan a ´´ 

          $img_cer_FM='';
          $vig_cer_FM='';
          $col_img_cer_FM='';
          $col_vig_cer_FM='';
        }
        echo  "<hr>";  
                
        $nombre_img_pol_seg=$_FILES['img_pol_seg']['name']; 
        $nombre_temp_img_pol_seg=$_FILES['img_pol_seg']['tmp_name']; 
        $tipo_img_pol_seg=$_FILES['img_pol_seg']['type'];
        $tamano_img_pol_seg=$_FILES['img_pol_seg']['size'];
        $extension_img_pol_seg = pathinfo($nombre_img_pol_seg, PATHINFO_EXTENSION);
        $archivo_img_pol_seg='img_pol_seg';
        //var_dump($_FILES['img_pol_seg']);
        if(!empty($nombre_img_pol_seg)){
            
            $Up_img_pol_seg = new UploaderIMG();  
            $result=$Up_img_pol_seg ->upLoadImg($carpeta_placa,$nombre_img_pol_seg,$nombre_temp_img_pol_seg,$tamano_img_pol_seg,$archivo_img_pol_seg);
            $Re_img_pol_seg  = new Resizer();    
            $result=$Re_img_pol_seg ->resize_image($carpeta_placa,$archivo_img_pol_seg.'.'.$extension_img_pol_seg,$extension_img_pol_seg);
            if($exists){
              //update
              
               $img_pol_seg="'".$archivo_img_pol_seg.'.'.$extension_img_pol_seg."' ," ;
              
               $vig_pol_seg="'".$vig_pol_seg."'  ";              
               $col_img_pol_seg=" `img_pol_seg` = ";
               $col_vig_pol_seg=" `vig_pol_seg` = ";
            }else{
              //insert
               
               $img_pol_seg="'".$archivo_img_pol_seg.'.'.$extension_img_pol_seg."' ," ;
              
               $vig_pol_seg="'".$vig_pol_seg."'  ";              
               $col_img_pol_seg=" `img_pol_seg` , ";
               $col_vig_pol_seg=" `vig_pol_seg`  ";

            }
        }else{
          //No enviadatos, las variable se igualan a ´´ 

          $img_pol_seg='';
          $vig_pol_seg='';
          $col_img_pol_seg='';
          $col_vig_pol_seg='';
        }
        echo  "<hr>";   

        $nombre_img_cer_Nem=$_FILES['img_cer_Nem']['name']; 
        $nombre_temp_img_cer_Nem=$_FILES['img_cer_Nem']['tmp_name']; 
        $tipo_img_cer_Nem=$_FILES['img_cer_Nem']['type'];
        $tamano_img_cer_Nem=$_FILES['img_cer_Nem']['size'];
        $extension_img_cer_Nem = pathinfo($nombre_img_cer_Nem, PATHINFO_EXTENSION);
        $archivo_img_cer_Nem='img_cer_Nem';
        //var_dump($_FILES['img_cer_Nem']);
        if(!empty($nombre_img_cer_Nem)){
            
            $Up_img_cer_Nem = new UploaderIMG();  
            $result=$Up_img_cer_Nem ->upLoadImg($carpeta_placa,$nombre_img_cer_Nem,$nombre_temp_img_cer_Nem,$tamano_img_cer_Nem,$archivo_img_cer_Nem);
            
            $Re_img_cer_Nem  = new Resizer();    
            $result=$Re_img_cer_Nem ->resize_image($carpeta_placa,$archivo_img_cer_Nem.'.'.$extension_img_cer_Nem,$extension_img_cer_Nem);
            if($exists){
              //update
              
               $img_cer_Nem="'".$archivo_img_cer_Nem.'.'.$extension_img_cer_Nem."' ," ;
              
               $vig_cer_Nem="'".$vig_cer_Nem."'  ";              
               $col_img_cer_Nem=" `img_cer_Nem` = ";
               $col_vig_cer_Nem=" `vig_cer_Nem` = ";
            }else{
              //insert
              
               $img_cer_Nem="'".$archivo_img_cer_Nem.'.'.$extension_img_cer_Nem."' ," ;
              
               $vig_cer_Nem="'".$vig_cer_Nem."'  ";              
               $col_img_cer_Nem=" `img_cer_Nem` , ";
               $col_vig_cer_Nem=" `vig_cer_Nem`  ";

            }
        }else{
          //No enviadatos, las variable se igualan a ´´ 

          $img_cer_Nem='';
          $vig_cer_Nem='';
          $col_img_cer_Nem='';
          $col_vig_cer_Nem='';
        }
        echo  "<hr>";  

        $nombre_img_Mtto=$_FILES['img_Mtto']['name']; 
        $nombre_temp_img_Mtto=$_FILES['img_Mtto']['tmp_name']; 
        $tipo_img_Mtto=$_FILES['img_Mtto']['type'];
        $tamano_img_Mtto=$_FILES['img_Mtto']['size'];
        $extension_img_Mtto = pathinfo($nombre_img_Mtto, PATHINFO_EXTENSION);
        $archivo_img_Mtto='img_Mtto';
        //var_dump($_FILES['img_Mtto']);
        if(!empty($nombre_img_Mtto)){
            
            $Up_img_Mtto = new UploaderIMG();  
            $result=$Up_img_Mtto ->upLoadImg($carpeta_placa,$nombre_img_Mtto,$nombre_temp_img_Mtto,$tamano_img_Mtto,$archivo_img_Mtto);
            
            $Re_img_Mtto  = new Resizer();    
            $result=$Re_img_Mtto ->resize_image($carpeta_placa,$archivo_img_Mtto.'.'.$extension_img_Mtto,$extension_img_Mtto);
            if($exists){
              //update
              
              $img_Mtto="'".$archivo_img_Mtto.'.'.$extension_img_Mtto."' ," ;
              
               $vig_Mtto="'".$vig_Mtto."'  ";
              
               $col_img_Mtto=" `img_Mtto` = ";
               $col_vig_Mtto=" `vig_Mtto` = ";
            }else{
              //insert
              
               $img_Mtto="'".$archivo_img_Mtto.'.'.$extension_img_Mtto."' ," ;
              
               $vig_Mtto="'".$vig_Mtto."'  ";
              
               $col_img_Mtto=" `img_Mtto` , ";
               $col_vig_Mtto=" `vig_Mtto`  ";

            }
        }else{
          //No enviadatos, las variable se igualan a ´´ 

          $img_Mtto='';
          $vig_Mtto='';
          $col_img_Mtto='';
          $col_vig_Mtto='';
        }
       
        !empty($nombre_foto) ?         $foto1="'".$archivo_foto.'.'.$extension_foto."'" : $foto1=NULL;
        !empty($nombre_img_cer_FM) ?   $foto2="'".$archivo_img_cer_FM.'.'.$extension_img_cer_FM."'" : $foto2=NULL;
        !empty($nombre_img_pol_seg) ?  $foto3="'".$archivo_img_pol_seg.'.'.$extension_img_pol_seg."'" : $foto3=NULL;
        !empty($nombre_img_cer_Nem) ?  $foto4="'".$archivo_img_cer_Nem.'.'.$extension_img_cer_Nem."'" : $foto4=NULL;
           
    /* echo  $q_guardar_doc="INSERT INTO `Documentos_unidad` (`ID_doc`, `ID_unidad`, `foto_unidad`,`img_cer_FM`, `vig_cer_FM`, `img_pol_seg`, `vig_pol_seg`,
         `img_cer_Nem`,`vig_cer_Nem`, `img_Mtto`, `vig_Mtto`)  VALUES (NULL, '$num', $foto1,  $foto2, '$vig_cer_FM', $foto3, '$vig_pol_seg',
          $foto4, '$vig_cer_Nem',NULL,NULL);";*/

          $coma1 = ($col_img_cer_FM <> '' & $col_img_pol_seg <> '' ) ? ' , ' : '  ' ;
          $coma2 = (($col_img_pol_seg <> '' or $col_img_cer_FM <> '') and $col_img_cer_Nem <>'' ) ? ' , ' : '  ' ;
          $coma3 = (($col_img_pol_seg <> '' or $col_img_cer_FM <> '' or $col_img_cer_Nem <> '') && $col_img_Mtto <> '' ) ? ' , ' : '  ' ;

    if($exists){
              //update
             
              $sql_save="UPDATE Documentos_unidad
              SET $col_img_cer_FM $img_cer_FM $col_vig_cer_FM $vig_cer_FM
              $coma1
              $col_img_pol_seg  $img_pol_seg  $col_vig_pol_seg  $vig_pol_seg 
              $coma2
              $col_img_cer_Nem  $img_cer_Nem  $col_vig_cer_Nem  $vig_cer_Nem 
              $coma3
              $col_img_Mtto  $img_Mtto  $col_vig_Mtto  $vig_Mtto 
              WHERE ID_unidad = $ID_unidad ;";
            }else{
              //insert
              $sql_save="INSERT INTO Documentos_unidad 
              ( `ID_doc`, `ID_unidad`,`foto_unidad`, 
              $col_img_cer_FM $col_vig_cer_FM $coma1 
              $col_img_pol_seg $col_vig_pol_seg $coma2 
              $col_img_cer_Nem $col_vig_cer_Nem $coma3 
              $col_img_Mtto $col_vig_Mtto)
              VALUES (NULL, '$ID_unidad', NULL,
              $img_cer_FM $vig_cer_FM $coma1
              $img_pol_seg  $vig_pol_seg $coma2
              $img_cer_Nem  $vig_cer_Nem $coma3
              $img_Mtto $vig_Mtto 
              );"; 
            }    
            
          $result=$db_handle->runInsert($sql_save); 
            
            


      //  $id=$db_handle->runInsert($q_guardar_doc);  
       
  }
  
 if (!empty($_POST['finalizar']))
  {
    ?>
      <form action="menu.php" name="menu" id="menu" method="post">
      <input type="hidden" name="user" value="<?php echo $user; ?>" />
      <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
      <script>
        window.alert('Documentos cargados con exito');
        document.getElementById("menu").submit();
      </script>
      </form>
    <?php
  }
 
?>
  <div class="container">
    <div class="row main">
      <div class="main-login main-center">

          <form action="guardar_doc.php" name="guardar" method="post" enctype="multipart/form-data" >
                <input class="form-control" type="hidden" name="ID_Unidad" value="<?php echo $ID_unidad; ?>" />
                <input class="form-control" type="hidden" name="user" value="<?php echo $user; ?>" />
                <input class="form-control" type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
                <input class="form-control" type="hidden" name="tipo" id="tipo" value="<?php echo $tipo; ?>" />
                <input class="form-control" type="hidden" name="t_placa"  id="t_placa" value="<?php echo $t_placa; ?>" />                
                <input class="form-control" type="hidden" name="placa" value="<?php echo $placa ?>" />    
                <input class="form-control" type="hidden" name="permiso" id="permiso" value="<?php echo $_POST['Permiso']; ?>" />
                <input class="form-control" type="hidden" name="configuracion" value="<?php echo $configuracion; ?>" />            
                <?php
                foreach ($documentos as $documento) {
                ?>
                  <input class="form-control" type="hidden" name="documentos[]" value="<?php echo $documento; ?>" />
                <?php
                }
                ?>
                                    
                      <div class="form-group" align="center">
                        <h3> Subir documentos</h3>
                        <h4> (<?php echo $tipo; ?>)</h4>
                      </div>

                      <!---- Nuevo codigo ---->
                      <div class="form-group" id="cer_FM">
                        <label for="img_cer_FM" class="cols-sm-2 control-label">Certificado de condiciones fisico-mecánicas:
                        </label>
                        <span class="label label-warning">Imagen menor a 2 MB</span>
                        <div class="cols-sm-10 ">
                          <button name="boton_cer_FM" id="boton_cer_FM"
                            onclick="document.getElementById('img_cer_FM').click();document.getElementById('img_cer_FM').required = true;"
                            class="form-control btn btn-primary btn-lg btn-block login-button">
                            <i class="fa fa-camera"></i>Certificado de condiciones fisico-mecánica
                          </button>
                          <input type="file" id="img_cer_FM" name="img_cer_FM"
                            style="position:relative; z-index:-1 ;left: 0px; top: -15px;">
                        </div>
                        <label class="cols-sm-2 control-label" for="vig_cer_FM">Vigencia Certificado de condiciones
                          fisico-mecánica:</label>
                        <input type="date" id="vig_cer_FM" name="vig_cer_FM" class="form-control">
                      </div>
                      <!-- <div class="form-group">
                                          
                                        
                                    </div>
                                  
                                -->
                      <div class="form-group" id="pol_seg">
                        <label for="img_pol_seg" class="cols-sm-2 control-label">Póliza de seguros (Daños a terceros): </label>
                        <span class="label label-warning">Imagen menor a 2 MB</span>
                        <div class="cols-sm-10 ">
                          <button name="boton_pol_seg" id="boton_pol_seg"
                            onclick="document.getElementById('img_pol_seg').click();document.getElementById('img_pol_seg').required = true;"
                            class="form-control btn btn-primary btn-lg btn-block login-button">
                            <i class="fa fa-camera"></i>Póliza de seguros (Daños a terceros)
                          </button>
                          <input type="file" id="img_pol_seg" name="img_pol_seg"
                            style="position:relative; z-index:-1 ;left: 0px; top: -15px;">
                        </div>
                        <label class="cols-sm-2 control-label" for="vig_pol_seg">Vigencia póliza de seguros (Daños a
                          terceros):</label>
                        <input type="date" id="vig_pol_seg" name="vig_pol_seg" class="form-control">
                      </div>
                      <!--  <div class="form-group">
                                        
                                    
                                    </div>
                                    
                                -->
                      <div class="form-group" id="cer_Nem">
                        <label for="img_cer_Nem" class="cols-sm-2 control-label">Certificado no emisiones: </label>
                        <span class="label label-warning">Imagen menor a 2 MB</span>
                        <div class="cols-sm-10 ">
                          <button name="boton_cer_Nem" id="boton_cer_Nem"
                            onclick="document.getElementById('img_cer_Nem').click();document.getElementById('img_cer_Nem').required = true;"
                            class="form-control btn btn-primary btn-lg btn-block login-button">
                            <i class="fa fa-camera"></i>Certificado no emisiones
                          </button>
                          <input type="file" id="img_cer_Nem" name="img_cer_Nem"
                            style="position:relative; z-index:-1 ;left: 0px; top: -15px;">
                        </div>
                        <label class="cols-sm-2 control-label" for="vig_cer_Nem">Vigencia certificado no emisiones:</label>
                        <input type="date" id="vig_cer_Nem" name="vig_cer_Nem" class="form-control">
                      </div>
                      <!-- <div class="form-group">
                                        
                                    </div>
                                    
                                -->
                      <div class="form-group" id="Mtto">
                        <label for="img_Mtto" class="cols-sm-2 control-label">Certificado mantenimiento: </label>
                        <span class="label label-warning">Imagen menor a 2 MB</span>
                        <div class="cols-sm-10 ">
                          <button name="boton_Mtto" id="boton_Mtto"
                            onclick="document.getElementById('img_Mtto').click();document.getElementById('img_Mtto').required = true;"
                            class="form-control btn btn-primary btn-lg btn-block login-button">
                            <i class="fa fa-camera"></i>Certificado mantenimiento
                          </button>
                          <input type="file" id="img_Mtto" name="img_Mtto"
                            style="position:relative; z-index:-1 ;left: 0px; top: -15px;">
                        </div>
                        <label class="cols-sm-2 control-label" for="vig_Mtto">Vigencia certificado mantenimiento:</label>
                        <input type="date" id="vig_Mtto" name="vig_Mtto" class="form-control">
                      </div>
                      <!---  <div class="form-group">
                                        
                                    </div>
                                    
                    fin nuevo codigo---->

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
                        <input type="submit" name="finalizar" value="Subir archivos"
                          class=" btn btn-lg btn-block login-button botonGris"  />
                        
                      </div>
          </form>
          <form action="documentos.php" name="menu" method="post">
                        <input type="hidden" name="user" value="<?php echo $user; ?>" />
                        <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
                        <div align="center">
                          <input type="submit" name="regresar" value="Regresar"
                          class=" btn btn-lg btn-block login-button botonGris" />
                        </div>
          </form>

          <form action="menu.php" name="menu" method="post">
                        <input type="hidden" name="user" value="<?php echo $user; ?>" />
                        <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
                        <div align="center">
                          <input type="submit" name="regresar" value="Regresar a Men&uacute; Principal"
                            class=" btn btn-primary btn-lg btn-block login-button" id="continuar" />
                        </div>
          </form>
      </div>
    </div>
  </div>

</body>

</html>
