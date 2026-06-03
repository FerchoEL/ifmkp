<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>

<head>

<script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
<script type="text/javascript">

function numbersonly(e){
    var unicode=dress
    }
}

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

function selectTramo(val) {
$("#search-box").val(val);
$("#suggesstion-box").hide();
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
<?
  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $action="modificacion.php";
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
      $action="mod_caracteristicas.php";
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



//echo "transportista = $ID_transportista";
?>
<div class="container">
    <div class="row main">
		<div class="main-login main-center">  
     		<div class="form-group ">
					  <h3>MODIFICACIÓN</h3>
			</div>

<form action="<?php echo $action; ?>" id="tipo" name="tipo" method="post">
  <input type="hidden" name="ID_transportista" value="<?php echo $ID_transportista; ?>" />
  <input type="hidden" name="user" value="<?php echo $user; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
<input type="hidden" name="id_unidad" value="<?php echo $id_unidad; ?>" />
<input type="hidden" name="num_marca" value="<?php echo $num_marca; ?>" />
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
    <td width="25%" align="right"  valign="middle">
      Tipo de Unidad:
    </td>
    <td width="75%" align="left"  valign="middle">
    <?php
      if ($tipo!="Tractocamion")
      {
        ?>
          <input class="form-control"  type="text" name="tipo" value="<?php echo $tipo; ?>" size="30" readonly/>
        <?php
      }
      else
      {
        ?>
          <select  class="form-control" name="tipo" size="1">
            <option value="107" selected>Tractocamion</option>
            <option value="108">Unitario Plataforma</option>
            <option value="110">Unitario Tolva</option>
            <option value="111">Unitario Volteo</option>
            <option value="109">Unitario Tanque</option>
          </select>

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
  <tr>
     <td width="25%" align="right"  valign="middle">
       N&uacute;mero de Ejes:
     </td>
     <td width="75%" align="left" valign="middle">
       <select  class="form-control" name="eje" size="1" value="<?php echo $eje; ?>" <?php echo $encontrado; echo $hab;  ?> onchange="getElementById(document.modificado).value='1';" required>
         <option value="">Seleccione una opci&oacute;n...</option>
         <option value="2" <?php if($eje=="2") echo "selected"; ?> >2</option>
         <option value="3" <?php if($eje=="3") echo "selected"; ?> >3</option>
       </select>
       <input type="hidden" name="modificado" id="modificado" value="" />
     </td>
  </tr>
 
  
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