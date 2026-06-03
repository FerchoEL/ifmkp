<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>

<head><meta http-equiv="Content-Type" content="text/html; charset=gb18030">
<title>Nueva Verificacion</title>
 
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
  if (!$user || !$ubicacion)
  {
    ?>
      <script>
        window.location.href="http://kpcertification.com/verificacion/";
      </script>
    <?php
  }
  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $query ="SELECT * FROM Cadena";
  $results = $db_handle->runQuery($query);

?>
<form name="verificacion" method="post"  action="verif.php" id="verificacion">
    <input type="hidden" name="latitud" id="latitud">
   <input type="hidden" name="longitud" id="longitud">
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


<!--
Unidad Motriz: <input type="text" name="unidad[motriz]" value="N/A" size="20" /><br><br>
Semirremlque: <input type="text" name="unidad[semirremolque]" value="N/A" size="20" /><br><br>
Convertidor: <input type="text" name="unidad[convertidor]" value="N/A" size="20" /><br><br>
Remolque: <input type="text" name="unidad[remolque]" value="N/A" size="20" /><br><br>
-->





<div class="container">
   <div class="row main">
		<div class="main-login main-center">  
		<div class="form-group ">
					  <h2>VERIFICACIÓN</h2>
					 
			</div>
			 <div class="form-group">
				<label for="cadena" class="cols-sm-2 control-label"> Cadena:</label>
				<div class="cols-sm-10">
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-industry"></i></span>
						<select name="cadena" size="1" class="form-control" onChange="getConfiguracion(this.value);">
                         <option value="">Seleccione Cadena</option>
                               <?php
                               foreach ($results as $cad)
                               {
                                 $cadena=$cad['cadena'];
                                 ?>
                                   <option value="<?php echo $cad['ID_Cadena']; ?>"><?php echo $cadena; ?></option>
                                 <?php
                               }
                               ?>
                       </select>
					</div>
				</div>
			</div>
			
			
			
			<div class="form-group">
				<label for="conf_unidad" class="cols-sm-2 control-label"> Configuración de unidad:</label>
				<div class="cols-sm-10">
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-truck"></i></span>
						 <select size="1" name="conf" class="form-control" id="configuracion-list">
                             <option value="">Seleccione Configuracion</option>
                            </select>
					</div>
				</div>
			</div>
			
			
            <div class="form-group ">
					 
					  <input type="submit" name="Guardar y Continuar" id="continuar" class="btn btn-primary btn-lg btn-block login-button" value="Guardar y Continuar" />
			</div>
      	    		
						
							 
							 
					
	
</form>
<form action="menu.php" name="menu" method="post">
  <input type="hidden" name="user" value="<?php echo $user; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
  
  
  
   <div class="form-group ">
					  <input type="submit" name="regresar" value="Regresar a Menu Principal" id="continuar" class="btn btn-primary btn-lg btn-block login-button" />
					 
			</div>
			
			
		
</form>




	</div>		
      </div>
    </div>
    
    
    
<!-- Se determina y escribe la localizacion -->
<div id='ubicacion'></div>

<script type="text/javascript">
	if (navigator.geolocation) {
		navigator.geolocation.getCurrentPosition(mostrarUbicacion);
	} else {alert("¡Error! Este navegador no soporta la Geolocalización.");}
function mostrarUbicacion(position) {
    var times = position.timestamp;
	var latitud = position.coords.latitude;
	var longitud = position.coords.longitude;
    var altitud = position.coords.altitude;	
	var exactitud = position.coords.accuracy;	
	var div = document.getElementById("ubicacion");
//	div.innerHTML = "Timestamp: " + times + "<br>Latitud: " + latitud + "<br>Longitud: " + longitud + "<br>Altura en metros: " + altitud + "<br>Exactitud: " + exactitud;	
document.verificacion.latitud.value = latitud;
document.verificacion.longitud.value = longitud;
	}
	
function refrescarUbicacion() {	
	navigator.geolocation.watchPosition(mostrarUbicacion);}	
	

</script>
</body>

</html>