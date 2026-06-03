<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>

<head>
<title>Nueva Verificacion</title>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<meta name="generator" content="HAPedit 3.1">
</head>
<body bgcolor="#FFFFFF">


<script>
  document.body.style.zoom="200%";
</script>
<?php
  $user=$_POST['user'];
  $ubicacion=$_POST['ubicacion'];
  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $query ="SELECT * FROM Cadena";
  $results = $db_handle->runQuery($query);

?>
<form name="verificacion" method="post"  action="verif2.php">
  <input type="hidden" name="user" value="<?php echo $user; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
<script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
<script type="text/javascript">
function getConfiguracion(val) {
    $.ajax({
    type: "POST",
    url: "get_configuracion.php",
    data:'ID_cadena='+val,
    success: function(data){
        $("#configuracion-list").html(data);
    }
    });
}



function selectTramo(val) {
$("#search-box").val(val);
$("#suggesstion-box").hide();
}
</script>
<table width="100%" border="0" align="center">
<tr>
   <td width="50%" align="right">
       <br>
       Unidad:
       <br>
   </td>
   <td width="50%" align="left">
       <br>
       <select size="1" name="conf" id="configuracion-list">
               <option value="">Seleccione Unidad</option>
               <option value="tracto">Tractocamion</option>
               <option value="rp">Remolque Plataforma</option>
               <option value="rt">Remolque Tolva</option>
               <option value="rv">Remolque Volteo</option>
               <option value="rq">Remolque Tanque</option>
               <option value="convertidor">Convertidor</option>

       <br>
   </td>
</tr>
<tr>
   <td width="100%" align="center" colspan="2">
       <br>
       <input type="submit" name="Guardar y Continuar" value="Guardar y Continuar" />
       <br>
   </td>
</tr>



</table>

</select><br><br>
<!--
Unidad Motriz: <input type="text" name="unidad[motriz]" value="N/A" size="20" /><br><br>
Semirremlque: <input type="text" name="unidad[semirremolque]" value="N/A" size="20" /><br><br>
Convertidor: <input type="text" name="unidad[convertidor]" value="N/A" size="20" /><br><br>
Remolque: <input type="text" name="unidad[remolque]" value="N/A" size="20" /><br><br>
-->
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