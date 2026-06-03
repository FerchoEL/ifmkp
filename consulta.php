<!DOCTYPE html>
<html lang="es">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Consulta Rapida de Unidades</title>
<?php
  $user=$_POST['user'];
   $ubicacion=$_POST['ubicacion'];

?>

 <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 <meta http-equiv="x-ua-compatible" content="ie-edge">
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
 <link rel="stylesheet" href="estilo.css">
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
 <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
 <!-- Website Font style -->
	    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
		<link rel="stylesheet" href="style.css">
		<!-- Google Fonts -->
		<link href='https://fonts.googleapis.com/css?family=Passion+One' rel='stylesheet' type='text/css'>
		<link href='https://fonts.googleapis.com/css?family=Oxygen' rel='stylesheet' type='text/css'>
<script type="text/javascript">
$(document).ready(function(){
    $("#calcomania").on("keyup input", function(){
        /* Get input value on change */
        var inputVal = $(this).val();
        var resultDropdown = $("#res");
        if(inputVal.length){
            $.get("backend-consulta.php", {term: inputVal}).done(function(data){
                // Display the returned data in browser
                resultDropdown.html(data);
            });
        } else{
            resultDropdown.empty();
        }
    });
    
    // Set search input value on click of result item

});
</script>
</head>
<body>
<div class="container"> 
  	 <div class="row main">
		<div class="main-login main-center">  
	        	<div class="form-group ">
					  <h2>CONSULTA DE COMPONENTE</h2>
					 
		    	</div>
         <div class="form-group">
				<label for="ubicacion" class="cols-sm-2 control-label"> Matricula:</label>
				<div class="cols-sm-10">
					  <div class="input-group">
					    <span class="input-group-addon"><i class="glyphicon glyphicon-search"></i></span>
					    <input id="calcomania" name="calcomania" size="7" maxlength="8" type="text" autocomplete="off" placeholder="Ingrese Matricula" onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" class="form-control"/>
                         
                        </div>
                    </div>
                </div>
                
            
                
               
              
            
        
<form accept-charset="utf-8" action="menu.php" name="menu" method="post">
  <input type="hidden" name="user" value="<?php echo $user; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
  <div class="form-group">
      
    <input type="submit" name="regresar" value="Regresar a Menú Principal" id="regresar" class="btn btn-primary btn-lg btn-block login-button"/>
  </div>
</form>

</div>
  </div>
                </div>
<div class"search"> 
<div class="result" name="res" id="res" align="center"></div> </div>  </div>  
</div> 
  
</body>
</html>