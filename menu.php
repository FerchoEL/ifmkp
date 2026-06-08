<?php
require_once(__DIR__ . '/bootstrap/app.php');

Auth::requireAuth();

$auth_user = Auth::user() ?: [];
$usuario = (string)($auth_user['usuario'] ?? '');
$nombre = (string)($auth_user['nombre'] ?? '');
$tipo = (string)($auth_user['tipo'] ?? '');
$ubicacion_actual = Auth::ubicacion() ?? '';

if ($usuario === '') {
    header('Location: index.php', true, 302);
    exit;
}

if ($ubicacion_actual === '') {
    header('Location: ubicacion.php', true, 302);
    exit;
}
?>
<!DOCTYPE HTML>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=gb18030">
  <title>Menu</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie-edge">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <link rel="stylesheet" href="estilo.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
  <link rel="stylesheet" href="style.css">
  <link href='https://fonts.googleapis.com/css?family=Passion+One' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Oxygen' rel='stylesheet' type='text/css'>
  <script>
    window.fwSettings = {
      'widget_id': 204000000465
    };
    !function () { if ("function" != typeof window.FreshworksWidget) { var n = function () { n.q.push(arguments) }; n.q = [], window.FreshworksWidget = n } }()
  </script>
  <script type='text/javascript' src='https://euc-widget.freshworks.com/widgets/204000000465.js' async defer></script>
</head>
<body bgcolor="#FFFFFF">

  <div class="container">
    <div class="row main">
      <div class="main-login main-center">
        <div class="form-group">
          <h1>MENÚ PRINCIPAL</h1>
        </div>

        <div class="alert alert-info" role="alert" style="color:#31708f;">
          <strong>Usuario:</strong> <?php echo htmlspecialchars($nombre !== '' ? $nombre : $usuario, ENT_QUOTES, 'UTF-8'); ?><br>
          <strong>Ubicación actual:</strong> <?php echo htmlspecialchars($ubicacion_actual, ENT_QUOTES, 'UTF-8'); ?>
        </div>

        <form action="opc.php" name="menu" method="post">
          <div class="form-group">
            <label for="ubicacion" class="cols-sm-2 control-label">Tipo de Operación:</label>
            <div class="cols-sm-10">
              <div class="input-group">
                <span class="input-group-addon"><i class="glyphicon">&#xe032;</i></span>
                <select name="opc" size="1" class="form-control">
                  <option value="1">Registro Unidad</option>
                  <option value="4">Consulta R&aacute;pida de Componente</option>
                  <option value="2">Verificaci&oacute;n Unidad Completa</option>
                  <option value="5">Unidades Motrices Modificadas</option>
                  <option value="6">Edici&oacute;n Datos Registro</option>
                  <option value="7">Cambio de Contrase&ntilde;a</option>
                  <option value="11">Comprobar datos de registro</option>
                  <option value="12">Subir fotografía de documentos</option>
                  <option value="13">Consultar documentos</option>
                  <option value="14">Consultar verificaciones capturadas</option>
                  <?php if (Auth::isAdmin()): ?>
                    <option value="15">Usuarios</option>
                  <?php endif; ?>
<?php if ((int)$tipo === 0 || (int)$tipo === 1): ?>
    <option value="10">Reportes</option>
<?php else: ?>
    <option value="8">Reporte Historico de Componentes Registrados</option>
    <option value="9">Reporte Historico de Verificaciones Realizadas</option>
<?php endif; ?>
                </select>
              </div>
            </div>
          </div>

          <div class="form-group">
            <input type="submit" name="continuar" id="continuar" class="btn btn-primary btn-lg btn-block login-button" value="Continuar" />
          </div>
        </form>

        <div class="form-group">
          <form action="ubicacion.php" method="post">
            <div class="form-group">
              <input type="submit" class="btn btn-default btn-lg btn-block" value="Cambiar ubicación" />
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
