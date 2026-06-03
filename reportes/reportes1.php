<?php

  require_once("../dbcontroller.php");

  $db_handle = new DBController();

  $sql_verificadores="select * from Usuario where ubicacion and activo='1' order by nombre";

  $r_verificadores=$db_handle->runQuery($sql_verificadores);

  $sql_gerencia="select gerencia from Usuario where gerencia IS NOT NULL GROUP BY gerencia ORDER BY gerencia";

  $r_gerencia=$db_handle->runQuery($sql_gerencia);

?>

<html>
<head>

<title>Reportes</title>



 <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 <meta http-equiv="x-ua-compatible" content="ie-edge">
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
 <link rel="stylesheet" href="../estilo.css">
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
 <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
 <!-- Website Font style -->
	    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
		<link rel="stylesheet" href="style.css">
		<!-- Google Fonts -->
		<link href='https://fonts.googleapis.com/css?family=Passion+One' rel='stylesheet' type='text/css'>
		<link href='https://fonts.googleapis.com/css?family=Oxygen' rel='stylesheet' type='text/css'>
		<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>

<body bgcolor="#FFFFFF">

<div class="container">
   <div class="row main">
		<div class="main-login main-center">  
	    	<div class="form-group ">
					  <h2>REPORTES</h2>
					 
			</div>



           


<form action="" name="reporte" method="post" id="reporte">
<div class="form-group ">

  <table width="50%" border="0" align="center" class="table table-condensed">
       <tr>
   <td  valign="middle">
   <b >Reporte:</b>
   </td>
   	

   <td width="80%">
<div class="input-group">
						<span class="input-group-addon"><i class="material-icons">assignment</i></span>
     <select name="reporte" size="1" onchange="document.getElementById('reporte').action=this.value;" required  class="form-control">

       <option value="reportes.php">-Seleccione un reporte de la lista-</option>

       <option value="RegistroTotal.php">1. Registros totales</option>

       <option value="RegxTipoxVerif.php">2. Registros por componente por verificador</option>

       <option value="RegistroxMes.php">3. Registros por mes</option>

       <option value="RegistroxUnidades.php">4. Registros por unidades</option>

       <option value="RegistroxUnidadesxMes.php">5. Registros por mes por unidades por verificador</option>

       <option value="RegistroxDireccionxMes.php">6. Registros por direccion por mes</option>

       <option value="RegistroTotalModificados.php">7. Registros totales de unidades modificadas y antiguas</option>

       <option value="RegxTipoxDireccionM.php">8. Registros por tipo de unidad modificadas por direccion</option>

       <option value="VerificxResultxUsuario.php">9. Verificaciones por resultado por verificador</option>

       <option value="Verificaciones.php">10. Verificaciones totales</option>

       <option value="VerifxMes.php">11. Verificaciones por mes por verificador</option>

       <option value="VerificacionesModificado.php">12. Verificaciones de unidades modificadas y antiguas totales</option>

       <option value="VerificModifxResultxUsuario.php">13. Verificaciones de unidades modificadas y antiguas por resultado por verificador</option>

       <option value="VerifxResultxTransport.php">14. Verificaciones por resultado por transportista</option>

       <option value="VerifxDireccionxMes.php">15. Verificaciones por direccion por mes</option>

       <option value="VerificxResultxDireccion.php">16. Verificaciones por resultado por direccion</option>

       <option value="VerificModifxResultxDireccion.php">17. Verificaciones de unidades modificadas y antiguas por resultado por direccion</option>

       <option value="VerificModifxRechazoxDireccion.php">18. Verificaciones de unidades modificadas y antiguas por tipo de rechazo por direccion</option>

       <option value="ProductxVerif.php">19. Indice de productividad por verificador</option>

       <option value="FallasxSistema.php">20. Indicador de Fallas por sistema por direccion (Top de Fallas)</option>

       <option value="FallasxSistemaxConf.php">21. Indicador de Fallas por sistema por configuracion</option>

       <option value="FallasxSistemaxComp.php">22. Indicador de Fallas por sistema por componente (Todos los factores)</option>

       <option value="FallasxSistemaxCompFC.php">23. Indicador de Fallas por sistema por componente (Solo factores criticos)</option>
       <option value="VerifVencidas.php">24. Unidades con verificaciones vencidas</option>
       <option value="VerifVigencia.php">25. Vigencia de verificaciones</option>
       <option value="UnidadesPotenciadas.php">26. Unidades Potenciadas</option>

     </select>
</div> 
   </td>

</tr>

<tr>

   <td >

    <b>Direccion:</b>

   </td>

   <td width="80%">
<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-line-chart"></i></span>
     <select name="direccion" size="1"  class="form-control">

       <option value="">TODAS</option>

       <option value=" AND direccion='CENTRO' ">CENTRO</option>

       <option value=" AND direccion='NORESTE' ">NORESTE</option>

       <option value=" AND direccion='PACIFICO' ">PACIFICO</option>

       <option value=" AND direccion='SURESTE' ">SURESTE</option>

       </select>
</div
   </td>

</tr>

<tr>

   <td >

    <b>Gerencia:</b>
   </td>

   <td width="80%"><div class="input-group">
						<span class="input-group-addon"><i class="fa fa-sitemap"></i></span>

     <select name="gerencia" size="1"  class="form-control">

       <option value="">TODAS</option>

       <?php

         foreach ($r_gerencia as $ger)

         {

           echo "<option value=' AND gerencia=\"".$ger['gerencia']."\" '>".$ger['gerencia']."</option>" ;

         }

       ?>

     </select>
</div>
   </td>

</tr>

<tr>

   <td >
<b> Fecha Inicial:</b>
 

   </td>

   <td width="80%">
<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
     <input type="date" name="inicio" value="2018-03-05" min="2018-03-05" required  class="form-control"/>
</div>
   </td>

</tr>

<tr>

   <td >

    <b>Fecha Final:</b> 

   </td>

   <td width="80%">
<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
     <input type="date" name="fin" value="<?php echo date('Y-m-d', strtotime('-1 days')); ?>" max="<?php echo date('Y-m-d'); ?>" required  class="form-control"/>
</div>
   </td>

</tr>

<tr>

   <td >

     <b>Cadena:</b>

   </td>

   <td width="80%">
<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-industry"></i></span>
     <select name="cadena" size="1"  class="form-control">

       <option value="">TODAS</option>

       <option value=" AND cadena='Aditivos' ">Aditivos</option>

       <option value=" AND cadena='Agregados' ">Agregados</option>

       <option value=" AND cadena='Contenedores' ">Contenedores</option>

       <option value=" AND cadena='Granel' ">Granel</option>

       <option value=" AND cadena='Materia Prima' ">Materia Prima</option>

       <option value=" AND cadena='Sacos' ">Sacos</option>

     </select>
</div>
   </td>

</tr>

<tr>

   <td >

    <b>Verificador:</b>

   </td>

   <td width="80%">
<div class="input-group">
						<span class="input-group-addon"><i class='fa fa-user'></i></span>
     <select name="verificador" size="1"  class="form-control">

       <option value="verificador ">TODOS</option>

       <?php

         foreach ($r_verificadores as $verif)

         {

           echo "<option value='verificador=".$verif['usuario']." '>".$verif['nombre']."</option>" ;

         }

       ?>

     </select>
</div>
   </td>

</tr>

</table>

</div>
<div class="form-group ">

  <input type="submit" name="Generar Reporte" value="Descargar Reporte" id="continuar" class="btn btn-primary btn-lg btn-block login-button" />
  </div>
</form>

        </div>
    </div>
</div>
</body>

</html>