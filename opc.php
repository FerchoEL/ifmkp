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

   require_once("dbcontroller.php");

   $db_handle = new DBController();

   $q_usuario="select * from Usuario where usuario='".$user."';";

   $r_usuario=$db_handle->runQuery($q_usuario);

   foreach ($r_usuario as $rusuario)

   {

     $nombre=$rusuario['nombre'];

     $usuario=$rusuario['usuario'];

   }

   switch ($opc)

   {

     case "1": $menu="registro.php";

               break;

     case "2": $menu="nva_verif.php";

               break;

     case "3": $menu="verif_unidad.php";

               break;

     case "4": $menu="consulta.php";//consulta.php

               break; 
     

     case "5": $menu="modificacion.php?idsap=1";

               break;

     case "6": $menu="edicion.php";

               break;

     case "7": $menu="contrasena.php";

               break;

     case "8": $menu="reportes/RegistroTotal2.php";

               break;

     case "9": $menu="reportes/Verificaciones2.php";

               break;

    case "10": $menu="reportes/reportes.php";

               break;
     case "11": $menu="comprobar_datos.php?idsap=1";

               break;     
     case "12": $menu="documentos.php";

              break; 
     case "13": $menu="consulta_documentos.php";

            break;     

     case "14": $menu="consultar_verificacion.php";

            break;



   }

?>



<form id="opc" action="<?php echo $menu; ?>" name="opc" method="post">

<input type="hidden" name="user" value="<?php echo $user; ?>" />

<input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />

<input type="hidden" name="nombre" value="<?php echo $nombre; ?>" />

<input type="hidden" name="usuario" value="<?php echo $usuario; ?>" />

</form>

<script>

  document.getElementById('opc').submit();

</script>

</body>



</html>
