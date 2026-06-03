<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>

<head>
<title>Cargando...</title>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<meta name="generator" content="HAPedit 3.1">
</head>
<body bgcolor="#FFFFFF">

<?php
   $user=$_POST['user'];
   $ubicacion=$_POST['ubicacion'];
   $opc=$_POST['opc'];
   $menu="";
   switch ($opc)
   {
     case "1": $menu="registro.php";
               break;
     case "2": $menu="nva_verif.php";
               break;
     case "3": $menu="verif_unidad.php";
               break;
   }
?>

<form id="opc" action="<?php echo $menu; ?>" name="opc" method="post">
<input type="hidden" name="user" value="<?php echo $user; ?>" />
<input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />

</form>
<script>
  document.getElementById('opc').submit();
</script>
</body>

</html>