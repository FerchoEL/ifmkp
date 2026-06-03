<!DOCTYPE HTML >

<html>
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">

 <title>Menu</title>

 
 <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 <meta http-equiv="x-ua-compatible" content="ie-edge">
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
 <link rel="stylesheet" href="estilo.css">
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
 <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
 <!-- Website Font style -->
	    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
		
		<!-- Google Fonts -->
		<link href='https://fonts.googleapis.com/css?family=Passion+One' rel='stylesheet' type='text/css'>
		<link href='https://fonts.googleapis.com/css?family=Oxygen' rel='stylesheet' type='text/css'>
    <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
    <script src='https://kit.fontawesome.com/a076d05399.js'></script>

</head>

<body bgcolor="#FFFFFF">

<?php 

    $user=$_POST['user'];
    $ubicacion=$_POST['ubicacion'];
    //echo " Usuario:$user<br>";
    //echo " Ubicacion:$ubicacion<br>";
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
   $q_usuario="select * from Usuario where usuario='".$user."';";
   $r_usuario=$db_handle->runQuery($q_usuario);
   foreach ($r_usuario as $rusuario)
   {
     $tipo=$rusuario['tipo'];
   }

?>



  <div class="container">
    <div align="center"></div>
      <div class="row main">
          <div class="main-login main-center">  
            <div class="form-group ">
                    <h1>Buscar Unidad</h1>
            </div>
            <form action="guardar_doc.php" name="menu" method="post">
              <input type="hidden" name="user" value="<?php echo $user; ?>" />
              <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
              <input type="hidden" name="ID_Unidad" id="ID_Unidad" />
              <div class="form-group">
                <label for="folio_comp" class="cols-sm-2 control-label">Placa:</label>
                <div class="cols-sm-10">
                  <div class="input-group">
                    <span class="input-group-addon"><span class="glyphicon">&#xe040;</span></span>
                    <input type="text" name="placa" id="pla"  minlength="8" maxlength="8" required class="form-control" onblur="getDatosxPlaca()" onchange="getDatosxPlaca()"/>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label for="folio_comp" class="cols-sm-2 control-label">Folio de la Calcomania:</label>
                <div class="cols-sm-10">
                  <div class="input-group">
                    <span class="input-group-addon"><span class="glyphicon">&#xe040;</span></span>
                    <input type="text" name="qr" id="qrt"  minlength="7" maxlength="8" required class="form-control" />
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label for="folio_comp" class="cols-sm-2 control-label">Configuracion:</label>
                <div class="cols-sm-10">
                  <div class="input-group">
                    <span class="input-group-addon"><span class="fas fa-cog"></span></span>
                    <input type="text" name="configuracion" id="configuracion"  minlength="7" maxlength="7" required class="form-control" />
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label for="folio_comp" class="cols-sm-2 control-label">Tipo de unidad:</label>
                <div class="cols-sm-10">
                  <div class="input-group">
                    <span class="input-group-addon"><span class='fas fa-truck'></span></span>
                    <input type="text" name="Tipo_unidad" id="Tipo_unidad"  minlength="7" maxlength="7" required class="form-control" />
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label for="folio_comp" class="cols-sm-2 control-label">Tipo de placa:</label>
                <div class="cols-sm-10">
                  <div class="input-group">
                    <span class="input-group-addon"><span class="far fa-file-alt"></span></span>
                    <input type="text" name="Tipo_placa" id="Tipo_placa"  minlength="7" maxlength="7" required class="form-control" />
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label for="folio_comp" class="cols-sm-2 control-label">Permiso:</label>
                <div class="cols-sm-10">
                  <div class="input-group">
                    <span class="input-group-addon"><span class="far fa-file-powerpoint"></span></span>
                    <input type="text" name="Permiso" id="Permiso"  minlength="7" maxlength="7" required class="form-control" />
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label for="ubicacion" class="cols-sm-2 control-label"> Documentos:</label>
                <div class="cols-sm-10 ">
                  <div class="input-group">
                    <span class="input-group-addon"><i class="glyphicon">&#xe032;</i></span>
                    
                    <select multiple name="documentos[]" id="documentos" class="form-control" required> 
                      <option value="1">Certificado de condiciones fisico-mecánicas</option> 
                      <option value="2">Certificado no emisiones</option> 
                      <option value="3">Póliza de seguros (Daños a terceros)</option> 
                      <option value="4">Rutinas de mantenimiento</option>                
                    </select>
                  </div>
                </div>
              </div>
              <div class="form-group ">
                  <input type="submit" name="continuar" id="continuar" class="btn btn-primary btn-lg btn-block login-button"  value="Continuar" />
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



<script>
function getDatosxPlaca() {
   
  let plac= document.getElementById('pla').value;
  

    //llamada ajax
    $.ajax({
      type: 'GET',
      url: "backend-busquedaP.php", //url de donde obtener los datos
      data:{'placa':plac},
      dataType: 'json', //tipo de datos retornados
    //enviar variables como post
  }).done(function (data){
      /*ejecutar las siguientes instrucciones
      * al terminar de ejecutar la llamada
      * ajax*/
      var obj = data;

    
      /*asignar los valores obtenidos del objeto
      * a cada unos de losc controlres deseados
      * en el formulario*/
    
      if(obj.error){
      alert("Matricula no Valida");
      document.getElementById('ID_Unidad').value="";
      document.getElementById('pla').value="";
      document.getElementById('qrt').value="";
      document.getElementById('configuracion').value="";
      document.getElementById('Tipo_unidad').value="";
      document.getElementById('Tipo_placa').value="";
      document.getElementById('Permiso').value="";
      $('#documentos').html("");
      }
      else{
      document.getElementById('ID_Unidad').value=obj.ID_Unidad;
      document.getElementById('pla').value=obj.placa;
      document.getElementById('qrt').value=obj.qr;
      document.getElementById('configuracion').value=obj.conf;
      document.getElementById('Tipo_unidad').value=obj.tipo_unidad;
      document.getElementById('Tipo_placa').value=obj.t_placa;
      document.getElementById('Permiso').value=obj.permiso;
      $('#documentos').html(obj.opciones);
      }
      
      
    }).fail(function (){
      alert("No fue posible buscar la unidad");
      document.getElementById('ID_Unidad').value="";
      document.getElementById('qrt').value="";
      document.getElementById('configuracion').value="";
      document.getElementById('Tipo_unidad').value="";
      document.getElementById('Tipo_placa').value="";
      document.getElementById('Permiso').value="";
      $('#documentos').html("");
    }); 


}
</script>

</body>



</html>

