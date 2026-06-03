<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>

<head>
<title>Registro de Unidad Nueva</title>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<meta name="generator" content="HAPedit 3.1">
</head>
<body bgcolor="#FFFFFF">

<?php
  $user=$_POST['user'];
  $ubicacion=$_POST['ubicacion'];
  if($_POST['idsap'])
  {
    $user=$_POST['user'];
    $ubicacion=$_POST['ubicacion'];
    require_once("dbcontroller.php");
    $found=0;
    $db_handle = new DBController();
    $idsap=$_POST['idsap'];
    $q_transportista="Select * from Transportista where idsap='$idsap';";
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
<input type="hidden" name="user" value="<?php echo $user; ?>" />
<input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
<table width="100%" border="0">
<tr>
   <td width="50%" align="right">
   ID de Transportista:<br><br>
   </td>
   <td width="50%" align="left">
   <input id="idsap" type="number" name="idsap" size="7" placeholder="SAP ID" <?php if($found) echo " value='$idsap' "; ?> onkeypress="return (event.charCode >= 48 && event.charCode <= 57)" onchange="document.getElementById('registro').submit();" /><br><br>
   </td>
</tr>
<tr>
   <td width="50%" align="right">
   Nombre:<br><br>
   </td>
   <td width="50%" align="left">
   <input id="nombre" type="text" name="nombre" size="65" readonly <?php if($found) echo " value='$nombre' "; ?>><br><br>
   </td>
</tr>
<tr>
   <td width="50%" align="right">
   Correo:<br><br>
   </td>
   <td width="50%" align="left">
   <input id="correo" type="text" name="correo" size="65" readonly <?php if($found) echo " value='$correo' "; ?>><br><br>
   </td>
</tr>
<tr>
   <td width="50%" align="right">
   Telefono:<br><br>
   </td>
   <td width="50%" align="left">
   <input id="telefono" type="text" name="telefono" size="10" readonly <?php if($found) echo " value='$telefono' "; ?>><br><br>
   </td>
</tr>
<?php
  if($found)
  {
  $url="http://kpcertification.com/verificacion/tipo.php?idsap=$idsap&user=$user&ubicacion=$ubicacion";
  ?>
   <tr>
     <td width="100%" align="center" colspan="2">
     <a href="<?php echo $url ?>"><b>Continuar</b></a><br><br>
     </td>
   </tr>
  <?php
  }
?>
</table>
</form>

<form action="menu.php" name="menu" method="post">
  <input type="hidden" name="user" value="<?php echo $user; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
  <div align="center">
    <input type="submit" name="regresar" value="Regresar a Menu Principal" />
  </div>
</form>

</body>

</html>