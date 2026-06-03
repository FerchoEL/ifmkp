<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Cambio de Contrasena</title>
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
 <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 <meta http-equiv="x-ua-compatible" content="ie-edge">
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
 <link rel="stylesheet" href="estilo.css">
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
 <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
 <!-- Website Font style -->
	    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
		<link rel="stylesheet" href="style.css">
		<!-- Google Fonts -->
		<link href='https://fonts.googleapis.com/css?family=Passion+One' rel='stylesheet' type='text/css'>
		<link href='https://fonts.googleapis.com/css?family=Oxygen' rel='stylesheet' type='text/css'>
</head>
<body bgcolor="#FFFFFF">

<?php
   $user=$_POST['user'];
   $ubicacion=$_POST['ubicacion'];
   require_once("dbcontroller.php");
   $db_handle = new DBController();
   if($_POST['Guardar'])
   {
     $id=$_POST['ID_usuario'];
     $password=$_POST['password'];
     $sql_up="UPDATE Usuario SET password='$password' where id_Usuario='$id'";
     //echo $sql_up;
     $r_sql=$db_handle->runQuery($sql_up);
     ?>
     <script>
       window.alert('Modificacion realicada con exito ');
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
   if($_POST['user'])
   {
     $key=$_POST['user'];
     $sql="select * from Usuario where usuario = '$key'";
     $r_unidad=$db_handle->runQuery($sql);
     foreach ($r_unidad as $r2)
     {
       $ID_usuario=$r2['id_Usuario'];
       $nombre=$r2['nombre'];
       $password=$r2['password'];
     }
   }
  if (!$user)
    echo "El usuario $user no fue encontrado";
  else
  {
  ?>
    
    
  <div class="container">
   <div class="row main">
		<div class="main-login main-center">   
    <form action="<? echo $PHP_SELF; ?>" name="modificacion" method="post"> 
 
    
		<div class="form-group ">
					  <h2>CAMBIO DE CONTRASEÑA</h2>
					 
			</div>
     		 <div class="form-group">
				<label for="ubicacion" class="cols-sm-2 control-label">Nombre de usuario:</label>
				<div class="cols-sm-10">
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-user"></i></span>
						<input type="text" readonly class="form-control" name="nombreusuario" value="<?php echo $nombre; ?>" />
						 <input type="hidden" name="ID_usuario" value="<?php echo $ID_usuario; ?>" />
					</div>
				</div>
			</div>
			<div class="form-group">
				<label for="ubicacion" class="cols-sm-2 control-label">Nueva contraseña:</label>
				<div class="cols-sm-10">
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-asterisk"></i></span>
						 <input type="text" name="password" value="<?php echo $password; ?>" size="20" class="form-control" />
					</div>
				</div>
			</div>
            <div class="form-group ">
					 <input type="submit" name="Guardar"  id="continuar" value="Guardar Cambios" class="btn btn-primary btn-lg btn-block login-button" />
					 
			</div>
      	    		
		
   
    
      <input type="hidden" name="user" value="<?php echo $user; ?>" />
      <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
     
    </form>
     
  <?php
  }
?> <div class="form-group ">
<form action="menu.php" name="menu" method="post">
  <input type="hidden" name="user" value="<?php echo $user; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
   
   <div align="center">
       <input type="submit" name="regresar" value="Regresar a Menu Principal"  id="continuar" value="Guardar Cambios" class="btn btn-primary btn-lg btn-block login-button" />
   
   
  </div>
  </form>
  </div>
  
      </div>		
    </div> 
 </div>
</body>
</html>