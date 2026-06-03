<!DOCTYPE HTML >

<html>

<head>

<script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
<script type="text/javascript">

function numbersonly(e){
    var unicode=e.charCode? e.charCode : e.keyCode
    if (unicode!=8){ //if the key isn't the backspace key (which we should allow)
        if (unicode<48||unicode>57) //if not a number
            return false //disable key press
    }
}

</script>
<script>
function getConcepto(val) {
	var valor=val;
	 var sel = document.getElementById('eje');
	 var sel1 = document.getElementById('eje1');
	 var sel4 = document.getElementById('eje4');
	if (valor=="107") {
		sel.selectedIndex=2;
		sel4.selectedIndex=0;
		document.getElementById('eje1').style.visibility="visible";
		document.getElementById('eje2').style.visibility="visible";
		document.getElementById('eje3').style.visibility="visible";
		document.getElementById('eje4').style.visibility="collapse";

    document.getElementById('eje_dir').required =true;
    document.getElementById('eje_arr1').required =true;
    document.getElementById('eje_arr2').required =true;
    document.getElementById('eje_arr3').required =false;
		
		//document.getElementById("eje").disabled = true;

	}
	if (valor=="102") {
		sel.selectedIndex=1;
		sel1.selectedIndex=0;
		sel4.selectedIndex=0;
		document.getElementById('eje1').style.visibility="collapse";
		document.getElementById('eje2').style.visibility="visible";
		document.getElementById('eje3').style.visibility="visible";
		document.getElementById('eje4').style.visibility="collapse"; 
		//document.getElementById("eje").disabled = true;
    document.getElementById('eje_dir').required =false;
    document.getElementById('eje_arr1').required =true;
    document.getElementById('eje_arr2').required =true;
    document.getElementById('eje_arr3').required =false;

		
		
	}
	if (valor=="103" || valor=="104" || valor=="105" || valor=="106" || valor=="112" ) {
		sel.selectedIndex=0;
		sel1.selectedIndex=0;
		document.getElementById('eje1').style.visibility="collapse";
		document.getElementById('eje2').style.visibility="visible";
		document.getElementById('eje3').style.visibility="visible";
		document.getElementById('eje4').style.visibility="visible";
		
		document.getElementById("eje").disabled = false;

    document.getElementById('eje_dir').required = true ;
    document.getElementById('eje_arr1').required = true ;
    document.getElementById('eje_arr2').required = true ;
    document.getElementById('eje_arr3').required = true ;
	}

  if(valor=="106" ||valor=="111"){
    document.getElementById('tr_bcn').style.visibility="visible";
    document.getElementById('tr_fspl').style.visibility="visible";
    document.getElementById('tr_sbg').style.visibility="visible";
  }else{
    document.getElementById('tr_bcn').style.visibility="collapse";
    document.getElementById('tr_fspl').style.visibility="collapse";
    document.getElementById('tr_sbg').style.visibility="collapse";

  }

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
	var valor=val;
	var sel = document.getElementById('eje');
	var sel3 = document.getElementById('eje3');
	var sel4 = document.getElementById('eje4');
	if (valor=="Camioneta" || valor=="Rabon") {
		sel.selectedIndex=1;
		sel3.selectedIndex=0;
		sel4.selectedIndex=0;
		document.getElementById('eje1').style.visibility="visible";
		document.getElementById('eje2').style.visibility="visible";
		document.getElementById('eje3').style.visibility="collapse";
		document.getElementById('eje4').style.visibility="collapse";
		//document.getElementById("eje").disabled = true;
		document.getElementById('eje_dir').required = true;
    document.getElementById('eje_arr1').required = true;
    document.getElementById('eje_arr2').required = false;
    document.getElementById('eje_arr3').required = false;
		
	}
	if (valor=="Torton") {
		sel.selectedIndex=2;
		sel4.selectedIndex=0;
		document.getElementById('eje1').style.visibility="visible";
		document.getElementById('eje2').style.visibility="visible";
		document.getElementById('eje3').style.visibility="visible";
		document.getElementById('eje4').style.visibility="collapse";
		//document.getElementById("eje").disabled = true;
    document.getElementById('eje_dir').required = true;
    document.getElementById('eje_arr1').required = true;
    document.getElementById('eje_arr2').required = true;
    document.getElementById('eje_arr3').required = false;
		
		
	}
	
    $.ajax({
    type: "POST",
    url: "get_componente.php",
    data:'id_tramo='+val,
    success: function(data){
        $("#componente-list").html(data);
    }
    });

    
}

function selectTramo(val) {
$("#search-box").val(val);
$("#suggesstion-box").hide();
}

function eje_Remolque(val){
	var valor=val;
	 var sel1 = document.getElementById('eje1');
	 var sel4 = document.getElementById('eje4');
	if (valor==2 ) {
		sel1.selectedIndex=0;
		sel4.selectedIndex=0;
		document.getElementById("eje").disabled = false;
		document.getElementById('eje1').style.visibility="collapse";
		document.getElementById('eje2').style.visibility="visible";
		document.getElementById('eje3').style.visibility="visible";
		document.getElementById('eje4').style.visibility="collapse";

    document.getElementById('eje_dir').required = false;
    document.getElementById('eje_arr1').required = true;
    document.getElementById('eje_arr2').required = true;
    document.getElementById('eje_arr3').required = false;
		
		
	}
	if (valor==3 ) {
		sel1.selectedIndex=0;
		document.getElementById("eje").disabled = false;
		document.getElementById('eje1').style.visibility="collapse";
		document.getElementById('eje2').style.visibility="visible";
		document.getElementById('eje3').style.visibility="visible";
		document.getElementById('eje4').style.visibility="visible";

    document.getElementById('eje_dir').required = false;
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
		<!-- <link rel="stylesheet" href="../style.css">
		 Google Fonts -->
		<link href='https://fonts.googleapis.com/css?family=Passion+One' rel='stylesheet' type='text/css'>
		<link href='https://fonts.googleapis.com/css?family=Oxygen' rel='stylesheet' type='text/css'>
</head>

<body bgcolor="#FFFFFF">
<?php
  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $action="tipo.php";

  // ===== INICIALIZACIÓN SEGURA DE VARIABLES =====
$serie       = '';
$placa       = '';
$modelo      = '';
$encontrado  = '';
$hab         = '';
$busca       = 0;

$o_serie     = '';
$o_placa     = '';
$t_placa     = '';
$eje         = '';

$tipo        = '';
$marca       = '';

$eje_dir     = 0;
$eje_arr1    = 0;
$eje_arr2    = 0;
$eje_arr3    = 0;

$bcn         = 0;
$fspl        = 0;
$sbg         = 0;
  if(isset($_GET['idsap']) && $_GET['idsap'])
  {
    $idsap=$_GET['idsap'];
    $user=$_GET['user'];
    $ubicacion=$_GET['ubicacion'];
    $q_serie = '';
    if (!$user || !$ubicacion)
    {
    ?>
      <script>
        window.location.href="http://kpcertification.com/verificacion/";
      </script>
    <?php
    }
    $q_transportista="Select UPPER(nombre) as nombre, ID_transportista from Transportista where idsap='$idsap';";
    $r_transportista=$db_handle->runQuery($q_transportista);
    $hab=" disabled ";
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
    if (!$user || !$ubicacion)
    {
    ?>
      <script>
        window.location.href="http://kpcertification.com/verificacion/";
      </script>
    <?php
    }
    if($_POST['serie']&&!$_POST['placa'])
    {
      $q_serie="select * from Unidad where serie='$serie'";
    }
    if($_POST['placa']&&!$_POST['serie'])
    {
      $q_serie="select * from Unidad where placa='$placa'";
    }
   

    $r_serie = null;

    if(!empty($q_serie)){
        $r_serie = $db_handle->runQuery($q_serie);
    }


    $encontrado="";
    if($r_serie)
    {
      $found=1;
      ?>
        <script>
          window.alert('Unidad ya Existente en la Base de Datos');
        </script>
      <?php
      $busca=1;
      $encontrado=" disabled ";
      foreach($r_serie as $uni)
      {
        $tipo=$uni['tipo'];
        $marca=$uni['marca'];
        $modelo=$uni['modelo'];
        $placa=$uni['placa'];
        $t_placa=$uni['t_placa'];
        $eje=$uni['eje'];
        $serie=$uni['serie'];
        $o_serie=$uni['o_serie'];
        $o_placa=$uni['o_placa'];
        $eje_dir=$uni['eje_dir'];
       $eje_arr1=$uni['eje_arr1'];
        $eje_arr2=$uni['eje_arr2'];
        $eje_arr3=$uni['eje_arr3'];
        $bcn=$uni['bcn'];
        $fspl=$uni['fspl'];
        $sbg=$uni['sbg'];
      }
    }
    else
    {
       $action="caracteristicas.php";
       $busca=0;
    }

  }

	$q_sujecion="select * from Sis_sujecion";    
  $r_sujecion=$db_handle->runQuery($q_sujecion);

  $q_fspl="SELECT * from ComponentesVolteo WHERE clave = 'fspl'";    
  $r_fspl=$db_handle->runQuery($q_fspl);

  $q_sbg="SELECT * from ComponentesVolteo WHERE clave = 'sbg'";    
  $r_sbg=$db_handle->runQuery($q_sbg);

//echo "transportista = $ID_transportista";
?>

<form action="<?php echo $action; ?>" id="tipo" name="tipo" method="post">
   <input type="hidden" name="ID_transportista" value="<?php echo $ID_transportista; ?>" />
  <input type="hidden" name="user" value="<?php echo $user; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
  
  <div class="container">
    <div class="row main">
		<div class="main-login main-center">  
     		<div class="form-group ">
					  <h3>TIPO DE UNIDAD</h3>
			</div>
  
     <br>
  <?php echo "Transportista: ".$nom_transp; ?>
  <?php
    $eje_dir = isset($_POST['eje_dir']) ? (int)$_POST['eje_dir'] : 0; // default 0    
    $eje_arr1 = isset($_POST['eje_arr1']) ? (int)$_POST['eje_arr1'] : 0;
    $eje_arr2 = isset($_POST['eje_arr2']) ? (int)$_POST['eje_arr2'] : 0;
    $eje_arr3 = isset($_POST['eje_arr3']) ? (int)$_POST['eje_arr3'] : 0;
    $bcn      = isset($_POST['bcn'])      ? (int)$_POST['bcn']      : 0;
    $fspl     = isset($_POST['fspl'])     ? (int)$_POST['fspl']     : 0;
    $sbg      = isset($_POST['sbg'])      ? (int)$_POST['sbg']      : 0; 
    // $serie = isset($serie) ? $serie : ($_POST['serie'] ?? '');
    //echo $busca = isset($busca) ? $busca : ($_POST['busca'] ?? 0); // 0/false por defecto
    //$encontrado = isset($encontrado) ? $encontrado : '';
    //$hab        = isset($hab) ? $hab : '';
    


?>
  	
  
  <table width="70%" border="0" align="center"  class="table table-condensed" >
  <tr>
     <td width="30%" align="right" valign="middle">
         Serie del chas&iacute;s:
     </td>
     <td width="70%" align="left" valign="middle">
         <input type="text" class="form-control" name="serie" value="<?php echo $serie; ?>" size="17" maxlength="17" placeholder="N&uacute;mero de Serie" onkeypress="return (event.charCode >= 48 && event.charCode <= 57)||(event.charCode >= 65 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)||(event.charCode== 124)" onchange="this.value=this.value.toUpperCase();<?php if ($busca){?> document.getElementById('tipo').submit(); <?php } ?>" required/>
     </td>
     
 </tr>
 <tr>
     <td width="30%" align="right" valign="middle">
         Origen de la Serie:
     </td>
     <td width="70%" align="left" valign="middle">
         <select class="form-control" name="o_serie" size="1" <?php echo $encontrado; echo $hab; ?> required >
           <option value="">Seleccione una opci&oacute;n...</option>
           <option value="Chasis" <?php if($o_serie=="Chasis") echo "selected"; ?> >Chasis</option>
           <option value="TDC" <?php if($o_serie=="TDC") echo "selected"; ?> >TDC</option>
           <option value="Factura" <?php if($o_serie=="Factura") echo "selected"; ?> >Factura</option>
           <option value="Chasis/Factura" <?php if($o_serie=="Chasis/Factura") echo "selected"; ?> >Chasis/Factura</option>
           <option value="Chasis/TDC" <?php if($o_serie=="Chasis/TDC") echo "selected"; ?> >Chasis/TDC</option>
           <option value="No Localizado" <?php if($o_serie=="No Localizado") echo "selected"; ?> >No Localizado</option>
         </select>
     </td>
  </tr>
  <tr>
    <td width="30%" align="right"  valign="middle">
      Tipo de Configuracion:
    </td>
    <td width="70%" align="left" valign="middle">
      <select class="form-control" name="configuracion" size="1" <?php echo $encontrado; echo $hab;  ?> onChange="getComponente(this.value);" required>
        <option value="">Seleccione Configuracion...</option>
        <option value="Camioneta">Camioneta</option>
        <option value="Rabon">Rabon</option>
        <option value="Torton">Torton</option>
        <option value="Trailer">Trailer</option>
        <option value="Full">Full</option>
      </select>
    </td>
  </tr>
  <tr>
     <td width="30%" align="right" valign="middle">
         Tipo de Componente:
     </td>
     <td width="70%" align="left"  valign="middle">
     <select class="form-control" name="tipo" <?php echo $encontrado; echo $hab;  ?> id="componente-list" size="1" class="demoInputBox" onChange="getConcepto(this.value);" required>
       <option value="">Seleccione una opci&oacute;n...</option>
     </select>
     </td>
  </tr>
  <tr>
     <td width="30%" align="right"  valign="middle">
       Marca:
     </td>
     <td width="70%" align="left"  valign="middle">
       <select class="form-control" name="marca" id="concepto-list" <?php echo $encontrado; echo $hab;  ?> size="1" required>
         <option value="">Seleccione una opci&oacute;n...</option>
       </select>
     </td>
  </tr>
  <tr>
     <td width="30%" align="right"  valign="middle">
       A&ntilde;o Modelo:
     </td>
     <td width="70%" align="left" valign="middle">
       <input class="form-control" id="modelo" type="number" name="modelo" value="<?php echo $modelo; ?>" size="4" min="1960" max ="2029" value onfocus="if (this.value<1960) this.value=1995;" placeholder="A&ntilde;o" <?php echo $encontrado; echo $hab; ?> required />
     </td>
  </tr>
  <tr>
     <td width="30%" align="right" valign="middle">
       Matr&iacute;cula (F&iacute;sica):
     </td>
     <td width="70%" align="left" valign="middle">
       <input class="form-control" id="placa" type="text" name="placa" value="<?php echo $placa; ?>" size="7" maxlength="8" placeholder="Matr&iacute;cula" onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase(); <?php if ($busca){?> document.getElementById('tipo').submit(); <?php } ?>" <?php ?> required>
     </td>
 </tr>
 <tr>
     <td width="30%" align="right" valign="middle">
         Origen de la Matr&iacute;cula:
     </td>
     <td width="70%" align="left" valign="middle">
         <select class="form-control" name="o_placa" size="1" <?php echo $encontrado; echo $hab;  ?> required>
           <option value="">Seleccione una opci&oacute;n...</option>
           <option value="Placa Fisica" <?php if($o_placa=="Placa Fisica") echo "selected"; ?> >Placa F&iacute;sica</option>
           <option value="TDC" <?php if($o_placa=="TDC") echo "selected"; ?> >TDC</option>
           <option value="Placa Fisica/TDC" <?php if($o_placa=="Placa Fisica/TDC") echo "selected"; ?> >Placa F&iacute;sica/TDC</option>
           <option value="No Localizado" <?php if($o_serie=="No Localizado") echo "selected"; ?> >No Localizado</option>
         </select>
     </td>
  </tr>
  <tr>
     <td width="30%" align="right"  valign="middle">
       Tipo de Placa:
     </td>
     <td width="70%" align="left"  valign="middle">
       <select class="form-control" name="t_placa" size="1" value="<?php echo $t_placa; ?>" <?php echo $encontrado; echo $hab;  ?> required>
         <option value="">Seleccione una opci&oacute;n...</option>
         <option value="Estatal" <?php if($t_placa=="Estatal") echo "selected"; ?> >Estatal</option>
         <option value="Federal" <?php if($t_placa=="Federal") echo "selected"; ?> >Federal</option>
         <option value="N/A" <?php if($t_placa=="N/A") echo "selected"; ?> >N/A</option>
       </select>
     </td>
  </tr>
  <tr>
     <td width="30%" align="right"  valign="middle">
       N&uacute;mero de Ejes:
     </td>
     <td width="70%" align="left"  valign="middle">
       <select class="form-control" name="eje"  id="eje" size="1" value="<?php echo $eje; ?>" <?php echo $encontrado; echo $hab;  ?> required onChange="eje_Remolque(this.value);">
         <option value="">Seleccione una opci&oacute;n...</option>
         <option value="2" <?php if($eje=="2") echo "selected"; ?> >2</option>
         <option value="3" <?php if($eje=="3") echo "selected"; ?> >3</option>
       </select>
     </td>
  </tr>

  <tr id="eje1" <?php if($eje_dir==0) echo 'style="visibility: collapse;"'?>>
     <td width="30%" align="right"  valign="middle">
       Tipo de sistema de sujeciòn Eje direccional:
     </td>
     <td width="70%" align="left"  valign="middle">
       <select class="form-control" name="eje_dir" id="eje_dir" size="1" value="<?php echo $eje_dir; ?>" <?php echo $encontrado; echo $hab;  ?> >
       	 <option value="">Seleccione una opci&oacute;n...</option>
<?php  foreach($r_sujecion as $eje_sujecion)
      { ?>
       
         <option value=<?php echo $eje_sujecion['ID_sis_sujecion'] ?> <?php if($eje_dir==$eje_sujecion['ID_sis_sujecion']) echo "selected"; ?> ><?php echo $eje_sujecion['sis_sujecion'] ?></option>
         
<?php  }?>
       </select>
     </td>
  </tr>
  <tr id="eje2" <?php if($eje_arr1==0) echo 'style="visibility: collapse;"'?>>
     <td width="30%" align="right"  valign="middle">
       Tipo de sistema de sujeciòn Eje arrastre ó carga 1:
     </td>
     <td width="70%" align="left"  valign="middle">
       <select class="form-control" name="eje_arr1"   id="eje_arr1" size="1" value="<?php echo $eje_arr1; ?>" <?php echo $encontrado; echo $hab;  ?> >
         <option value="">Seleccione una opci&oacute;n...</option>
<?php  foreach($r_sujecion as $eje_sujecion)
      { ?>
         <option value=<?php echo $eje_sujecion['ID_sis_sujecion'] ?> <?php if($eje_arr1==$eje_sujecion['ID_sis_sujecion']) echo "selected"; ?> ><?php echo $eje_sujecion['sis_sujecion'] ?></option>
         
<?php  }?>
       </select>
     </td>
  </tr>
  <tr id="eje3" <?php if($eje_arr2==0) echo 'style="visibility: collapse;"'?>>
     <td width="30%" align="right"  valign="middle">
       Tipo de sistema de sujeciòn Eje arrastre ó carga 2:
     </td>
     <td width="70%" align="left"  valign="middle">
       <select class="form-control" name="eje_arr2" id="eje_arr2"  size="1" value="<?php echo $eje_arr2; ?>" <?php echo $encontrado; echo $hab;  ?> >
         <option value="">Seleccione una opci&oacute;n...</option>
<?php  foreach($r_sujecion as $eje_sujecion)
      { ?>
         <option value=<?php echo $eje_sujecion['ID_sis_sujecion'] ?> <?php if($eje_arr2==$eje_sujecion['ID_sis_sujecion']) echo "selected"; ?> ><?php echo $eje_sujecion['sis_sujecion'] ?></option>
         
<?php  }?>
       </select>
     </td>
  </tr>
  <tr id="eje4" <?php if($eje_arr3==0) echo 'style="visibility: collapse;"'?>>
     <td width="30%" align="right"  valign="middle">
       Tipo de sistema de sujeciòn Eje arrastre ó carga 3:
     </td>
     <td width="70%" align="left"  valign="middle">
       <select class="form-control" name="eje_arr3" id="eje_arr3" size="1" value="<?php echo $eje_arr3; ?>" <?php echo $encontrado; echo $hab;  ?> >
         <option value="">Seleccione una opci&oacute;n...</option>
<?php  foreach($r_sujecion as $eje_sujecion)
      { ?>
         <option value=<?php echo $eje_sujecion['ID_sis_sujecion'] ?> <?php if($eje_arr3==$eje_sujecion['ID_sis_sujecion']) echo "selected"; ?> ><?php echo $eje_sujecion['sis_sujecion'] ?></option>
         
<?php  }?>
       </select>
     </td>
  </tr>
  <tr>
    <td width="30%" align="right" valign="middle">
      Es unidad Modificada?
    </td>
    <td width="70%" align="left" valign="middle" >
      <select class="form-control" name="modificado" size="1">
        <option value='0'>NO</option>
        <option value='1'>SI</option>
      </select>
    </td>
  </tr>

  <tr id="tr_bcn" <?php if($bcn==NULL) echo 'style="visibility: collapse;"'?>>
    <td width="30%" align="right" valign="middle">
    Batea cónica
    </td>
    <td width="70%" align="left" valign="middle" >
      <select class="form-control" name="bcn" id="bcn" >
        <option value='NO'>NO</option>
        <option value='SI'>SI</option>
      </select>
    </td>
  </tr>

  <tr id="tr_fspl" <?php if($fspl==0) echo 'style="visibility: collapse;"'?>>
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

  <tr id="tr_sbg" <?php if($sbg==0) echo 'style="visibility: collapse;"'?>>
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
  
       
  
  </table>
   <div class="form-group ">
  <input type="submit" id="continuar"  name="continuar" value="Guardar y Continuar" <?php echo $encontrado; echo $hab;  ?>  class="btn btn-primary btn-lg btn-block login-button" />
    </div> 
  
  
  
  
  
  
  
</form>

<form action="menu.php" name="menu" method="post">
  <input type="hidden" name="user" value="<?php echo $user; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />

      
      
        <div class="form-group ">
       <input type="submit" name="regresar" value="Regresar a Menu Principal" id="continuar"  class="btn btn-primary btn-lg btn-block login-button" />
  </div>
   
</form>



</div>
</div>
</div>
</body>

</html>