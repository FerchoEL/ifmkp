<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>

<head>
<title>Registro de Unidad Nueva</title>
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

error_reporting(0);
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
  if($_POST['idsap'])
  {
    $user=$_POST['user'];
    $ubicacion=$_POST['ubicacion'];
    require_once("dbcontroller.php");
    $found=0;
    $db_handle = new DBController();
    $idsap=$_POST['idsap'];
    if (is_numeric($idsap))
    {
      $q_transportista="Select UPPER(nombre) as nombre, correo, telefono, idsap from Transportista where idsap like '%$idsap%' order by nombre;";
    }
    else
    {
      $q_transportista="Select UPPER(nombre) as nombre, correo, telefono, idsap from Transportista where nombre like '%$idsap%' order by nombre;";
    }
    $r_transportista=$db_handle->runQuery($q_transportista);
    foreach ($r_transportista as $r1)
    {
      $nombre=$r1['nombre'];
      $correo=$r1['correo'];
      $telefono=$r1['telefono'];
      $found=1;
    }
  }
?>
<form name="registro" method="post" id="registro" action="registro.php">
    <div class="container">
   <div class="row main">
		<div class="main-login main-center">  
		<div class="form-group ">
					  <h2>BUSCAR TRANSPORTISTA:</h2>
					 
			</div>
			<input type="hidden" name="user" value="<?php echo $user; ?>" />
<input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
        
        	<div class="form-group">
				<label for="conf_unidad" class="cols-sm-2 control-label"> Transportista:</label>
				<div class="cols-sm-10">
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-search"></i></span>
						    <input id="idsap" type="text" name="idsap" size="30" autocomplete="off" placeholder="B&uacute;squeda de Transportista" <?php if($found) echo " value='$idsap' "; ?> onchange="document.getElementById('registro').submit();"  class="form-control" />
					</div>
				</div>
			</div>


</form>

<form action="menu.php" name="menu" method="post">
  <input type="hidden" name="user" value="<?php echo $user=$_POST['user']; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion=$_POST['ubicacion']; ?>" />
   
  <div class="form-group ">
       <input type="submit" name="regresar" value="Regresar a Menu Principal" id="continuar"  class="btn btn-primary btn-lg btn-block login-button" />
  </div>
</form>

		</div>
	</div>
</div>



<!--
<?php
  if($found)
  {
  $url="tipo.php?idsap=$idsap&user=$user&ubicacion=$ubicacion";
  ?>
   <tr>
     <td width="100%" align="center" colspan="2">
     <a href="<?php echo $url ?>"><b>Continuar</b></a><br><br>
     </td>
   </tr>
  <?php
  }
?>
-->
</table>
</form>


<?php 
if($r_transportista){ ?>

<table border="1" align="center" style="max-width: 850px;" class="table table-hover"  bdcolor="FFFFFF" >
<tr>
   <td align="center" bgcolor="#DEDEDE">
     <b>Nombre del Transportista</b>
   </td>
   <td align="center" bgcolor="#DEDEDE">
     <b>ID SAP</b>
   </td>
   <td align="center" bgcolor="#DEDEDE">
     <b>Seleccionar</b>
   </td>
</tr>

<?php
}
  foreach($r_transportista as $r2)
  {
    ?>
    
    
      <tr>
      <td align="left" bgcolor="#FFFFFF">
        <?php echo $r2['nombre'];  ?>
      </td>
      <td align="center" bgcolor="#FFFFFF">
        <?php echo $r2['idsap']; ?>
      </td>
      <td align="center" bgcolor="#FFFFFF">
        <?php
          $is=$r2['idsap'];
          $url="tipo.php?idsap=$is&user=$user&ubicacion=$ubicacion";
        ?>
        <a href="<?php echo $url ?>" class="btn btn-info"><b>Continuar</b></a>
      </td>
      </tr>
      
    
    <?php

  }
?>
<?php 
if($r_transportista){ ?>
  </table>
<?php
}
?>

</body>

</html>