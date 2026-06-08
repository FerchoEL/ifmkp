<?php
require_once(__DIR__ . '/bootstrap/app.php');

Auth::requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: usuarios.php', true, 302);
    exit;
}

$repository = new UserRepository();
$idUsuario = (int) ($_POST['id_Usuario'] ?? 0);
$usuario = trim((string) ($_POST['usuario'] ?? ''));
$nombre = trim((string) ($_POST['nombre'] ?? ''));
$tipo = trim((string) ($_POST['tipo'] ?? ''));
$ubicacion = trim((string) ($_POST['ubicacion'] ?? ''));
$direccion = trim((string) ($_POST['direccion'] ?? ''));
$gerencia = trim((string) ($_POST['gerencia'] ?? ''));
$activo = trim((string) ($_POST['activo'] ?? '1'));
$password = (string) ($_POST['password'] ?? '');
$passwordConfirmacion = (string) ($_POST['password_confirmacion'] ?? '');

$old = [
    'id_Usuario' => $idUsuario,
    'usuario' => $usuario,
    'nombre' => $nombre,
    'tipo' => $tipo,
    'ubicacion' => $ubicacion,
    'direccion' => $direccion,
    'gerencia' => $gerencia,
    'activo' => $activo === '0' ? '0' : '1',
];

if ($usuario === '' || $nombre === '') {
    Session::put('usuario_form_error', 'Usuario y nombre son obligatorios.');
    Session::put('usuario_form_old', $old);
    header('Location: usuario_form.php' . ($idUsuario > 0 ? '?id=' . $idUsuario : ''), true, 302);
    exit;
}

if (!in_array($activo, ['0', '1'], true)) {
    $activo = '1';
}

if ($idUsuario > 0) {
    $existing = $repository->findById($idUsuario);
    if (!$existing) {
        Session::put('usuario_list_message', 'El usuario a editar no existe.');
        header('Location: usuarios.php', true, 302);
        exit;
    }

    if ($repository->existsByUsername($usuario, $idUsuario)) {
        Session::put('usuario_form_error', 'El nombre de usuario ya existe.');
        Session::put('usuario_form_old', $old);
        header('Location: usuario_form.php?id=' . $idUsuario, true, 302);
        exit;
    }

    $passwordGuardada = (string) ($existing['password'] ?? '');
    if ($password !== '' || $passwordConfirmacion !== '') {
        if ($password === '' || $passwordConfirmacion === '') {
            Session::put('usuario_form_error', 'Si capturas una nueva contraseña, debes confirmar ambos campos.');
            Session::put('usuario_form_old', $old);
            header('Location: usuario_form.php?id=' . $idUsuario, true, 302);
            exit;
        }

        if (strlen($password) < 8) {
            Session::put('usuario_form_error', 'La contraseña debe tener al menos 8 caracteres.');
            Session::put('usuario_form_old', $old);
            header('Location: usuario_form.php?id=' . $idUsuario, true, 302);
            exit;
        }

        if ($password !== $passwordConfirmacion) {
            Session::put('usuario_form_error', 'La contraseña y su confirmación no coinciden.');
            Session::put('usuario_form_old', $old);
            header('Location: usuario_form.php?id=' . $idUsuario, true, 302);
            exit;
        }

        $nuevaHash = password_hash($password, PASSWORD_BCRYPT);
        if (!is_string($nuevaHash) || $nuevaHash === '') {
            Session::put('usuario_form_error', 'No fue posible generar el hash de la contraseña.');
            Session::put('usuario_form_old', $old);
            header('Location: usuario_form.php?id=' . $idUsuario, true, 302);
            exit;
        }

        $passwordGuardada = $nuevaHash;
    }

    $savedId = $repository->save([
        'id_Usuario' => $idUsuario,
        'usuario' => $usuario,
        'password' => $passwordGuardada,
        'nombre' => $nombre,
        'tipo' => $tipo,
        'ubicacion' => $ubicacion,
        'direccion' => $direccion,
        'gerencia' => $gerencia,
        'activo' => $activo,
    ]);

    if ($savedId === null) {
        Session::put('usuario_form_error', 'No fue posible actualizar el usuario.');
        Session::put('usuario_form_old', $old);
        header('Location: usuario_form.php?id=' . $idUsuario, true, 302);
        exit;
    }

    Session::put('usuario_list_message', 'Usuario actualizado correctamente.');
    header('Location: usuarios.php', true, 302);
    exit;
}

if ($password === '' || $passwordConfirmacion === '') {
    Session::put('usuario_form_error', 'La contraseña y su confirmación son obligatorias para crear el usuario.');
    Session::put('usuario_form_old', $old);
    header('Location: usuario_form.php', true, 302);
    exit;
}

if (strlen($password) < 8) {
    Session::put('usuario_form_error', 'La contraseña debe tener al menos 8 caracteres.');
    Session::put('usuario_form_old', $old);
    header('Location: usuario_form.php', true, 302);
    exit;
}

if ($password !== $passwordConfirmacion) {
    Session::put('usuario_form_error', 'La contraseña y su confirmación no coinciden.');
    Session::put('usuario_form_old', $old);
    header('Location: usuario_form.php', true, 302);
    exit;
}

if ($repository->existsByUsername($usuario)) {
    Session::put('usuario_form_error', 'El nombre de usuario ya existe.');
    Session::put('usuario_form_old', $old);
    header('Location: usuario_form.php', true, 302);
    exit;
}

$passwordHash = password_hash($password, PASSWORD_BCRYPT);
if (!is_string($passwordHash) || $passwordHash === '') {
    Session::put('usuario_form_error', 'No fue posible generar el hash de la contraseña.');
    Session::put('usuario_form_old', $old);
    header('Location: usuario_form.php', true, 302);
    exit;
}

$savedId = $repository->save([
    'usuario' => $usuario,
    'password' => $passwordHash,
    'nombre' => $nombre,
    'tipo' => $tipo,
    'ubicacion' => $ubicacion,
    'direccion' => $direccion,
    'gerencia' => $gerencia,
    'activo' => $activo,
]);

if ($savedId === null) {
    Session::put('usuario_form_error', 'No fue posible crear el usuario.');
    Session::put('usuario_form_old', $old);
    header('Location: usuario_form.php', true, 302);
    exit;
}

Session::put('usuario_list_message', 'Usuario creado correctamente.');
header('Location: usuarios.php', true, 302);
exit;
