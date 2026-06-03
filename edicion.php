<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>

<head><meta http-equiv="Content-Type" content="text/html">
<title>Edicion de Datos Generales</title>
 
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
<body id="fondo" bgcolor="#FFFFFF">

<?php
   $user=$_POST['user'];
   $ubicacion=$_POST['ubicacion'];

   require_once("dbcontroller.php");
   $db_handle = new DBController();
   if($_POST['Guardar'])
   {
     $id=$_POST['ID_unidad'];
     $pl=$_POST['placa'];
     $q=$_POST['qr'];
     $foto=$_POST['fotografia'];
     $q_fecha="select NOW() as fecha";
     $r_fecha=$db_handle->runQuery($q_fecha);
     foreach ($r_fecha as $rfecha)
     {
       $fecha=$rfecha['fecha'];
     }
     $sql_up="UPDATE Unidad SET placa='$pl', qr='$q', fotografia='$foto', u_usuario='$user', u_fecha='$fecha' where ID_unidad='$id'";
     $r_sql=$db_handle->runQuery($sql_up);
     ?>
     <script>
       window.alert('Modificacion realicada con exito');
     </script>
     <form action="menu.php" name="menu" method="post" id="men">
       <input type="hidden" name="user" value="<?php echo $user; ?>" />
       <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
       <script>
         document.getElementById('men').submit();
       </script>
     </form>
     <?php
   }
   if($_POST['key'])
   {
     $key=$_POST['key'];
     $factor=$_POST['factor'];
     $sql="select * from Unidad where $factor = '$key'";
     $r_unidad=$db_handle->runQuery($sql);
     foreach ($r_unidad as $r2)
     {
       $ID_unidad=$r2['ID_unidad'];
       $placa=$r2['placa'];
       $qr=$r2['qr'];
       $fotografia=$r2['fotografia'];
     }
   }
?>



<form action="<?php echo $PHP_SELF; ?>" name="busqueda" method="post" id="buscar">


<div class="container">
   <div class="row main">
		<div class="main-login main-center">  
		<div class="form-group ">
					  <h2>BUSCAR POR:</h2>
					 
			</div>
			 <div class="form-group">
			
				<div class="cols-sm-10">
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-check-square-o"></i></span>
						  <select name="factor" size="1" required class="form-control">
					       <option>Seleccione un patron de busqueda:</option>
					       <option value="qr" <?php if ($factor=="qr") echo " selected "; ?>>Folio de Calcomania</option>
					       <option value="placa" <?php if ($factor=="placa") echo " selected "; ?>>Placa</option>
					       <option value="serie" <?php if ($factor=="serie") echo " selected "; ?>>Serie de Chasis</option>
					     </select>
					</div>
				</div>
			</div>


			<div class="form-group">
				<label for="conf_unidad" class="cols-sm-2 control-label"> Ingrese el patron de busqueda:</label>
				<div class="cols-sm-10">
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-search"></i></span>
						 <input type="text" name="key" size="20" value="<?php echo $key; ?>" onchange="this.value=this.value.toUpperCase(); getElementById('buscar').submit();" class="form-control" />
					</div>
				</div>
			</div>


<input type="hidden" name="user" value="<?php echo $user; ?>" />
<input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
</form>
<?php
  if (!$ID_unidad)
    echo "El componente con $factor $key no fue encontrado";
  else
  {
  ?>
    <form action="<? echo $PHP_SELF; ?>" name="modificacion" method="post">
      <table width="50%" border="0" align="center" class="table table-condensed">
        <tr>
          <td align="center" valign="middle">
            Folio del Componente:
          </td>
          <td align="center" valign="middle">
            <?php echo $ID_unidad; ?>
            <input type="hidden" name="ID_unidad" value="<?php echo $ID_unidad; ?>" />
          </td>
        </tr>
        <tr>
          <td align="center" valign="middle">
            Placa:
          </td>
          <td align="center" valign="middle">
            <input type="text" name="placa" value="<?php echo $placa; ?>" maxlength="8" class="form-control" required/>
          </td>
        </tr>
        <tr>
          <td align="center" valign="middle">
            Folio de la Calcomania:
          </td>
          <td align="center" valign="middle">
            <input type="text" name="qr" value="<?php echo $qr; ?>" maxlength="8" class="form-control"  required/>
          </td>
        </tr>
     <!--   <tr>
          <td align="center" valign="middle">
            Fotografia:
          </td>
          <td align="center" valign="middle">
            <input type="text" name="fotografia" value="<?php echo $fotografia; ?>" size="20" class="form-control" />
          </td>
        </tr> -->
      </table>
      <input type="hidden" name="user" value="<?php echo $user; ?>" />
      <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
       
       <div class="form-group ">
        <input type="submit" name="Guardar" value="Guardar Cambios" id="continuar" class="btn btn-primary btn-lg btn-block login-button"/>
      </div>
      

      	    		
    </form>
  <?php
  }
?>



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

</body>
</html>