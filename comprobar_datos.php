<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>

<head>

<script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
<script type="text/javascript">


</script>
<script>
function getConcepto(val) {
    $.ajax({
    type: "POST",
    url: "get_concepto.php",
    data:'id_tramo='+val,
    success: function(data){
        $("#concepto-list").html(data);
    }
    });
}

function getComponente(val) {
    $.ajax({
    type: "POST",
    url: "get_componente.php",
    data:'id_tramo='+val,
    success: function(data){
        $("#componente-list").html(data);
    }
    });

}
function eje_Remolque(val){
  var valor=val;
   var sel1 = document.getElementById('eje1');
   var sel4 = document.getElementById('eje4');
  if (valor==2 ) {
    sel1.selectedIndex=0;
    sel4.selectedIndex=0;
   // document.getElementById("eje").disabled = false;
    document.getElementById('eje1').style.visibility="collapse";
    document.getElementById('eje2').style.visibility="visible";
    document.getElementById('eje3').style.visibility="visible";
    document.getElementById('eje4').style.visibility="collapse";

    //document.getElementById('eje_dir').required = false;
    document.getElementById('eje_arr1').required = true;
    document.getElementById('eje_arr2').required = true;
    document.getElementById('eje_arr3').required = false;
    
   // onchange="getElementById('modificado').value='1';" 
    
  }
  if (valor==3 ) {
    sel1.selectedIndex=0;
    //document.getElementById("eje").disabled = false;
    document.getElementById('eje1').style.visibility="collapse";
    document.getElementById('eje2').style.visibility="visible";
    document.getElementById('eje3').style.visibility="visible";
    document.getElementById('eje4').style.visibility="visible";

    //document.getElementById('eje_dir').required = false;
    document.getElementById('eje_arr1').required = true;
    document.getElementById('eje_arr2').required = true;
    document.getElementById('eje_arr3').required = true;
    
  }
}
</script>

<title>Tipo de Unidad a Registrar</title>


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
  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $action="comprobar_datos.php";
  $encontrado=" disabled ";
  if($_GET['idsap'])
  {
    $idsap=$_GET['idsap'];
    $user=$_POST['user'];
    $ubicacion=$_POST['ubicacion'];
    $q_transportista="Select UPPER(nombre) as nombre, ID_transportista from Transportista where idsap='$idsap';";
    $r_transportista=$db_handle->runQuery($q_transportista);
    $hab="";
    $busca=1;
    foreach ($r_transportista as $r1)
    {
      $ID_transportista=$r1['ID_transportista'];
      $nom_transp=$r1['nombre'];
    }
  }
  else
  {
    $ID_transportista=$_POST['ID_transportista'];
    $q_transportista="Select UPPER (nombre) as nombre from Transportista where ID_transportista='$ID_transportista';";
    $r_transportista=$db_handle->runQuery($q_transportista);
    foreach ($r_transportista as $r1)
    {
      $nom_transp=$r1['nombre'];
    }

    $serie=$_POST['serie'];
    $placa=$_POST['placa'];
    $user=$_POST['user'];
    $ubicacion=$_POST['ubicacion'];
    if($_POST['serie']&&!$_POST['placa'])
    {
      $q_serie="select * from Unidad where serie='$serie'";
    }
    if($_POST['placa']&&!$_POST['serie'])
    {
      $q_serie="select * from Unidad where placa='$placa'";
    }
    $r_serie=$db_handle->runQuery($q_serie);

    $encontrado="";
    if($r_serie)
    {
      $found=1;
      $action="comp_caracteristicas.php";
      $busca=0;
      $encontrado="";

      foreach($r_serie as $uni)
      {
        $tipo=$uni['tipo'];
        $q_marca="select * from Marca where ID_marca='".$uni['marca']."'";
        $r_marca=$db_handle->runQuery($q_marca);
        foreach ($r_marca as $rmarca)
        {
          $marca=$rmarca['marca'];
        }
//        $marca=$uni['marca'];
        $q_propietario="select * from Transportista where idsap='".$uni['idsap']."'";
        $r_propietario=$db_handle->runQuery($q_propietario);
        foreach ($r_propietario as $rpropietario)
        {
          $propietario=$rpropietario['nombre'];
          $ID_transportista=$rpropietario['ID_transportista'];
        }
        $num_marca=$uni['marca'];
        $modelo=$uni['modelo'];
        $placa=$uni['placa'];
        $t_placa=$uni['t_placa'];
        $eje=$uni['eje'];
        $serie=$uni['serie'];
        $o_serie=$uni['o_serie'];
        $o_placa=$uni['o_placa'];
        $id_unidad=$uni['ID_unidad'];
        $placa_tracto=$uni['placa_tracto'];
        $eje_dir=$uni['eje_dir'];
       $eje_arr1=$uni['eje_arr1'];
        $eje_arr2=$uni['eje_arr2'];
        $eje_arr3=$uni['eje_arr3'];
        $conf_unidad=$uni['configuracion'];
        $bcn=$uni['bcn'];
        $fspl=$uni['fspl'];
        $sbg=$uni['sbg'];
      }
    }
    else
    {
       ?>
        <script>
          window.alert('Unidad No Encontrada');
        </script>
      <?php
      // $action="mod_caracteristicas.php";
       $busca=1;
       $encontrado=" disabled ";
    }

  }

$q_sujecion="select * from Sis_sujecion";    
$r_sujecion=$db_handle->runQuery($q_sujecion);

  $q_fspl="SELECT * from ComponentesVolteo WHERE clave = 'fspl'";    
  $r_fspl=$db_handle->runQuery($q_fspl);

  $q_sbg="SELECT * from ComponentesVolteo WHERE clave = 'sbg'";    
  $r_sbg=$db_handle->runQuery($q_sbg);

//echo "transportista = $ID_transportista";
$tipo_config;

if ($conf_unidad == "Torton"){$tipo_config = "Torton";}

if ($conf_unidad == "Rabon"){$tipo_config = "Rabon";}
?>
<div class="container">
    <div class="row main">
		<div class="main-login main-center">  
     		<div class="form-group ">
					  <h3>COMPROBACIÓN DE DATOS</h3>
			</div>

<form action="<?php echo $action; ?>" id="tipo" name="tipo" method="post">
  <input type="hidden" name="ID_transportista" value="<?php echo $ID_transportista; ?>" />
  <input type="hidden" name="user" value="<?php echo $user; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
<input type="hidden" name="id_unidad" value="<?php echo $id_unidad; ?>" />
<input type="hidden" name="num_marca" value="<?php echo $num_marca; ?>" />
<input type="hidden" name="placa_tracto" value="<?php echo $placa_tracto; ?>" />
<input type="hidden" name="tipooo" value="<?php echo $tipo; ?>" />

  <table width="70%" border="0" align="center"  class="table table-condensed" >
    <tr>
     <td width="25%" align="right" valign="middle">
       Matr&iacute;cula (F&iacute;sica):
     </td>
     <td width="75%" align="left" valign="middle">

       <input  style="border-color: rgb(255, 15, 15);
    box-shadow: 0 1px 1px rgba(255, 103, 23, 0.075)inset, 0 0 8px rgba(255,15,15,0.6);
    outline: 0 none;" class="form-control" id="placa" type="text" name="placa" value="<?php echo $placa; ?>" size="8" placeholder="Matr&iacute;cula" onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase(); <?php if ($busca){?> document.getElementById('tipo').submit(); <?php } ?>" <?php ?> required>
     </td>
    </tr>
    <tr>
     <td width="25%" align="right" valign="middle">
         Origen de la Matr&iacute;cula:
     </td>
     <td width="75%" align="left" valign="middle">
         <input  class="form-control" type="text" name="o_placa" value="<?php echo $o_placa; ?>" size="<?php echo (strlen($o_placa)); ?>" readonly>
     </td>
  </tr>
  <tr>
     <td width="25%" align="right" valign="middle">
         Serie del chas&iacute;s:
     </td>
     <td width="75%" align="left" valign="middle">
         <input  class="form-control" type="text" name="serie" value="<?php echo $serie; ?>" size="20" placeholder="N&uacute;mero de Serie" readonly/>
     </td>
    </tr>
    <tr>
     <td width="25%" align="right" valign="middle">
         Origen de la Serie:
     </td>
     <td width="75%" align="left" valign="middle">
         <input  class="form-control" type="text" name="o_serie" value="<?php echo $o_serie; ?>" size="30" readonly>
     </td>
  </tr>
  <tr>
     <td width="25%" align="right" valign="middle">
         Propietario:
     </td>
     <td width="70%" align="left" valign="middle">
       <input  class="form-control" type="text" name="propietario" size="<?php echo (strlen($propietario)); ?>" value="<?php echo $propietario; ?>"  readonly>
     </td>
  </tr>
   <tr>
     <td width="25%" align="right" valign="middle">
         Configuración:
     </td>
     <td width="70%" align="left" valign="middle">
       <input  class="form-control" type="text" name="conf_unidad" size="<?php echo (strlen($conf_unidad)); ?>" value="<?php echo $conf_unidad; ?>"  readonly>
     </td>
  </tr>
  <tr>
    <td width="25%" align="right"  valign="middle">
      Tipo de Unidad:
    </td>
    <td width="75%" align="left"  valign="middle">
    <?php

      if(preg_match('/Remolque/', $tipo))
      {$tipo_config="Remolque";
        ?>
		 <select  class="form-control" name="tipo" size="1">
            <option value="103"  <?php if(preg_match('/Plataforma/', $tipo))  echo "selected"; ?>>Remolque Plataforma</option>
            <option value="104" <?php if(preg_match('/Tanque/', $tipo))  echo "selected"; ?> >Remolque Tanque</option>
            <option value="105" <?php if(preg_match('/Tolva/', $tipo))  echo "selected"; ?>>Remolque Tolva</option>
            <option value="106" <?php if(preg_match('/Volteo/', $tipo))  echo "selected"; ?>>Remolque Volteo</option>
            <option value="112" <?php if(preg_match('/Movil/', $tipo))  echo "selected"; ?>>Remolque Movil</option>
          </select>


        <?php
      }
      if(preg_match('/Unitario/', $tipo))
       {
        ?>
      <select  class="form-control" name="tipo" size="1">
           
            <option value="108" <?php if(preg_match('/Plataforma/', $tipo))  echo "selected"; ?>>Unitario Plataforma</option>
            <option value="110" <?php if(preg_match('/Tolva/', $tipo))  echo "selected"; ?>>Unitario Tolva</option>
            <option value="111" <?php if(preg_match('/Volteo/', $tipo))  echo "selected"; ?>>Unitario Volteo</option>
            <option value="109" <?php if(preg_match('/Tanque/', $tipo))  echo "selected"; ?>>Unitario Tanque</option>
          </select>

        <?php
       }

       if($tipo=="Convertidor")
       {$tipo_config="Convertidor";
        ?>
         <select  class="form-control" name="tipo" size="1">
            <option value="102" <?php  if($tipo=="Convertidor") echo "selected"; ?>>Convertidor</option>
            
          </select>

        <?php
       }
       
        if($tipo=="Tractocamion")
       {$tipo_config="Tractocamion";
        ?>
         <select  class="form-control" name="tipo" size="1">
             <option value="107" <?php if(preg_match('/Tractocamion/', $tipo)) echo "selected"; ?>>Tractocamion</option>
            
          </select>

        <?php
       }
        if($tipo=="Camioneta")
       {$tipo_config="Camioneta";
        ?>
         <select  class="form-control" name="tipo" size="1">
            <option value="101" <?php  if($tipo=="Camioneta") echo "selected"; ?>>Camioneta</option>
            
          </select>

        <?php
       }
      if($tipo<>"Camioneta" and $tipo<>"Convertidor" and  preg_match('/Unitario/', $tipo)==false and $tipo<>"Tractocamion" and preg_match('/Remolque/', $tipo)==false)
       {
     
      	?>
        <input class="form-control"  type="text" name="tipo"  size="30" readonly/>
      <?php
      }
    ?>
    </td>
  </tr>
  <tr>
     <td width="25%" align="right"  valign="middle">
       Marca:
     </td>
     <td width="75%" align="left" valign="middle">
       <input  class="form-control" type="text" name="marca" value="<?php echo $marca; ?>" size="<?php echo (strlen($marca)); ?>" readonly>
     </td>
  </tr>
  <tr>
     <td width="25%" align="right"  valign="middle">
       A&ntilde;o Modelo:
     </td>
     <td width="75%" align="left" valign="middle">
       <input  class="form-control" id="modelo" type="number" name="modelo" value="<?php echo $modelo; ?>" size="4" min="1960" max ="2019" readonly/>
     </td>
  </tr>
  
  <tr>
     <td width="25%" align="right" valign="middle">
       Tipo de Placa:
     </td>
     <td width="75%" align="left" colspan="2" valign="middle">
       <input  class="form-control" type="text" name="t_placa" value="<?php echo $t_placa; ?>" size="<?php echo (strlen($t_placa)); ?>" readonly>
     </td>
  </tr>

  <?php 
  if($tipo_config=="Remolque" and $eje=="2") {
    $e1='style="visibility: collapse;"';
    $e2='style="visibility: visible;"';
    $e3='style="visibility: visible;"';
    $e4='style="visibility: collapse;"';
  }
  if($tipo_config=="Remolque" and $eje=="3") {
    $e1='style="visibility: collapse;"';
    $e2='style="visibility: visible;"';
    $e3='style="visibility: visible;"';
    $e4='style="visibility: visible;"';
  }
  if($tipo_config=="Tractocamion" || $tipo_config=="Torton" ) {
    $e1='style="visibility: visible;"';
    $e2='style="visibility: visible;"';
    $e3='style="visibility: visible;"';
    $e4='style="visibility: collapse;"';
  }
  if($tipo_config=="Convertidor" ) {
    $e1='style="visibility: collapse;"';
    $e2='style="visibility: visible;"';
    $e3='style="visibility: visible;"';
    $e4='style="visibility: collapse;"';
  }
  if($tipo_config=="Camioneta" ||$tipo_config=="Rabon") {
    $e1='style="visibility: visible;"';
    $e2='style="visibility: visible;"';
    $e3='style="visibility: collapse;"';
    $e4='style="visibility: collapse;"';
  }

  ?>
  <tr>
     <td width="25%" align="right"  valign="middle">
       N&uacute;mero de Ejes:
     </td>
     <td width="75%" align="left" valign="middle">
       <select  class="form-control" name="eje" size="1" value="<?php echo $eje; ?>" <?php echo $encontrado; echo $hab; if ($tipo_config=="Remolque"){echo 'onChange="eje_Remolque(this.value);"';} ?>  required>
         <option value="">Seleccione una opci&oacute;n...</option>
         <option value="2" <?php if($eje=="2") echo "selected"; ?> >2</option>
         <option value="3" <?php if($eje=="3") echo "selected"; ?> >3</option>
       </select>
       <input type="hidden" name="modificado" id="modificado" value="" />
     </td>
  </tr>
  <tr id="eje1" <?php echo $e1 ?>>
     <td width="30%" align="right"  valign="middle">
       Tipo de sistema de sujeciòn Eje direccional:
     </td>
     <td width="70%" align="left"  valign="middle">
       <select class="form-control" name="eje_dir" size="1" value="<?php echo $eje_dir; ?>" <?php echo $encontrado; echo $hab;  ?> >
         <option value="">Seleccione una opci&oacute;n...</option>
<?php  foreach($r_sujecion as $eje_sujecion)
      { ?>
       
         <option value=<?php echo $eje_sujecion['ID_sis_sujecion'] ?> <?php if($eje_dir==$eje_sujecion['ID_sis_sujecion']) echo "selected"; ?> ><?php echo $eje_sujecion['sis_sujecion'] ?></option>
         
<?php  }?>
       </select>
     </td>
  </tr>
  <tr id="eje2" <?php echo $e2 ?>>
     <td width="30%" align="right"  valign="middle">
      Tipo de sistema de sujeciòn Eje arrastre ó carga 1:
     </td>
     <td width="70%" align="left"  valign="middle">
       <select class="form-control" name="eje_arr1" size="1" value="<?php echo $eje_arr1; ?>" <?php echo $encontrado; echo $hab;  ?> >
         <option value="">Seleccione una opci&oacute;n...</option>
<?php  foreach($r_sujecion as $eje_sujecion)
      { ?>
         <option value=<?php echo $eje_sujecion['ID_sis_sujecion'] ?> <?php if($eje_arr1==$eje_sujecion['ID_sis_sujecion']) echo "selected"; ?> ><?php echo $eje_sujecion['sis_sujecion'] ?></option>
         
<?php  }?>
       </select>
     </td>
  </tr>
  <tr id="eje3" <?php echo $e3 ?>>
     <td width="30%" align="right"  valign="middle">
      Tipo de sistema de sujeciòn Eje arrastre ó carga 2:
     </td>
     <td width="70%" align="left"  valign="middle">
       <select class="form-control" name="eje_arr2" size="1" value="<?php echo $eje_arr2; ?>" <?php echo $encontrado; echo $hab;  ?> >
         <option value="">Seleccione una opci&oacute;n...</option>
<?php  foreach($r_sujecion as $eje_sujecion)
      { ?>
         <option value=<?php echo $eje_sujecion['ID_sis_sujecion'] ?> <?php if($eje_arr2==$eje_sujecion['ID_sis_sujecion']) echo "selected"; ?> ><?php echo $eje_sujecion['sis_sujecion'] ?></option>
         
<?php  }?>
       </select>
     </td>
  </tr>
  <tr id="eje4" <?php echo $e4 ?>>
     <td width="30%" align="right"  valign="middle">
       Tipo de sistema de sujeciòn Eje arrastre ó carga 3:
     </td>
     <td width="70%" align="left"  valign="middle">
       <select class="form-control" name="eje_arr3" size="1" value="<?php echo $eje_arr3; ?>" <?php echo $encontrado; echo $hab;  ?> >
         <option value="">Seleccione una opci&oacute;n...</option>
<?php  foreach($r_sujecion as $eje_sujecion)
      { ?>
         <option value=<?php echo $eje_sujecion['ID_sis_sujecion'] ?> <?php if($eje_arr3==$eje_sujecion['ID_sis_sujecion']) echo "selected"; ?> ><?php echo $eje_sujecion['sis_sujecion'] ?></option>
         
<?php  }?>
       </select>
     </td>
  </tr> 


<?php
  if (preg_match('/Volteo/', $tipo))
    {
    ?>
    
    <tr id="tr_bcn" >
    <td width="30%" align="right" valign="middle">
    Batea cónica
    </td>
    <td width="70%" align="left" valign="middle" >
      <select class="form-control" name="bcn" id="bcn" >
        <option value='NO' <?php if($bcn=='NO') echo "selected"; ?>>NO</option>
        <option value='SI' <?php if($bcn=='SI') echo "selected"; ?>>SI</option>
      </select>
    </td>
  </tr>

  <tr id="tr_fspl" >
     <td width="30%" align="right"  valign="middle">
        Flecha soporte de pistón de levante     </td>
     <td width="70%" align="left"  valign="middle">
       <select class="form-control" name="fspl" id="fspl" size="1" value="<?php echo $fspl; ?>" <?php echo $encontrado; echo $hab;  ?> >
         <option value="">Seleccione una opci&oacute;n...</option>
<?php  foreach($r_fspl as $fspl_a)
      { ?>
         <option value=<?php echo $fspl_a['IdComVol'] ?> <?php if($fspl==$fspl_a['IdComVol']) echo "selected"; ?> ><?php echo $fspl_a['campo'] ?></option>
         
<?php  }?>
       </select>
     </td>
  </tr>

  <tr id="tr_sbg" >
     <td width="30%" align="right"  valign="middle">
      Sistema de bisagra de góndola     </td>
     <td width="70%" align="left"  valign="middle">
       <select class="form-control" name="sbg" id="sbg" size="1" value="<?php echo $sbg; ?>" <?php echo $encontrado; echo $hab;  ?> >
         <option value="">Seleccione una opci&oacute;n...</option>
<?php  foreach($r_sbg as $sbg_a)
      { ?>
         <option value=<?php echo $sbg_a['IdComVol'] ?> <?php if($sbg==$sbg_a['IdComVol']) echo "selected"; ?> ><?php echo $sbg_a['campo'] ?></option>
         
<?php  }?>
       </select>
     </td>
  </tr>



    <?php 
	}
	?>
  
  </table>
   <div class="form-group ">
   <input type="submit" name="continuar" value="Guardar y Continuar" id="continuar" <?php echo $encontrado; echo $hab;  ?>   class="btn btn-primary btn-lg btn-block login-button"/>
 </div>
</form>



<form action="menu.php" name="menu" method="post">
  <input type="hidden" name="user" value="<?php echo $user; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
  <div class="form-group ">
    <input type="submit" name="regresar" value="Regresar a Men&uacute; Principal"  class="btn btn-primary btn-lg btn-block login-button" id="continuar"  />
  </div>
</form>
		</div>
	</div>
</div>
</body>

</html>