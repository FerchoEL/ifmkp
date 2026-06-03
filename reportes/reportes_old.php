<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">



<html>



<head>

<title>Reportes</title>

<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />

<meta name="generator" content="HAPedit 3.1">

</head>

<?php

  require_once("../dbcontroller.php");

  $db_handle = new DBController();

  $sql_verificadores="select * from Usuario where ubicacion order by nombre";

  $r_verificadores=$db_handle->runQuery($sql_verificadores);

  $sql_gerencia="select gerencia from Usuario where gerencia IS NOT NULL GROUP BY gerencia ORDER BY gerencia";

  $r_gerencia=$db_handle->runQuery($sql_gerencia);

?>

<body bgcolor="#FFFFFF">



<br>



<form action="" name="reporte" method="post" id="reporte">



<table width="30%" border="1" align="center" cols="1">

<tr>

   <td width="100%">

     Reporte:

   </td>

   <td width="100%">

      <select name="reporte" size="1" onchange="document.getElementById('reporte').action=this.value;" required>

       <option value="reportes.php">-Seleccione un reporte de la lista-</option>

       <option value="RegistroTotal.php">1. Registros totales</option>

       <!--<option value="RegxTipoxVerif.php">2. Registros por componente por verificador</option>

       <option value="RegistroxMes.php">3. Registros por mes</option> -->

     <option value="RegistroxUnidades.php">2. Registros por unidades</option>

      <!--   <option value="RegistroxUnidadesxMes.php">5. Registros por mes por unidades por verificador</option>

       <option value="RegistroxDireccionxMes.php">6. Registros por direccion por mes</option> -->

       <option value="RegistroTotalModificados.php">3. Registros totales de unidades modificadas y antiguas</option>

       <option value="RegxTipoxDireccionM.php">4. Registros por tipo de unidad modificadas por direccion</option>

      <!-- <option value="VerificxResultxUsuario.php">9. Verificaciones por resultado por verificador</option> -->

       <option value="Verificaciones.php">5. Verificaciones totales</option>

       <option value="VerifxMes.php">6. Verificaciones por mes por verificador</option>

       <option value="VerificacionesModificado.php">7. Verificaciones de unidades modificadas y antiguas totales</option>

      <!-- <option value="VerificModifxResultxUsuario.php">13. Verificaciones de unidades modificadas y antiguas por resultado por verificador</option>

       <option value="VerifxResultxTransport.php">14. Verificaciones por resultado por transportista</option>

       <option value="VerifxDireccionxMes.php">15. Verificaciones por direccion por mes</option>

       <option value="VerificxResultxDireccion.php">16. Verificaciones por resultado por direccion</option>

       <option value="VerificModifxResultxDireccion.php">17. Verificaciones de unidades modificadas y antiguas por resultado por direccion</option> -->

       <option value="VerificModifxRechazoxDireccion.php">8. Verificaciones de unidades modificadas y antiguas por tipo de rechazo por direccion</option>

      <!-- <option value="ProductxVerif.php">19. Indice de productividad por verificador</option> -->

       <option value="FallasxSistema.php">9. Indicador de Fallas por sistema por direccion (Top de Fallas, Unidades activas)</option>

      <!-- <option value="FallasxSistemaxConf.php">21. Indicador de Fallas por sistema por configuracion</option>

       <option value="FallasxSistemaxComp.php">22. Indicador de Fallas por sistema por componente (Todos los factores)</option>

       <option value="FallasxSistemaxCompFC.php">23. Indicador de Fallas por sistema por componente (Solo factores criticos)</option> -->
       <option value="VerifVencidas.php">10. Unidades con verificaciones vencidas</option>
       <option value="VerifVigencia.php">11. Vigencia de verificaciones</option>
       <option value="UnidadesPotenciadas.php">12. Unidades Potenciadas (Unidades activas)</option>



     </select>

   </td>

</tr>

<tr>

   <td width="100%">

     Direccion:

   </td>

   <td width="100%">

     <select name="direccion" size="1">

       <option value="">TODAS</option>

       <option value=" AND direccion='CENTRO' ">CENTRO</option>

       <option value=" AND direccion='NORESTE' ">NORESTE</option>

       <option value=" AND direccion='PACIFICO' ">PACIFICO</option>

       <option value=" AND direccion='SURESTE' ">SURESTE</option>

       </select>

   </td>

</tr>

<tr>

   <td width="100%">

     Gerencia:

   </td>

   <td width="100%">

     <select name="gerencia" size="1">

       <option value="">TODAS</option>

       <?php

         foreach ($r_gerencia as $ger)

         {

           echo "<option value=' AND gerencia=\"".$ger['gerencia']."\" '>".$ger['gerencia']."</option>" ;

         }

       ?>

     </select>

   </td>

</tr>

<tr>

   <td width="100%">

     Fecha Inicial:

   </td>

   <td width="100%">

     <input type="date" name="inicio" value="2018-03-05" min="2018-03-05" required/>

   </td>

</tr>

<tr>

   <td width="100%">

     Fecha Final:

   </td>

   <td width="100%">

     <input type="date" name="fin" value="<?php echo date('Y-m-d', strtotime('-1 days')); ?>" max="<?php echo date('Y-m-d'); ?>" required/>

   </td>

</tr>

<tr>

   <td width="100%">

     Cadena:

   </td>

   <td width="100%">

     <select name="cadena" size="1">

       <option value="">TODAS</option>

       <option value=" AND cadena='Aditivos' ">Aditivos</option>

       <option value=" AND cadena='Agregados' ">Agregados</option>

       <option value=" AND cadena='Contenedores' ">Contenedores</option>

       <option value=" AND cadena='Granel' ">Granel</option>

       <option value=" AND cadena='Materia Prima' ">Materia Prima</option>

       <option value=" AND cadena='Sacos' ">Sacos</option>

     </select>

   </td>

</tr>

<tr>

   <td width="100%">

     Verificador:

   </td>

   <td width="100%">

     <select name="verificador" size="1">

       <option value="verificador ">TODOS</option>

       <?php

         foreach ($r_verificadores as $verif)

         {

           echo "<option value='verificador=".$verif['usuario']." '>".$verif['nombre']."</option>" ;

         }

       ?>

     </select>

   </td>

</tr>

</table>

<br>



<div align="center">

  <input type="submit" name="Generar Reporte" value="Descargar Reporte" />

</div>

</form>
<div align="center">
<form action="../menu.php" name="menu" method="post">
  <input type="hidden" name="user" value="<?php echo $user=$_POST['user']; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion=$_POST['ubicacion']; ?>" />
   

       <input type="submit" name="regresar" value="Regresar a Menu Principal" id="continuar"  />
   

  </form>
   
</div>

</body>

</html>