<?php
require_once(__DIR__ . '/bootstrap/app.php');

Auth::requireAuth();

$auth_user = Auth::user() ?: [];
$usuarioSesion = (string)($auth_user['usuario'] ?? '');
$ubicacionSesion = Auth::ubicacion() ?? '';

if ($usuarioSesion === '') {
    header('Location: index.php', true, 302);
    exit;
}

function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function isLegacyPlainPassword(string $stored): bool
{
    return $stored !== '' && !preg_match('/^\$2[aby]\$/', $stored);
}

$repository = new UserRepository();
$mensaje = '';
$error = '';
$exito = '';

$userData = $repository->findByUsername($usuarioSesion);

if (!$userData) {
    header('Location: index.php', true, 302);
    exit;
}

$nombre = (string)($userData['nombre'] ?? '');
$ID_usuario = (int)($userData['id_Usuario'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Guardar'])) {
    $passwordActual = (string)($_POST['password_actual'] ?? '');
    $passwordNueva = (string)($_POST['password_nueva'] ?? '');
    $passwordConfirmacion = (string)($_POST['password_confirmacion'] ?? '');

    if ($passwordActual === '' || $passwordNueva === '' || $passwordConfirmacion === '') {
        $error = 'Todos los campos son obligatorios.';
    } elseif (strlen($passwordNueva) < 8) {
        $error = 'La nueva contraseña debe tener al menos 8 caracteres.';
    } elseif ($passwordNueva !== $passwordConfirmacion) {
        $error = 'La nueva contraseña y la confirmación no coinciden.';
    } else {
        $storedPassword = (string)($userData['password'] ?? '');
        $passwordValida = false;

        if ($storedPassword !== '' && password_verify($passwordActual, $storedPassword)) {
            $passwordValida = true;
        } elseif ($storedPassword !== '' && isLegacyPlainPassword($storedPassword) && hash_equals($storedPassword, $passwordActual)) {
            $passwordValida = true;
        }

        if (!$passwordValida) {
            $error = 'La contraseña actual no es correcta.';
        } else {
            $nuevaHash = password_hash($passwordNueva, PASSWORD_BCRYPT);

            if (!$nuevaHash) {
                $error = 'No fue posible generar el hash de la nueva contraseña.';
            } else {
                if ($repository->updatePassword($ID_usuario, $nuevaHash)) {
                    $exito = 'Contraseña actualizada correctamente.';
                    $userData['password'] = $nuevaHash;
                } else {
                    $error = 'No fue posible actualizar la contraseña.';
                }
            }
        }
    }
}
?>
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
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
  <link rel="stylesheet" href="style.css">
  <link href='https://fonts.googleapis.com/css?family=Passion+One' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Oxygen' rel='stylesheet' type='text/css'>
</head>
<body bgcolor="#FFFFFF">

  <div class="container">
    <div class="row main">
      <div class="main-login main-center">
        <form action="contrasena.php" name="modificacion" method="post">
          <div class="form-group">
            <h2>CAMBIO DE CONTRASEÑA</h2>
          </div>

          <?php if ($error !== ''): ?>
            <div class="alert alert-danger" role="alert">
              <?php echo h($error); ?>
            </div>
          <?php endif; ?>

          <?php if ($exito !== ''): ?>
            <div class="alert alert-success" role="alert">
              <?php echo h($exito); ?>
            </div>
          <?php endif; ?>

          <div class="form-group">
            <label class="cols-sm-2 control-label">Usuario:</label>
            <div class="cols-sm-10">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <input type="text" readonly class="form-control" value="<?php echo h($nombre !== '' ? $nombre : $usuarioSesion); ?>" />
              </div>
            </div>
          </div>

          <div class="form-group">
            <label for="password_actual" class="cols-sm-2 control-label">Contraseña actual:</label>
            <div class="cols-sm-10">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                <input type="password" name="password_actual" id="password_actual" class="form-control" autocomplete="current-password" required />
              </div>
            </div>
          </div>

          <div class="form-group">
            <label for="password_nueva" class="cols-sm-2 control-label">Nueva contraseña:</label>
            <div class="cols-sm-10">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-asterisk"></i></span>
                <input type="password" name="password_nueva" id="password_nueva" class="form-control" autocomplete="new-password" minlength="8" required />
              </div>
            </div>
          </div>

          <div class="form-group">
            <label for="password_confirmacion" class="cols-sm-2 control-label">Confirmar nueva contraseña:</label>
            <div class="cols-sm-10">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-check"></i></span>
                <input type="password" name="password_confirmacion" id="password_confirmacion" class="form-control" autocomplete="new-password" minlength="8" required />
              </div>
            </div>
          </div>

          <div class="form-group">
            <input type="submit" name="Guardar" id="continuar" value="Guardar Cambios" class="btn btn-primary btn-lg btn-block login-button" />
          </div>
        </form>

        <div class="form-group">
          <form action="menu.php" name="menu" method="post">
            <div align="center">
              <input type="submit" name="regresar" value="Regresar a Menu Principal" class="btn btn-primary btn-lg btn-block login-button" />
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
