<?php
require_once(__DIR__ . '/bootstrap/app.php');

Auth::requireAdmin();

$repository = new UserRepository();
$idUsuario = (int) ($_GET['id'] ?? 0);
$usuario = [
    'id_Usuario' => 0,
    'usuario' => '',
    'nombre' => '',
    'tipo' => '',
    'ubicacion' => '',
    'direccion' => '',
    'gerencia' => '',
    'activo' => '1',
];
$error = (string) (Session::get('usuario_form_error', ''));
$mensaje = (string) (Session::get('usuario_form_message', ''));
$old = Session::get('usuario_form_old', []);

if ($error !== '') {
    Session::forget('usuario_form_error');
}

if ($mensaje !== '') {
    Session::forget('usuario_form_message');
}

if (is_array($old) && $old !== []) {
    $usuario = array_merge($usuario, $old);
}

if ($idUsuario > 0) {
    $found = $repository->findById($idUsuario);
    if (!$found) {
        Session::put('usuario_list_message', 'El usuario solicitado no existe.');
        header('Location: usuarios.php', true, 302);
        exit;
    }

    if (!is_array($old) || $old === []) {
        $usuario = array_merge($usuario, $found);
    } else {
        $usuario = array_merge($found, $usuario);
        $usuario['id_Usuario'] = $idUsuario;
    }
}

Session::forget('usuario_form_old');

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title><?php echo $idUsuario > 0 ? 'Editar usuario' : 'Crear usuario'; ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="container" style="margin-top: 30px;">
  <div class="row">
    <div class="col-md-8 col-md-offset-2">
      <div class="panel panel-default">
        <div class="panel-heading">
          <h3 class="panel-title"><?php echo $idUsuario > 0 ? 'Editar usuario' : 'Alta de usuario'; ?></h3>
        </div>
        <div class="panel-body">
          <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?php echo h($error); ?></div>
          <?php endif; ?>

          <?php if ($mensaje !== ''): ?>
            <div class="alert alert-success"><?php echo h($mensaje); ?></div>
          <?php endif; ?>

          <form action="usuario_guardar.php" method="post" autocomplete="off">
            <input type="hidden" name="id_Usuario" value="<?php echo (int) ($usuario['id_Usuario'] ?? 0); ?>">

            <div class="form-group">
              <label for="usuario">Usuario</label>
              <input type="text" class="form-control" id="usuario" name="usuario" maxlength="100" required value="<?php echo h($usuario['usuario'] ?? ''); ?>">
            </div>

            <div class="form-group">
              <label for="nombre">Nombre</label>
              <input type="text" class="form-control" id="nombre" name="nombre" maxlength="150" required value="<?php echo h($usuario['nombre'] ?? ''); ?>">
            </div>

            <div class="form-group">
              <label for="tipo">Tipo</label>
              <input type="text" class="form-control" id="tipo" name="tipo" maxlength="100" value="<?php echo h($usuario['tipo'] ?? ''); ?>">
              <p class="help-block">Usa el valor que corresponda al perfil. Para cuentas administrativas puedes usar <code>administrador</code> o dejar el valor heredado del sistema.</p>
            </div>

            <div class="form-group">
              <label for="ubicacion">Ubicación</label>
              <input type="text" class="form-control" id="ubicacion" name="ubicacion" maxlength="150" value="<?php echo h($usuario['ubicacion'] ?? ''); ?>">
            </div>

            <div class="form-group">
              <label for="direccion">Dirección</label>
              <input type="text" class="form-control" id="direccion" name="direccion" maxlength="150" value="<?php echo h($usuario['direccion'] ?? ''); ?>">
            </div>

            <div class="form-group">
              <label for="gerencia">Gerencia</label>
              <input type="text" class="form-control" id="gerencia" name="gerencia" maxlength="150" value="<?php echo h($usuario['gerencia'] ?? ''); ?>">
            </div>

            <div class="form-group">
              <label for="activo">Activo</label>
              <select class="form-control" id="activo" name="activo" required>
                <option value="1" <?php echo (string) ($usuario['activo'] ?? '1') === '1' ? 'selected' : ''; ?>>Activo</option>
                <option value="0" <?php echo (string) ($usuario['activo'] ?? '1') === '0' ? 'selected' : ''; ?>>Inactivo</option>
              </select>
            </div>

            <div class="form-group">
              <label for="password">Contraseña <?php echo $idUsuario > 0 ? '(dejar vacía para conservar la actual)' : ''; ?></label>
              <input type="password" class="form-control" id="password" name="password" minlength="8" <?php echo $idUsuario > 0 ? '' : 'required'; ?> autocomplete="new-password">
            </div>

            <div class="form-group">
              <label for="password_confirmacion">Confirmación</label>
              <input type="password" class="form-control" id="password_confirmacion" name="password_confirmacion" minlength="8" <?php echo $idUsuario > 0 ? '' : 'required'; ?> autocomplete="new-password">
            </div>

            <div class="form-group">
              <button type="submit" class="btn btn-primary">Guardar</button>
              <a href="usuarios.php" class="btn btn-default">Cancelar</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
