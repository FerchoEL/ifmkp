<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">



<html>



<head><meta http-equiv="Content-Type" content="text/html; charset=gb18030">

<title>Seleccione su Ubicacion</title>

 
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



<?

  $user=$_GET['usuario'];

  $password=$_POST['password'];

  require_once("dbcontroller.php");

  $db_handle = new DBController();

  $q_usuario ="SELECT * FROM Usuario where usuario='$user'";

  $r_usuario = $db_handle->runQuery($q_usuario);

  $query="select * from Ubicacion order by ubicacion";

  $results=$db_handle->runQuery($query);

  foreach($r_usuario as $rusuario)

  {

    $ubic=$rusuario['ubicacion'];

    $nombre=$rusuario['nombre'];

  }

  $ubicaciones=explode(",", $ubic);

  $i=count($ubicaciones);



?>

 <script>
    alert('Bienvenido <?php echo $nombre; ?>');
   
  </script>
  <form action="menu.php" name="ubicacion" method="post">

  <input type="hidden" name="user" value="<?php echo $user; ?>" />

   <div class="container">
  	 <div class="row main">
		<div class="main-login main-center">   
		<div class="form-group ">
					  <h2>UBICACIÓN:</h2>
					 
			</div>
     		 <div class="form-group">
				<label for="ubicacion" class="cols-sm-2 control-label">Selecciona ubicaci贸n:</label>
				<div class="cols-sm-10">
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
						<select name="ubicacion" size="1" class="form-control" required>
				             <?php
				               for ($j=0; $j<$i; $j++)
				               {
				                 $q_ub="select * from Ubicacion where ID_ubicacion='$ubicaciones[$j]'";
				                 $r_ub = $db_handle->runQuery($q_ub);
				                 foreach($r_ub as $rub)
				                 {
				                   $rid=$rub['ID_ubicacion'];
				                   $rubi=$rub['ubicacion'];
				                 ?>
				                     <option value="<?php echo $rubi; ?>"><?php echo $rubi ?></option>
				                 <?php
				                 }
				               }
				               ?>
				             <option value="" selected>---------------</option>
				           <?php
				               foreach ($results as $ubics)
				               {
				               $ubic=$ubics['ubicacion'];
				             ?>
				                 <option value="<?php echo $ubic; ?>"><?php echo $ubic; ?></option>
				               <?php } ?>
				        </select>  
					</div>
				</div>
			</div>
            <div class="form-group ">
					 <input type="submit" name="continuar" id="continuar" class="btn btn-primary btn-lg btn-block login-button"  value="Continuar" />
			</div>
      	    		
						
							 
							 
					
		</div>		
      </div>
    </div> 

  </form>

  

</body>



</html>