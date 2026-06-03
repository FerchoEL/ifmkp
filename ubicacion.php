<?php
require_once(__DIR__ . '/bootstrap/app.php');
require_once("dbcontroller.php");

Auth::requireAuth();

$db_handle = new DBController();
$auth_user = Auth::user() ?: [];

$usuario = (string)($auth_user['usuario'] ?? '');
$nombre = (string)($auth_user['nombre'] ?? '');
$ubicaciones_autorizadas = (string)($auth_user['ubicacion'] ?? '');
$ubicacion_actual = Auth::ubicacion() ?? '';
$mensaje = '';

if ($usuario === '') {
    header('Location: index.php');
    exit;
}

function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function cargarUbicacionesAutorizadas(DBController $db_handle, string $ubicaciones_autorizadas): array
{
    $ubicaciones_autorizadas = trim($ubicaciones_autorizadas);

    if ($ubicaciones_autorizadas === '') {
        return $db_handle->runQuery("SELECT ID_ubicacion, ubicacion FROM Ubicacion ORDER BY ubicacion");
    }

    $ids = array_values(array_filter(array_map('trim', explode(',', $ubicaciones_autorizadas)), 'strlen'));
    $ids = array_map('intval', $ids);
    $ids = array_filter($ids, static function ($id) {
        return $id > 0;
    });

    if (empty($ids)) {
        return $db_handle->runQuery("SELECT ID_ubicacion, ubicacion FROM Ubicacion ORDER BY ubicacion");
    }

    $sql = "SELECT ID_ubicacion, ubicacion FROM Ubicacion WHERE ID_ubicacion IN (" . implode(',', $ids) . ") ORDER BY ubicacion";
    $rows = $db_handle->runQuery($sql);

    if (empty($rows)) {
        return $db_handle->runQuery("SELECT ID_ubicacion, ubicacion FROM Ubicacion ORDER BY ubicacion");
    }

    return $rows;
}

$ubicaciones_disponibles = cargarUbicacionesAutorizadas($db_handle, $ubicaciones_autorizadas);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['continuar'])) {
    $seleccion = trim($_POST['ubicacion'] ?? '');

    if ($seleccion === '') {
        $mensaje = 'Debes seleccionar una ubicación para continuar.';
    } else {
        $permitida = false;
        foreach ($ubicaciones_disponibles as $ubic) {
            if ((string)$ubic['ubicacion'] === $seleccion) {
                $permitida = true;
                break;
            }
        }

        if (!$permitida) {
            $mensaje = 'La ubicación seleccionada no está autorizada para este usuario.';
        } else {
            Auth::setUbicacion($seleccion);
            session_write_close();
            header('Location: menu.php', true);
            exit;
        }
    }
}

$alerta_bienvenida = $nombre !== '' ? 'Bienvenido ' . $nombre : 'Seleccione su ubicación';
?>
<!DOCTYPE HTML>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Seleccione su Ubicacion</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie-edge">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <link rel="stylesheet" href="estilo.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css?family=Passion+One" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Oxygen" rel="stylesheet" type="text/css">
</head>
<body bgcolor="#FFFFFF">

  <script>
    alert('<?php echo h($alerta_bienvenida); ?>');
  </script>

  <form action="ubicacion.php" name="ubicacion" method="post">
    <div class="container">
      <div class="row main">
        <div class="main-login main-center">
          <div class="form-group">
            <h2>UBICACIÓN:</h2>
          </div>

          <?php if ($mensaje !== ''): ?>
            <div class="alert alert-warning" role="alert">
              <?php echo h($mensaje); ?>
            </div>
          <?php endif; ?>

          <div class="form-group">
            <label for="ubicacion" class="cols-sm-2 control-label">Seleccionar ubicación:</label>
            <div class="cols-sm-10">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
                <select name="ubicacion" size="1" class="form-control" required>
                  <option value="" <?php echo $ubicacion_actual === '' ? 'selected' : ''; ?>>---------------</option>
                  <?php foreach ($ubicaciones_disponibles as $ubics): ?>
                    <option value="<?php echo h($ubics['ubicacion']); ?>" <?php echo $ubicacion_actual === $ubics['ubicacion'] ? 'selected' : ''; ?>>
                      <?php echo h($ubics['ubicacion']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>

          <div class="form-group">
            <input type="submit" name="continuar" id="continuar" class="btn btn-primary btn-lg btn-block login-button" value="Continuar" />
          </div>
        </div>
      </div>
    </div>
  </form>

</body>
</html>
