<?php $folio=$_GET['x']; ?>
<!DOCTYPE HTML>
<html>

<head>
  <title>Resumen de Verificacion <?php echo $folio ?>  </title>
  <script type="text/javascript" src="moment.js"></script>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie-edge">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <link rel="stylesheet" href="estilo.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <!-- Website Font style -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
  <!-- Google Fonts -->
  <link href='https://fonts.googleapis.com/css?family=Passion+One' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Oxygen' rel='stylesheet' type='text/css'>

  <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
</head>

<body bgcolor="#FFFFFF">
  <script>
    function myFunction() {
      var fecha_cap = document.getElementById("fecha_prox").value;
      var ss = document.getElementById("fecha_prox").value;
      var seg = document.getElementById("segundos").value;
      fecha_cap = fecha_cap.substr(0, 10);
      var fech = ss.substr(0, 16);


      var prox = moment().add(3, 'months').format('YYYY-MM-DD');
      // document.getElementById("demo").innerHTML=fecha_cap;
      var hoy = moment().format('YYYY-MM-DD');
      if (fecha_cap > prox) {
        alert("NO PUEDES CAPTURAR UNA FECHA MAYOR A 90 DIAS");
        document.getElementById('guardar').disabled = true;
      } else {
        if (fecha_cap < hoy) {
          alert("NO PUEDES CAPTURAR UNA FECHA ANTERIOR");
          document.getElementById('guardar').disabled = true;
        } else {
          if (fecha_cap <= prox) {
            var fecha_comp = fech + ":" + seg;
            document.getElementById("fecha_prox").value = String(fecha_comp);
            console.log(fecha_comp);
            document.getElementById('guardar').disabled = false;

          }
        }
      }
    }
  </script>
<!-- 
<script>
	window.fwSettings={
	'widget_id':73000002561
	};
	!function(){if("function"!=typeof window.FreshworksWidget){var n=function(){n.q.push(arguments)};n.q=[],window.FreshworksWidget=n}}() 
</script>
<script type='text/javascript' src='https://widget.freshworks.com/widgets/73000002561.js' async defer></script>
   -->
<?php

  //echo $fechap;
  //echo "<br>";
  //  $fecha_real=("Y-m-d H:i:s",strtotime($fecha_real));
  /* if (!$user || !$ubicacion)
  {
    ?>
      <script>
        window.location.href="http://kpcertification.com/verificacion/";
      </script>
    <?php
  } 
  $q_transportista="SELECT Unidad.idsap, tipo, placa, Transportista.nombre FROM Unidad inner join Transportista where Unidad.idsap=Transportista.idsap and qr='".$_POST['motriz']."'";
  $r_transportista=$db_handle->runQuery($q_transportista);
  foreach ($r_transportista as $rtransportista)
  {
    $nombre=$rtransportista['nombre'];
  }*/
  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $q_verificacion = "SELECT * from Verificacion WHERE Verificacion.ID_verificacion like '$folio'  ";
  $r_verificacion = $db_handle->runQuery($q_verificacion);
  foreach ($r_verificacion as $rverificacion) {
    $cadena = $rverificacion['cadena'];
    $verificador = $rverificacion['usuario'];
    $ubicacion = $rverificacion['ubicacion'];
    $fecha_real = $rverificacion['fecha_real'];
    $configuracion = $rverificacion['configuracion'];
    $transportista = $rverificacion['transportista'];
    $operador = $rverificacion['operador'];
    $p_motriz = $rverificacion['p_motriz'];
    $s_motriz = $rverificacion['s_motriz'];
    $p_semirremolque = $rverificacion['p_semirremolque'];
    $s_semirremolque = $rverificacion['s_semirremolque'];
    $p_convertidor = $rverificacion['p_convertidor'];
    $s_convertidor = $rverificacion['s_convertidor'];
    $p_remolque = $rverificacion['p_remolque'];
    $s_remolquer = $rverificacion['s_remolque'];
    $estatus = $rverificacion['estatus'];
    $comentarios = $rverificacion['comentarios'];
    $tipo = $rverificacion['tipo'];
    $fecha_prox = $rverificacion['fecha_prox'];
    //$folio = $rverificacion['ID_verificacion'];
  }

  ?>

  <form action="resumen2.php" name="verificacion" method="post" enctype="multipart/form-data">
    <div style="text-align: right;">
      Folio: <?php echo " ".$folio ?>
    </div>
    <table width="100%" border="1" align="center">
      <tr>
        <td align="center" valign="middle" bgcolor="#DEDEDE">
          <b>Cadena:</b>
        </td>
        <td align="center" valign="middle" bgcolor="#DEDEDE">
          <b>Verificador:</b>
        </td>
        <td align="center" valign="middle" bgcolor="#DEDEDE">
          <b>U.N.:</b>
        </td>
        <td align="center" valign="middle" bgcolor="#DEDEDE">
          <b> Fecha de Verificacion:</b>
        </td>
      </tr>
      <tr bgcolor="#FFFFFF">
        <td align="center" valign="middle">
          <?php echo $cadena; ?>
        </td>
        <td align="center" valign="middle">
          <?php echo $verificador; ?>
        </td>
        <td align="center" valign="middle">
          <?php echo $ubicacion; ?>
        </td>
        <td align="center" valign="middle">
          <?php echo $fecha_real; ?>
        </td>
      </tr>
      <tr>
        <td align="center" valign="middle" bgcolor="#DEDEDE">
          <b>Configuracion:</b>
        </td>
        <td align="center" valign="middle" colspan="2" bgcolor="#DEDEDE">
          <b>Transportista:</b>
        </td>
        <td align="center" valign="middle" bgcolor="#DEDEDE">
          <b>Operador:</b>
        </td>
      </tr>
      <tr bgcolor="#FFFFFF">
        <td align="center" valign="middle">
          <?php echo $configuracion; ?>
        </td>
        <td align="center" valign="middle" colspan="2">
          <?php echo $transportista; ?>
        </td>
        <td align="center" valign="middle">
          <?php echo $operador; ?>
        </td>
      </tr>
      <tr>
        <td align="center" valign="middle" bgcolor="#DEDEDE">
          <b>P. Motriz / C. Motriz</b>
        </td>
        <td align="center" valign="middle" bgcolor="#DEDEDE">
          <b>P. Semirremolque / C. Semirremolque</b>
        </td>
        <td align="center" valign="middle" bgcolor="#DEDEDE">
          <b> P. Convertidor / C. Convertidor</b>
        </td>
        <td align="center" valign="middle" bgcolor="#DEDEDE">
          <b> P. Remolque / C. Remolque</b>
        </td>
      </tr>
      <tr bgcolor="#FFFFFF">
        <td align="center" valign="middle">
          <?php
          echo "$p_motriz / $s_motriz";
          ?>
        </td>
        <td align="center" valign="middle">
          <?php
          if (!empty($p_semirremolque)) {
            echo "$p_semirremolque / $s_semirremolque";
          }
          ?>
          <input type="hidden" name="p_semirremolque" value="<?php echo $p_semirremolque; ?>" />
          <input type="hidden" name="s_semirremolque" value="<?php echo $s_semirremolque; ?>" />
        </td>
        <td align="center" valign="middle">
          <?php
          if (!empty($p_convertidor)) {
            echo "$p_convertidor / $s_convertidor";
          }
          ?>
          <input type="hidden" name="p_convertidor" value="<?php echo $p_convertidor; ?>" />
          <input type="hidden" name="s_convertidor" value="<?php echo $s_convertidor; ?>" />
        </td>
        <td align="center" valign="middle">
          <?php
          if (!empty($p_remolque)) {
            echo "$p_remolque / $s_remolque";
          }
          ?>
          <input type="hidden" name="p_remolque" value="<?php echo $p_remolque; ?>" />
          <input type="hidden" name="s_remolque" value="<?php echo $s_remolque; ?>" />
        </td>
      </tr>
    </table>
    <br>
    <br>
    <div align="center">
      <font size="5">RESULTADO:</font>
      <?php
      echo "<h2>$estatus</h2>"
      ?>

    </div>


    <div align="center">
      <font size="4"> <b>DETALLE VERIFICACION</b></font>
    </div>
    <table border="1" width="50%" align="center" id="tabla_detalle">
      <tr bgcolor="#C0C0C0">
        <td align="center" valign="middle">
          <b>Componente</b>
        </td>
        <td align="center" valign="middle">
          <b>Seccion</b>
        </td>
        <td align="center" valign="middle">
          <b>Concepto</b>
        </td>
        <td align="center" valign="middle">
          <b>Criticidad</b>
        </td>
        <td align="center" valign="middle">
          <b>Estatus</b>
        </td>
        <td align="center" valign="middle">
          <b>Comentario</b>
        </td>
        <td align="center" valign="middle">
          <b>Medida</b>
        </td>
      </tr>

      <?php
      $q_detalle = "SELECT C.categoria,C.subcategoria,C.campo,D.criticidad,D.estatus,D.comentario,V.descripcion
                    from Detalle as D
                    INNER JOIN Campo as C
                    on D.ID_campo=C.ID_campo
                    INNER JOIN Valor_Detalle as V
                    on D.ID_valor=V.ID_valor
                    WHERE D.ID_verificacion = '$folio'";
      $r_detalle = $db_handle->runQuery($q_detalle);
      foreach ($r_detalle as $rdetalle) {

        echo "
      <tr bgcolor='#FFFFFF'>
          <td valign='middle'>
          {$rdetalle['categoria']}
          </td>
          <td valign='middle'>
          {$rdetalle['subcategoria']}
          </td>
          <td valign='middle'>
          {$rdetalle['campo']}
          </td>
          <td align='center' valign='middle' nowrap>
          {$rdetalle['criticidad']}
          </td>
          <td align='center' valign='middle' nowrap>
          {$rdetalle['estatus']}  
          </td>
          <td align='center' valign='middle' nowrap>
          {$rdetalle['comentario']}
          </td>
          <td align='center' valign='middle' nowrap>
          {$rdetalle['descripcion']}   
          </td>
        </tr>";
      }
      ?>


     
    </table>

    <div class="container">
      <div class="row main">
        <div class="main-login main-center">
          <div class="form-group">
            <label for="Sin Obser" class="cols-sm-2 control-label"> Observaciones:</label>
            <div class="cols-sm-10">
              <div class="input-group">
                <textarea name="observaciones" rows="3" cols="90" placeholder="Sin Observaciones"  class="form-control" readonly><?php echo $comentarios; ?></textarea>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label for="TipoVerificacion" class="cols-sm-2 control-label"> Tipo de Verificacion::</label>
            <div class="cols-sm-10">
              <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-bars"></i></span>
              <input class="form-control" type="text" name="tipo_verif" id="tipo_verif" value="<?php echo $tipo ?>" readonly/>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label for="ProximaVerificacion" class="cols-sm-2 control-label"> Proxima Verificacion:</label>
            <div class="cols-sm-10">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                <input class="form-control" type="text" name="fecha_prox" id="fecha_prox" value="<?php echo $fecha_prox ?>" readonly/>
              </div>
            </div>
          </div>
          <!--<div class="form-group">
            <label for="Correos adicionales" class="cols-sm-2 control-label"> Correos adicionales:</label>
            <div class="cols-sm-10">
              <div class="input-group">
                <textarea class="form-control" name="correos" rows="3" cols="90" placeholder="Correos electronicos adicionales separados por comas (,). Ej. soporte@kplogistics.com.mx, ayuda@kplogistics.com.mx"></textarea>
              </div>
            </div>
          </div>
           <div class="form-group">
            <input type="submit" name="guardar" id="guardar" value="Guardar Verificacion" class="btn btn-primary btn-lg btn-block login-button" />
          </div> -->
  </form>
  <!-- <div class="form-group">
    <form action="menu.php" name="menu" method="post">
      <input type="hidden" name="user" value="<?php echo $user; ?>">
      <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>">
      <input type="submit" name="regresar" value="Regresar a Menu Principal" class="btn btn-primary btn-lg btn-block login-button" id="continuar">
    </form>
  </div> -->

  </div>
  </div>
  </div>
</body>

</html>