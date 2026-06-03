<!DOCTYPE HTML >
<html>
<head>
<title>Caracteristicas Especificas del Componente</title>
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
  $configuracion=$_POST['configuracion'];
  $tipo=$_POST['tipo'];
  $ID_tipo=$tipo;
  $t_placa=$_POST['t_placa'];
  $user=$_POST['user'];
  $ubicacion=$_POST['ubicacion'];
  $ID_transportista=$_POST['ID_transportista'];
   $placa_tracto=$_POST['placa_tracto'];
  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $q_transportista="Select UPPER(nombre) as nombre, ID_transportista from Transportista where ID_transportista='$ID_transportista';";
  $r_transportista=$db_handle->runQuery($q_transportista);
  $q_unidad="select * from Unidad where placa='".$_POST['placa']."'";
  $r_unidad=$db_handle->runQuery($q_unidad);
  foreach($r_unidad as $runidad)
  {
  }
  if($configuracion=="Rabon" || $configuracion=="Torton" )
  {
    $mHP=145;
    $mtorque=520;
    $mcapacidad=16500;
  }
  if($configuracion=="Trailer" || $configuracion=="Full" )
  {
    $mHP=350;
    $mtorque=1050;
    $mcapacidad=40000;
  }
  foreach ($r_transportista as $r2)
  {
    $ID_transportista=$r2['ID_transportista'];
    $nom_transp=$r2['nombre'];
  }
  $q_tipo="select * from Tipo where ID_tipo='$tipo'";
  $r_tipo=$db_handle->runQuery($q_tipo);
  foreach ($r_tipo as $r1)
  {
    $tipo=$r1['tipo'];
  }

  if ($t_placa=="Estatal")
  {
    $q_entidad="select * from Entidad;";
    $r_entidad=$db_handle->runQuery($q_entidad);
  }
  $cierraselect="";
 // print_r ($_POST);
  if($t_placa=="Estatal")
  {
    $input_placa="select";
    $valor_placa="";
    $cierraselect="<option value=\"\">Seleccione una opcion...</option> <option value=\"SI\">SI</option> <option value=\"No\">No</option> </select>";
  }
  else
  {
    $input_placa="input type=\"hidden\"";
    $valor_placa="N/A";
  }
?>


<div class="container">
   <div class="row main">
		<div class="main-login main-center">  
	    	<div class="form-group " align="center">
					  <h3>CARACTERISTICAS DEL COMPONENTE</h3> <h4>(<?php echo $tipo; ?>)</h4>
					 <h5><?php echo "<b>Transportista: ".$nom_transp."</b><br>"; ?></h5>
					 <h6><?php echo "Matricula: ".$_POST['placa']; ?></h6>
			</div>



<form action="guardar_comp.php" name="caracteristicas" method="post">
<input type="hidden" name="tipo" value="<?php echo $tipo; ?>" />
<input type="hidden" name="t_placa" value="<?php echo $t_placa; ?>" />
<input type="text" name="user" value="<?php echo $user; ?>" hidden/>
<input type="text" name="ubicacion" value="<?php echo $ubicacion; ?>" hidden/>
<input type="hidden" name="ID_transportista" value="<?php echo $ID_transportista; ?>" />
<input type="hidden" name="serie" value="<?php echo $_POST['serie']; ?>" />
<input type="hidden" name="o_serie" value="<?php echo $_POST['o_serie']; ?>" />
<input type="hidden" name="marca" value="<?php echo $_POST['marca']; ?>" />
<input type="hidden" name="modelo" value="<?php echo $_POST['modelo']; ?>" />
<input type="hidden" name="placa" value="<?php echo $_POST['placa']; ?>" />
<input type="hidden" name="o_placa" value="<?php echo $_POST['o_placa']; ?>" />
<input type="hidden" name="eje" value="<?php echo $_POST['eje']; ?>" />
<input type="hidden" name="eje_dir" value="<?php echo empty($_POST['eje_dir']) ? '0' :  $_POST['eje_dir'];?>" />
<input type="hidden" name="eje_arr1" value="<?php echo empty($_POST['eje_arr1']) ? '0' : $_POST['eje_arr1'] ;?>" />
<input type="hidden" name="eje_arr2" value="<?php echo empty($_POST['eje_arr2']) ? '0': $_POST['eje_arr2'];?>" />
<input type="hidden" name="eje_arr3" value="<?php echo empty($_POST['eje_arr3']) ? '0' : $_POST['eje_arr3'] ;?>" />
<input type="hidden" name="configuracion" value="<?php echo $configuracion; ?>" />
<input type="hidden" name="id_unidad" value="<?php echo $_POST['id_unidad']; ?>" />
<input type="hidden" name="num_marca" value="<?php echo $_POST['num_marca']; ?>" />
<input type="hidden" name="placa_tracto" value="<?php echo $_POST['placa_tracto']; ?>" />
<input type="hidden" name="bcn" value="<?php echo $_POST['bcn'];?>" />
<input type="hidden" name="fspl" value="<?php echo $_POST['fspl']; ?>" />
<input type="hidden" name="sbg" value="<?php echo $_POST['sbg']; ?>" />
 <table width="70%" border="0" align="center"  class="table table-condensed" >
  <tr>
    <td align="right" valign="middle">
      Equipo Modificado de Configuracion
    </td>
    <td align="left" valign="middle">
    <?php
      if ($runidad['mod_tipo']=='SI')
      {
    ?>
      <input  class="form-control" type="text" name="mod_tipo" value="SI" readonly/>
    <?php
      }
      else
      {
      ?>
      <select class="form-control"  name="mod_tipo" size="1">
        <option value="SI" <?php if ($runidad['mod_tipo']=='SI') echo "selected" ?>>SI</option>
        <option value="NO" <?php if ($runidad['mod_tipo']=='NO') echo "selected" ?>>NO</option>
      </select>
      <?php
      }
    ?>
    </td>
  </tr>
  <tr>
    <td align="right" valign="middle">
      Equipo Modificado en Motor
    </td>
    <td align="left" valign="middle">
      <?php
      if ($runidad['mod_motor']=='SI')
      {
    ?>
      <input class="form-control"  type="text" name="mod_motor" value="SI" readonly/>
    <?php
      }
      else
      {
      ?>
      <select  class="form-control" name="mod_motor" size="1">
        <option value="SI" <?php if ($runidad['mod_motor']=='SI') echo "selected" ?>>SI</option>
        <option value="NO" <?php if ($runidad['mod_motor']=='NO') echo "selected" ?>>NO</option>
      </select>
      <?php
      }
    ?>
    </td>
  </tr>
  <tr>
    <td align="right" valign="middle">
      Equipo Modificado de Frenos
    </td>
    <td align="left" valign="middle">
      <?php
      if ($runidad['mod_freno']=='SI')
      {
    ?>
      <input class="form-control"  type="text" name="mod_freno" value="SI" readonly/>
    <?php
      }
      else
      {
      ?>
      <select  class="form-control" name="mod_freno" size="1">
        <option value="SI" <?php if ($runidad['mod_freno']=='SI') echo "selected" ?>>SI</option>
        <option value="NO" <?php if ($runidad['mod_freno']=='NO') echo "selected" ?>>NO</option>
      </select>
      <?php
      }
    ?>
    </td>
  </tr>
  <tr>
    <td align="right" valign="middle">
      Equipo Modificado en Suspension
    </td>
    <td align="left" valign="middle">
      <?php
      if ($runidad['mod_suspension']=='SI')
      {
    ?>
      <input class="form-control border-light"  type="text" name="mod_suspension" value="SI" readonly/>
    <?php
      }
      else
      {
      ?>
      <select  class="form-control border-light" name="mod_suspension" size="1">
        <option value="SI" <?php if ($runidad['mod_suspension']=='SI') echo "selected" ?>>SI</option>
        <option value="NO" <?php if ($runidad['mod_suspension']=='NO') echo "selected" ?>>NO</option>
      </select>
      <?php
      }
    ?>
    </td>
  </tr>
  <tr>
    <td align="right" valign="middle" width="25%">
      Equipo Modificado en Ejes
    </td>
    <td align="left" valign="middle" width="75%">
      <?php
      if ($runidad['mod_eje']=='SI')
      {
    ?>
      <input  class="form-control border-light" type="text" name="mod_eje" value="SI" readonly/>
    <?php
      }
      else
      {
      ?>
      <select  class="form-control border-light" name="mod_eje" size="1">
        <option value="SI" <?php if ($runidad['mod_eje']=='SI') echo "selected" ?>>SI</option>
        <option value="NO" <?php if ($runidad['mod_eje']=='NO') echo "selected" ?>>NO</option>
      </select>
      <?php
      }
    ?>
    </td>
  </tr>

<?php
  if($t_placa=="Estatal")
  {
  ?>
    <tr>
      <td width="25%" align="right" valign="middle" width="25%">
        Entidad Federativa de la Matricula
      </td>
      <td width="75%" align="left" valign="middle" width="75%">
        <select  class="form-control" name="entidad" size="1" required>
          <option value="">Seleccione una Estado</option>
          <?php
          foreach ($r_entidad as $r2)
          {
            $entidad=$r2['entidad'];
            ?>
            <option value="<?php echo $entidad; ?>"><?php echo $entidad; ?></option>
            <?php
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td width="25%" align="right" valign="middle" width="25%">
        Cuenta con Permiso Federal de Carga?
      </td>
      <td width="75%" align="left" valign="middle" width="75%">
      <?php
    }
    ?>
    <<?php echo $input_placa; ?> name="permiso" class="form-control" value="<?php echo $valor_placa; ?>" required>
    <?php
      echo $cierraselect;
    if($t_placa=="Estatal")
    {
    ?>
        </td>
      </tr>
      <?php
    }
    else
    {
    ?>
      <input type="hidden" name="entidad" value="N/A" />
      <input type="hidden" name="permiso" value="N/A" />
    <?php
    }
    if ($ID_tipo>101 && $ID_tipo<107)
    {
    ?>
    <tr>
      <td  align="right" valign="middle" width="25%">
        Matricula del Tractocamion:
      </td>
      <td align="left" valign="middle" width="75%">
        <input class="form-control"  type="text" name="placa_tracto"  value="<?php echo $placa_tracto; ?>"  size="8" required/>
      </td>
    </tr>
    <?php
    }
    else
    {
    ?>
      <input class="form-control"  type="hidden" name="placa_tracto" value="N/A" />
    <?php
    }
    if ($ID_tipo>106 && $ID_tipo<112)
    {
    ?>
    <tr>
      <td  align="right" valign="middle" width="25%">
        Motor Electronico:
      </td>
      <td align="left" valign="middle">
        <select class="form-control"  name="motor" size="1" required>
          <option value="SI" <?php if ($runidad['motor']=='SI') echo "selected" ?>>SI</option>
          <option value="NO" <?php if ($runidad['motor']=='NO') echo "selected" ?>>NO</option>
        </select>
      </td>
    </tr>
    <tr>
      <td width="25%" align="right" valign="middle">
        HP:
      </td>
      <td width="75%" align="left" valign="middle">
        <input  class="form-control" type="text" name="HP" id="HP" value="<?php echo $runidad['hp']; ?>" onchange="document.getElementById('noHP').checked=False;" size="20" required/>  <input type="checkbox" name="noHP" id="noHP" onchange="if(this.checked) {document.getElementById('HP').value='0';} else{document.getElementById('HP').value='';}" /> (Marcar esta Casilla en caso de no encontrar el dato)
      </td>
    </tr>
    <tr>
      <td width="25%" align="right" valign="middle">
        Torque:
      </td>
      <td width="75%" align="left" valign="middle">
        <input  class="form-control" type="number" name="torque" id="torque" value="<?php echo $runidad['torque']; ?>" size="20" required/> <input type="checkbox" name="notorque" id="notorque" onchange="if(this.checked) {document.getElementById('torque').value='0';} else{document.getElementById('torque').value='';}" /> (Marcar esta Casilla en caso de no encontrar el dato)
      </td>
    </tr>
    <tr>
      <td width="25%" align="right" valign="middle">
        Capacidad de ejes de traccion<br>(Sumatoria del valor por cada eje de traccion):
      </td>
      <td width="75%" align="left" valign="middle">
        <input  class="form-control" type="number" name="capacidad" id="capacidad" value="<?php echo $runidad['capacidad']; ?>" size="20" required/> <input type="checkbox" name="nocapacidad" id="nocapacidad" onchange="if(this.checked) {document.getElementById('capacidad').value='0';} else{document.getElementById('capacidad').value='';}" /> (Marcar esta Casilla en caso de no encontrar el dato)
      </td>
    </tr>
    <?php
    }
    else
    {
    ?>
      <input type="hidden" name="motor" value="N/A" />
      <input type="hidden" name="HP" value="N/A" />
      <input type="hidden" name="torque" value="N/A" />
      <input type="hidden" name="capacidad" value="N/A" />
    <?php
    }
    if ($ID_tipo==101 || ($ID_tipo>106 && $ID_tipo<112) )
    {
    ?>
    <tr>
      <td width="25%" align="right" valign="middle">
        Tipo de Traccion
      </td>
      <td width="75%" align="left" valign="middle">
        <select class="form-control"  name="traccion" size="1" required>
          <option value="4x2" <?php if ($runidad['traccion']=='4x2') echo "selected" ?>>4x2</option>
          <option value="4x4" <?php if ($runidad['traccion']=='4x4') echo "selected" ?>>4x4</option>
          <option value="6x2" <?php if ($runidad['traccion']=='6x2') echo "selected" ?>>6x2</option>
          <option value="6x4" <?php if ($runidad['traccion']=='6x4') echo "selected" ?>>6x4</option>
          <option value="6x6" <?php if ($runidad['traccion']=='6x6') echo "selected" ?>>6x6</option>
          <option value="Otro" <?php if ($runidad['traccion']=='Otro') echo "selected" ?>>Otro</option>
        </select>
      </td>
    </tr>
    <tr>
    <?php
    }
    else
    {
    ?>
      <input type="hidden" name="traccion" value="N/A" />
    <?php
    }
    ?>
    <tr>
      <td width="25%" align="right" valign="middle">
        Sistema Antibloqueo de Frenos:
      </td>
      <td width="75%" align="left" valign="middle">
        <select class="form-control"  name="abs" size="1" required>
          <option value="ABS" <?php if ($runidad['abs']=='ABS') echo "selected" ?>>ABS</option>
          <option value="No" <?php if ($runidad['abs']=='No') echo "selected" ?>>No</option>
        </select>
      </td>
    </tr>
    <tr>
      <td width="25%" align="right" valign="middle">
        Tipo de Suspension:
      </td>
      <td width="75%" align="left" valign="middle">
        <select class="form-control"  name="suspension" size="1" required>
          <option value="Neumatica" <?php if ($runidad['suspension']=='Neumatica') echo "selected" ?>>Neumatica</option>
          <option value="Mecanica" <?php if ($runidad['suspension']=='Mecanica') echo "selected" ?>>Mecanica</option>
        </select>
      </td>
    </tr>
    <?php
    if ($ID_tipo>101)
    {
    ?>
    <tr>
      <td width="25%" align="right" valign="middle">
        Alto:
      </td>
      <td width="75%" align="left" valign="middle">
        <input  class="form-control" type="number" step="0.01" name="alto" placeholder="Metros" value="<?php echo $runidad['alto']; ?>" size="5"  required/> m
      </td>
    </tr>
    <tr>
      <td width="25%" align="right" valign="middle">
        Ancho:
      </td>
      <td width="75%" align="left" valign="middle">
        <input  class="form-control" type="number" step="0.01" name="ancho" placeholder="Metros" value="<?php echo $runidad['ancho']; ?>" size="5" required/> m
      </td>
    </tr>
    <tr>
      <td width="25%" align="right" valign="middle">
        Largo:
      </td>
      <td width="75%" align="left" valign="middle">
        <input class="form-control"  type="number" step="0.01" name="largo" placeholder="Metros" value="<?php echo $runidad['largo']; ?>" size="5" required/> m
      </td>
    </tr>
    <tr>
      <td width="25%" align="right" valign="middle">
        Peso:
      </td>
      <td width="75%" align="left" valign="middle">
        <input  class="form-control" type="text" name="peso" placeholder="Kilogramos" value="<?php echo $runidad['peso']; ?>" size="4" onkeypress="return (event.charCode >= 48 && event.charCode <= 57)" required/> kg
      </td>
    </tr>
    <?php
    }
    else
    {
    ?>
      <input type="hidden" name="alto" value="N/A" />
      <input type="hidden" name="ancho" value="N/A" />
      <input type="hidden" name="largo" value="N/A" />
      <input type="hidden" name="peso" value="N/A" />
    <?php
    }
    if ($ID_tipo>106 && $ID_tipo<112)
    {
    ?>
    <tr>
      <td width="25%" align="right" valign="middle">
        Freno Auxiliar de Motor o Retardador<br>o freno libre de friccion:
      </td>
      <td width="75%" align="left" valign="middle">
        <select class="form-control"  name="auxiliar" size="1" required>
          <option value="SI" <?php if ($runidad['auxiliar']=='SI') echo "selected" ?>>SI</option>
          <option value="NO" <?php if ($runidad['auxiliar']=='NO') echo "selected" ?>>NO</option>
        </select>
      </td>
    </tr>
    <?php
    }
    else
    {
    ?>
      <input type="hidden" name="auxiliar" value="N/A" />
    <?php
    }
    if($ID_tipo==102)
    {
    ?>
    <tr>
      <td width="25%" align="right" valign="middle">
        Convertidor equipado con<br>doble cadena de seguridad:
      </td>
      <td width="75%" align="left" valign="middle">
        <select  class="form-control" name="cadena" size="1" required>
          <option value="SI" <?php if ($runidad['cadena']=='SI') echo "selected" ?>>SI</option>
          <option value="NO" <?php if ($runidad['cadena']=='NO') echo "selected" ?>>NO</option>
        </select>
      </td>
    </tr>
    <tr>
      <td width="25%" align="right" valign="middle">
        Tipo de Convertidor
      </td>
      <td width="75%" align="left" valign="middle">
        <select  class="form-control" name="t_convertidor" size="1" required>
          <option value="Tipo A" <?php if ($runidad['t_convertidor']=='Tipo A') echo "selected" ?>>Tipo A</option>
          <option value="Tipo H" <?php if ($runidad['t_convertidor']=='Tipo H') echo "selected" ?>>Tipo H</option>
          <option value="Otro"   <?php if ($runidad['t_convertidor']=='Otro') echo "selected" ?>>Otro</option>
        </select>
      </td>
    </tr>
    <?php
    }
    else
    {
    ?>
      <input type="hidden" name="cadena" value="N/A" />
      <input type="hidden" name="t_convertidor" value="N/A" />
    <?php
    }
    if ($ID_tipo>101)
    {
    ?>
    <tr>
      <td width="25%" align="right" valign="middle">
        Camara de frenado doble accion<br>(Estacionamiento y Servicio, excepto eje direccional)
      </td>
      <td width="75%" align="left" valign="middle">
        <select class="form-control"  name="camara" size="1" required>
          <option value="SI" <?php if ($runidad['camara']=='SI') echo "selected" ?>>SI</option>
          <option value="NO" <?php if ($runidad['camara']=='NO') echo "selected" ?>>NO</option>
        </select>
      </td>
    </tr>
    <?php
    }
    else
    {
    ?>
      <input type="hidden" name="camara" value="N/A" />
    <?php
    }
    if ($ID_tipo>106 && $ID_tipo<112)
    {
    ?>
    <tr>
      <td width="25%" align="right" valign="middle">
        Dispositivo regulador de velocidad:
      </td>
      <td width="75%" align="left" valign="middle">
        <select  class="form-control" name="regulador" size="1" required>
          <option value="SI" <?php if ($runidad['regulador']=='SI') echo "selected" ?>>SI</option>
          <option value="NO" <?php if ($runidad['regulador']=='NO') echo "selected" ?>>NO</option>
        </select>
      </td>
    </tr>
    <?php
    }
    else
    {
    ?>
      <input type="hidden" name="regulador" value="N/A" />
    <?php
    }
    ?>
    <tr>
      <td width="25%" align="right" valign="middle">
        Cintas Reflejantes en base a<br>NOM 035 y NOM 068:
      </td>
      <td width="75%" align="left" valign="middle">
        <select  class="form-control" name="cinta" size="1" required>
          <option value="SI" <?php if ($runidad['cinta']=='SI') echo "selected" ?>>SI</option>
          <option value="NO" <?php if ($runidad['cinta']=='NO') echo "selected" ?>>NO</option>
        </select>
      </td>
    </tr>

     <?php

    if ($ID_tipo==106 || $ID_tipo==111)
    {
    ?>
    <tr>
      <td width="25%" align="right" valign="middle">
        Autoenlonado:
      </td>
      <td width="75%" align="left" valign="middle">
        <select  class="form-control" name="autoenlonado" size="1" required>
          <option value="SI" <?php if ($runidad['autoenlonado']=='SI') echo "selected" ?>>SI</option>
          <option value="NO" <?php if ($runidad['autoenlonado']=='NO') echo "selected" ?>>NO</option>
        </select>
      </td>
    </tr>
    <?php 
	}
	?>
</table>
 <div class="form-group ">
  <br><br><input type="submit" name="guardar" value="Guardar y Continuar"  id="continuar"  class="btn btn-primary btn-lg btn-block login-button" />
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