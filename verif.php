<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>

<head>
  <title>Identificacion Componentes</title>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie-edge">
  
  <link rel="stylesheet" href="estilo.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <!-- Website Font style -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
      <link rel="stylesheet" href="style2.css">
      <!-- Google Fonts -->
      <link href='https://fonts.googleapis.com/css?family=Passion+One' rel='stylesheet' type='text/css'>
      <link href='https://fonts.googleapis.com/css?family=Oxygen' rel='stylesheet' type='text/css'>

  <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
  <script type="text/javascript">

    function xyz(){
      var boton = 0;
      
      var f = 1;
      var t = 0;
      var inclusions1 = [];
      var incCount = document.getElementsByName("errores[]").length;
      for(i=0;i<incCount;i++){
          inclusions1[i] = document.getElementsByName("errores[]")[i].value; 

            if(inclusions1[i]== "false"){
              boton=boton+f;
            }else{
              boton=boton+t;
            }
      };
      if(boton >= 1){
        document.getElementById("guardar").disabled = true;
      }else{
        document.getElementById("guardar").disabled = false;  
      }
    }         
                  

  $(document).ready(function(){
    var ubic='<?php echo $_POST['ubicacion'] ?>';
    var user='<?php echo $_POST['user'] ?>';
      $('.101-box input[type="text"]').on("keyup input", function(){
          /* Get input value on change */
          var inputVal = $(this).val();
          var resultDropdown = $(this).siblings(".101-result");
          if(inputVal.length){
              $.get("backend-search.php?tipo=Camioneta&ubic="+ubic+"&user="+user, {term: inputVal}).done(function(data){
                  // Display the returned data in browser
                  resultDropdown.html(data);
              });
          } else{
              resultDropdown.empty();
          }
      });
  });

  $(document).ready(function(){
    var ubic='<?php echo $_POST['ubicacion'] ?>';
    var user='<?php echo $_POST['user'] ?>';
      $('.102-box input[type="text"]').on("keyup input", function(){
          /* Get input value on change */
          var inputVal = $(this).val();
          var resultDropdown = $(this).siblings(".102-result");
          if(inputVal.length){
              $.get("backend-search.php?tipo=Convertidor&ubic="+ubic+"&user="+user, {term: inputVal}).done(function(data){
                  // Display the returned data in browser
                  resultDropdown.html(data);
              });
          } else{
              resultDropdown.empty();
          }
      });
  });

  $(document).ready(function(){
    var ubic='<?php echo $_POST['ubicacion'] ?>';
    var user='<?php echo $_POST['user'] ?>';
      $('.103-box input[type="text"]').on("keyup input", function(){
          /* Get input value on change */
          var inputVal = $(this).val();
          var resultDropdown = $(this).siblings(".103-result");
          if(inputVal.length){
              $.get("backend-search.php?tipo=Remolque Plataforma&ubic="+ubic+"&user="+user, {term: inputVal}).done(function(data){
                  // Display the returned data in browser
                  resultDropdown.html(data);
              });
          } else{
              resultDropdown.empty();
          }
      });
  });

  $(document).ready(function(){
    var ubic='<?php echo $_POST['ubicacion'] ?>';
    var user='<?php echo $_POST['user'] ?>';
      $('.104-box input[type="text"]').on("keyup input", function(){
          /* Get input value on change */
          var inputVal = $(this).val();
          var resultDropdown = $(this).siblings(".104-result");
          if(inputVal.length){
              $.get("backend-search.php?tipo=Remolque Tanque&ubic="+ubic+"&user="+user, {term: inputVal}).done(function(data){
                  // Display the returned data in browser
                  resultDropdown.html(data);
              });
          } else{
              resultDropdown.empty();
          }
      });
  });

  $(document).ready(function(){
    var ubic='<?php echo $_POST['ubicacion'] ?>';
    var user='<?php echo $_POST['user'] ?>';
      $('.105-box input[type="text"]').on("keyup input", function(){
          /* Get input value on change */
          var inputVal = $(this).val();
          var resultDropdown = $(this).siblings(".105-result");
          if(inputVal.length){
              $.get("backend-search.php?tipo=Remolque Tolva&ubic="+ubic+"&user="+user, {term: inputVal}).done(function(data){
                  // Display the returned data in browser
                  resultDropdown.html(data);
              });
          } else{
              resultDropdown.empty();
          }
      });
  });

  $(document).ready(function(){
      var ubic='<?php echo $_POST['ubicacion'] ?>';
    var user='<?php echo $_POST['user'] ?>';
      $('.106-box input[type="text"]').on("keyup input", function(){
          /* Get input value on change */
          var inputVal = $(this).val();
          var resultDropdown = $(this).siblings(".106-result");
          if(inputVal.length){
              $.get("backend-search.php?tipo=Remolque Volteo&ubic="+ubic+"&user="+user, {term: inputVal}).done(function(data){
                  // Display the returned data in browser
                  resultDropdown.html(data);
              });
          } else{
              resultDropdown.empty();
          }
      });
  });

  $(document).ready(function(){
    var ubic='<?php echo $_POST['ubicacion'] ?>';
    var user='<?php echo $_POST['user'] ?>';
      $('.107-box input[type="text"]').on("keyup input", function(){
          /* Get input value on change */
          var inputVal = $(this).val();
          var resultDropdown = $(this).siblings(".107-result");
          if(inputVal.length){
              $.get("backend-search.php?tipo=Tractocamion&ubic="+ubic+"&user="+user, {term: inputVal}).done(function(data){
                  // Display the returned data in browser
                  resultDropdown.html(data);
              });
          } else{
              resultDropdown.empty();
          }
      });
  });

  $(document).ready(function(){
    var ubic='<?php echo $_POST['ubicacion'] ?>';
    var user='<?php echo $_POST['user'] ?>';
      $('.108-box input[type="text"]').on("keyup input", function(){
          /* Get input value on change */
          var inputVal = $(this).val();
          var resultDropdown = $(this).siblings(".108-result");
          if(inputVal.length){
              $.get("backend-search.php?tipo=Unitario Plataforma&ubic="+ubic+"&user="+user, {term: inputVal}).done(function(data){
                  // Display the returned data in browser
                  resultDropdown.html(data);
              });
          } else{
              resultDropdown.empty();
          }
      });
  });

  $(document).ready(function(){
    var ubic='<?php echo $_POST['ubicacion'] ?>';
    var user='<?php echo $_POST['user'] ?>';
      $('.109-box input[type="text"]').on("keyup input", function(){
          /* Get input value on change */
          var inputVal = $(this).val();
          var resultDropdown = $(this).siblings(".109-result");
          if(inputVal.length){
              $.get("backend-search.php?tipo=Unitario Tanque&ubic="+ubic+"&user="+user, {term: inputVal}).done(function(data){
                  // Display the returned data in browser
                  resultDropdown.html(data);
              });
          } else{
              resultDropdown.empty();
          }
      });
  });

  $(document).ready(function(){
    var ubic='<?php echo $_POST['ubicacion'] ?>';
    var user='<?php echo $_POST['user'] ?>';
      $('.110-box input[type="text"]').on("keyup input", function(){
          /* Get input value on change */
          var inputVal = $(this).val();
          var resultDropdown = $(this).siblings(".110-result");
          if(inputVal.length){
              $.get("backend-search.php?tipo=Unitario Tolva&ubic="+ubic+"&user="+user, {term: inputVal}).done(function(data){
                  // Display the returned data in browser
                  resultDropdown.html(data);
              });
          } else{
              resultDropdown.empty();
          }
      });
  });

  $(document).ready(function(){
    var ubic='<?php echo $_POST['ubicacion'] ?>';
    var user='<?php echo $_POST['user'] ?>';
      $('.111-box input[type="text"]').on("keyup input", function(){
          /* Get input value on change */
          var inputVal = $(this).val();
          var resultDropdown = $(this).siblings(".111-result");
          if(inputVal.length){
              $.get("backend-search.php?tipo=Unitario Volteo&ubic="+ubic+"&user="+user, {term: inputVal}).done(function(data){
                  // Display the returned data in browser
                  resultDropdown.html(data);
              });
          } else{
              resultDropdown.empty();
          }
      });
  });

  $(document).ready(function(){
    var ubic='<?php echo $_POST['ubicacion'] ?>';
    var user='<?php echo $_POST['user'] ?>';
      $('.112-box input[type="text"]').on("keyup input", function(){
          /* Get input value on change */
          var inputVal = $(this).val();
          var resultDropdown = $(this).siblings(".112-result");
          if(inputVal.length){
              $.get("backend-search.php?tipo=Remolque Movil&ubic="+ubic+"&user="+user, {term: inputVal}).done(function(data){
                  // Display the returned data in browser
                  resultDropdown.html(data);
              });
          } else{
              resultDropdown.empty();
          }
      });
  });
  </script>

</head>
<body bgcolor="#FFFFFF">


<div class="container">
   <div class="row main">
		<div class="main-login main-center">  
	    	<div class="form-group ">
					  <h2>COMPONENTES</h2>
					  </div>

<form action="verificacion.php" name="verif" method="get">



<?php
  $conf=$_POST['conf'];
  $ubic=$_POST['ubicacion'];
  $ID_cadena=$_POST['cadena'];
  $latitud=$_POST['latitud'];
  $longitud=$_POST['longitud'];
  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $query ="SELECT * FROM Cadena where ID_Cadena='$ID_cadena'";
  $results = $db_handle->runQuery($query);
  foreach($results as $r)
  {
    $cadena=$r['cadena'];
  }
  $usuario=$_POST['user'];
  $q_fecha="select DATE_ADD(NOW(), INTERVAL 0 HOUR) as fecha";
  $r_fecha=$db_handle->runQuery($q_fecha);
  foreach ($r_fecha as $rfecha)
  {
    $fecha=$rfecha['fecha'];
  }
  $fecha=str_replace(" ","T",$fecha);
  //echo "$usuario <br> $ubic <br> $cadena";
  if (!$usuario || !$ubic || !$cadena || !$conf )
  {
    ?>
      <script>
        window.location.href="http://kpcertification.com/verificacion/";
      </script>
    <?php
  }

 switch($conf)
  {
    case "c": $configuracion="Camioneta";
              break;
    case "up": $configuracion="Unitario Plataforma";
               break;
    case "ut": $configuracion="Unitario Tolva";
               break;
    case "uv": $configuracion="Unitario Volteo";
               break;
    case "uq": $configuracion="Unitario Tanque";
               break;
    case "sp": $configuracion="Trailer Plataforma";
               break;
    case "st": $configuracion="Trailer Tolva";
               break;
    case "sq": $configuracion="Trailer Tanque";
               break;
    case "sv": $configuracion="Trailer Volteo";
               break;
    case "fp": $configuracion="Full Plataforma";
               break;
    case "fq": $configuracion="Full Tanque";
               break;
    case "ft": $configuracion="Full Tolva";
               break;
    case "fv": $configuracion="Full Volteo";
               break;
                case "spc": $configuracion="Trailer Piso Movil";
               break;
                case "fpc": $configuracion="Full Piso Movil";
               break;
  }

?>

<input type="hidden" name="conf" value="<?php echo $conf; ?>" />
<input type="hidden" name="ubic" value="<?php echo $ubic; ?>" />
<input type="hidden" name="cadena" value="<?php echo $cadena; ?>" />
<input type="hidden" name="usuario" value="<?php echo $usuario; ?>" />
<input type="hidden" name="latitud" value="<?php echo $latitud; ?>" />
<input type="hidden" name="longitud" value="<?php echo $longitud; ?>" />
<input type="hidden" name="errores[]" id="errores" />


    
           <div class="form-group">
				<label for="conf_unidad" class="cols-sm-2 control-label"> Fecha y Hora de Verificacion:</label>
				<div class="cols-sm-10">
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-search"></i></span>
						 <input type="datetime-local" name="fecha_real" value="<?php echo $fecha; ?>" size="20"  class="form-control"  />
				   </div>
				</div>
			</div>
			
<table width="100%" border="0" class="table table-condensed" align="center">
    
       <tr>
   <td width="50%"  align="right" valign="middle">
   <b>Tipo de Unidad:</b>
   </td>
   <td width="50%"  align="left" valign="middle">
   <?php echo $configuracion  ?>
   </td>
</tr>
<tr>
   <td width="50%"  align="right" valign="middle">
   <b>Cadena:</b>
   </td>
   <td width="50%"  align="left" valign="middle">
   <?php echo $cadena  ?>
   </td>
</tr>

<tr>
   <td width="50%"  align="center" valign="middle" colspan='2'>
  <b> Unidades (Componentes):</b>
   </td>
</tr>   
<tr>   
   <td width="50%"  align="left" valign="middle" colspan='2'>
   <?php
   $uni="";
     switch($conf)
  {
    case "c": ?>
              <div class="101-box">
                Unidad Motriz: 
                <input type="text" class="form-control" name="unidad[motriz]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" />
                <div class="101-result"></div>
              </div>
              <?php
              break;
    case "up": ?>
               <div class="108-box">
                 Unidad Motriz: <input type="text" class="form-control" name="unidad[motriz]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" />
                 <div class="108-result"></div>
              </div>
               <?php
               break;
    case "ut": ?>
               <div class="110-box">
                 Unidad Motriz: <input type="text" class="form-control" name="unidad[motriz]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" />
                 <div class="110-result"></div>
              </div>
               <?php
               break;
    case "uv": ?>
               <div class="111-box">
                 Unidad Motriz: <input type="text" class="form-control" name="unidad[motriz]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" />
                 <div class="111-result"></div>
              </div>
               <?php
               break;
    case "uq": ?>
               <div class="109-box">
                 Unidad Motriz: <input type="text" class="form-control" name="unidad[motriz]" size="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" />
                 <div class="109-result"></div>
              </div>
               <?php
               break;
    case "sp": ?>
               <div class="107-box">
                 Unidad Motriz: <input type="text" class="form-control" name="unidad[motriz]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" /><br>
                 <div class="107-result"></div>
               </div>
               <div class="103-box">
                 Semirremolque: <input type="text" class="form-control" name="unidad[semirremolque]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" /><br>
                 <div class="103-result"></div>
               </div>
               <?php
               break;
    case "st":  ?>
                <div class="107-box">
                  Unidad Motriz: <input type="text" class="form-control" name="unidad[motriz]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" /><br>
                  <div class="107-result"></div>
                </div>
                <div class="105-box">
                  Semirremolque: <input type="text" class="form-control" name="unidad[semirremolque]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" /><br>
                  <div class="105-result"></div>
                </div>
                <?php
                break;
    case "sq": ?>
               <div class="107-box">
                 Unidad Motriz: <input type="text" class="form-control" name="unidad[motriz]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" /><br>
                 <div class="107-result"></div>
               </div>
               <div class="104-box">
                 Semirremolque: <input type="text" class="form-control" name="unidad[semirremolque]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" /><br>
                 <div class="104-result"></div>
               </div>
               <?php
               break;
    case "sv": ?>
               <div class="107-box">
                 Unidad Motriz: <input type="text" class="form-control" name="unidad[motriz]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" /><br>
                 <div class="107-result"></div>
               </div>
               <div class="106-box">
                 Semirremolque: <input type="text" class="form-control" name="unidad[semirremolque]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" /><br>
                 <div class="106-result"></div>
               </div>
               <?php
               break;
    case "fp": ?>
               <div class="107-box">
                 Unidad Motriz: <input type="text" class="form-control" name="unidad[motriz]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" /><br>
                 <div class="107-result"></div>
               </div>
               <div class="103-box">
                 Semirremolque: <input type="text" class="form-control" name="unidad[semirremolque]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" /><br>
                 <div class="103-result"></div>
               </div>
               <div class="102-box">
                 Convertidor: <input type="text" class="form-control" name="unidad[convertidor]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" /><br>
                 <div class="102-result"></div>
               </div>
               <div class="103-box">
                 Remolque: <input type="text" class="form-control" name="unidad[Remolque]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="8" /><br>
                 <div class="103-result"></div>
               </div>
               <?php
               break;
   case "fq": ?>
               <div class="107-box">
                 Unidad Motriz: <input type="text" class="form-control" name="unidad[motriz]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="107-result"></div>
               </div>
               <div class="104-box">
                 Semirremolque: <input type="text" class="form-control" name="unidad[semirremolque]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required  minlength="7" maxlength="7" /><br>
                 <div class="104-result"></div>
               </div>
               <div class="102-box">
                 Convertidor: <input type="text" class="form-control" name="unidad[convertidor]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="102-result"></div>
               </div>
               <div class="104-box">
                 Remolque: <input type="text" class="form-control" name="unidad[Remolque]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="104-result"></div>
               </div>
               <?php
               break;
    case "ft": ?>
               <div class="107-box">
                 Unidad Motriz: <input type="text" class="form-control" name="unidad[motriz]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="107-result"></div>
               </div>
               <div class="105-box">
                 Semirremolque: <input type="text" class="form-control" name="unidad[semirremolque]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="105-result"></div>
               </div>
               <div class="102-box">
                 Convertidor: <input type="text" class="form-control" name="unidad[convertidor]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="102-result"></div>
               </div>
               <div class="105-box">
                 Remolque: <input type="text" class="form-control" name="unidad[Remolque]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="105-result"></div>
               </div>
               <?php
               break;
    case "fv": ?>
               <div class="107-box">
                 Unidad Motriz: <input type="text" class="form-control" name="unidad[motriz]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="107-result"></div>
               </div>
               <div class="106-box">
                 Semirremolque: <input type="text" class="form-control" name="unidad[semirremolque]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="106-result"></div>
               </div>
               <div class="102-box">
                 Convertidor: <input type="text" class="form-control" name="unidad[convertidor]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="102-result"></div>
               </div>
               <div class="106-box">
                 Remolque: <input type="text" class="form-control" name="unidad[Remolque]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="106-result"></div>
               </div>
               <?php
               break;
               
               
               
                 case "spc": ?>
               <div class="107-box">
                 Unidad Motriz: <input type="text" class="form-control" name="unidad[motriz]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="107-result"></div>
               </div>
               <div class="112-box">
                 Semirremolque: <input type="text" class="form-control" name="unidad[semirremolque]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="112-result"></div>
               </div>
               <?php
               break;
               
                case "fpc": ?>
               <div class="107-box">
                 Unidad Motriz: <input type="text" class="form-control" name="unidad[motriz]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="107-result"></div>
               </div>
               <div class="112-box">
                 Semirremolque: <input type="text" class="form-control" name="unidad[semirremolque]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="112-result"></div>
               </div>
               <div class="102-box">
                 Convertidor: <input type="text" class="form-control" name="unidad[convertidor]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="102-result"></div>
               </div>
               <div class="112-box">
                 Remolque: <input type="text" class="form-control" name="unidad[Remolque]" size="8" maxlength="8" autocomplete="off" placeholder="Calcomania..." onkeypress="return (event.charCode >= 48 && event.charCode <= 90)||(event.charCode >= 97 && event.charCode <= 122)" onchange="this.value=this.value.toUpperCase();" required minlength="7" maxlength="7" /><br>
                 <div class="112-result"></div>
               </div>
               <?php
               break;
  }
   ?>
   </td>
</tr>
</table>
<div class="form-group">
				<label for="conf_unidad" class="cols-sm-2 control-label"> Nombre del Operador:</label>
				<div class="cols-sm-10">
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-search"></i></span>
						  <input type="text" name="operador" size="50" placeholder="Nombre del Operador" required class="form-control" />
				   </div>
				</div>
			</div>
     <div class="form-group ">
        <input type="submit" id="guardar" name="Guardar y Continuar" value="Guardar y Continuar" class="btn btn-primary btn-lg btn-block login-button"/>
      </div>
      

</form>


<div class="form-group ">
      
      
<form action="menu.php" name="menu" method="post">
  <input type="hidden" name="user" value="<?php echo $user=$_POST['user']; ?>" />
  <input type="hidden" name="ubicacion" value="<?php echo $ubicacion=$_POST['ubicacion']; ?>" />
  <div align="center">
    <input type="submit" id="continuar" name="regresar" value="Regresar a Menu Principal" class="btn btn-primary btn-lg btn-block login-button"/>
  </div>
</form>
</div>
		</div>
	</div>
</div>
</body>
</html>
