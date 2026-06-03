<!DOCTYPE HTML>

<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">

  <title>Menu</title>

  <meta http-equiv="Expires" content="0">
  <meta http-equiv="Last-Modified" content="0">
  <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie-edge">


  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="estilo.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="dist/jquery.fancybox.min.css" />
    <script src="dist/jquery.fancybox.min.js"></script>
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
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
  


  $user = $_POST['user'];
  $ubicacion = $_POST['ubicacion'];
  //echo " Usuario:$user<br>";
  //echo " Ubicacion:$ubicacion<br>";
  if (!$user || !$ubicacion) {
  ?>

    <script>
      window.location.href = "http://kpcertification.com/verificacion/";
    </script>

  <?php

  }
  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $q_usuario = "select * from Usuario where usuario='" . $user . "';";
  $r_usuario = $db_handle->runQuery($q_usuario);
  foreach ($r_usuario as $rusuario) {
    $tipo = $rusuario['tipo'];
  }

  ?>

  <div class="container">
    <div align="center"></div>
    <div class="row main">
      <div class="main-login main-center">
        <div class="form-group ">
          <h1>Consultar documentos</h1>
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
                <input type="text" name="placa" id="pla" maxlength="9" required class="form-control" onblur="getDatosxPlaca()" onchange="getDatosxPlaca()" />
              </div>
            </div>
          </div>
          <div class="form-group">
            <label for="folio_comp" class="cols-sm-2 control-label">Folio de la Calcomania:</label>
            <div class="cols-sm-10">
              <div class="input-group">
                <span class="input-group-addon"><span class="glyphicon">&#xe040;</span></span>
                <input type="text" name="qr" id="qrt" maxlength="8" required class="form-control" />
              </div>
            </div>
          </div>
          <div class="form-group">
            <div id="row1" class="row">

            </div>
            <div id="row2" class="row">
              <!--<div class="col-xs-12 col-sm-6">
                    <a id="f_img_cer_Nem" data-fancybox="gallery" href="#" style="display:none"><img src="#" style="width: 95%;margin-top: 20px;"></a>
                    </div>
                    <div  class="col-xs-12 col-sm-6">
                    <a id="f_img_Mtto" data-fancybox="gallery" href="#" style="display:none"><img src="#" style="width: 95%;margin-top: 20px;"></a>
                    </div>-->
            </div>
          </div>

        </form>
        <div class="form-group ">
          <form action="menu.php" name="menu" method="post">
            <input type="hidden" name="user" value="<?php echo $user = $_POST['user']; ?>" />
            <input type="hidden" name="ubicacion" value="<?php echo $ubicacion = $_POST['ubicacion']; ?>" />
            <div align="center">
              <input type="submit" id="continuar" name="regresar" value="Regresar a Menu Principal" class="btn btn-primary btn-lg btn-block login-button" />
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>



  <script>
    function getDatosxPlaca() {

      let plac = document.getElementById('pla').value;
      //llamada ajax
      $.ajax({
        type: 'GET',
        url: "backend-buscar_docs.php", //url de donde obtener los datos
        data: {
          'placa': plac
        },
        dataType: 'json', //tipo de datos retornados
        //enviar variables como post
      }).done(function(data) {
        /*ejecutar las siguientes instrucciones
         * al terminar de ejecutar la llamada
         * ajax*/
        //convertir el objeto JSON a texto
        var obj = data;

        /*if(document.getElementById("#f_img_cer_FM")){document.getElementById("#f_img_cer_FM").remove();}
      if(document.getElementById("#f_img_pol_seg")){document.getElementById("#f_img_pol_seg").remove();}
      if(document.getElementById("#f_img_cer_Nem")){document.getElementById("#f_img_cer_Nem").remove();}
      if(document.getElementById("#f_img_Mtto")){document.getElementById("#f_img_Mtto").remove();}
*/

        if (obj.error) {
          alert("Matricula no Valida");
          document.getElementById('ID_Unidad').value = "";
          document.getElementById('pla').value = "";
          document.getElementById('qrt').value = "";
          document.querySelector("#row1").innerHTML = "";
          document.querySelector("#row2").innerHTML = "";
        } else {
          document.getElementById('ID_Unidad').value = obj.ID_Unidad;
          document.getElementById('pla').value = obj.placa;
          document.getElementById('qrt').value = obj.qr;

          var element_cer_FM = "";
          var element_pol_seg = "";
          var element_cer_Nem = "";
          var element_Mtto = "";
          if (obj.img_cer_FM) {
            element_cer_FM = "<div class='col-xs-12 col-sm-6'>\
                                <a id='f_img_cer_FM' data-fancybox='gallery' href='" + obj.img_cer_FM + "' >\
                                  <img src='" + obj.img_cer_FM + "' style='width: 95%;margin-top: 20px;'>\
                                </a>\
                              </div>";
          }
          if (obj.img_pol_seg) {
            element_pol_seg = "<div  class='col-xs-12 col-sm-6'>\
                              <a id='f_img_pol_seg' data-fancybox='gallery' href='" + obj.img_pol_seg + "' >\
                                <img src='" + obj.img_pol_seg + "' style='width: 95%;margin-top: 20px;'>\
                              </a>\
                            </div>";
          }
          if (obj.img_cer_Nem) {
            element_cer_Nem = "<div class='col-xs-12 col-sm-6'>\
                                <a id='f_img_cer_Nem' data-fancybox='gallery' href='" + obj.img_cer_Nem + "' >\
                                  <img src='" + obj.img_cer_Nem + "' style='width: 95%;margin-top: 20px;'>\
                                </a>\
                              </div>";
          }
          if (obj.img_Mtto) {
            element_Mtto = "<div  class='col-xs-12 col-sm-6'>\
                          <a id='f_img_Mtto' data-fancybox='gallery' href='" + obj.img_Mtto + "' >\
                            <img src='" + obj.img_Mtto + "' style='width: 95%;margin-top: 20px;'>\
                          </a>\
                        </div>";
          }
          document.querySelector("#row1").innerHTML = element_cer_FM + element_pol_seg;
          document.querySelector("#row2").innerHTML = element_cer_Nem + element_Mtto;
          if (!obj.img_cer_FM && !obj.img_pol_seg && !obj.img_cer_Nem && !obj.img_Mtto) {
            document.querySelector("#row1").innerHTML = "<div class='col-xs-12'><div class='alert alert-warning'>La unidad fue encontrada, pero no tiene documentos cargados.</div></div>";
          }

        }


      }).fail(function() {
        alert("No fue posible consultar los documentos");
        document.querySelector("#row1").innerHTML = "";
        document.querySelector("#row2").innerHTML = "";
      });
    }
  </script>

</body>



</html>
