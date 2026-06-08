<?php
require_once(__DIR__ . '/bootstrap/app.php');

Auth::requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: usuarios.php', true, 302);
    exit;
}

$auth_user = Auth::user() ?: [];
$idSesion = (int) ($auth_user['id_Usuario'] ?? 0);
$idUsuario = (int) ($_POST['id'] ?? 0);

if ($idUsuario <= 0) {
    Session::put('usuario_list_message', 'No se indicó un usuario válido para eliminar.');
    header('Location: usuarios.php', true, 302);
    exit;
}

if ($idUsuario === $idSesion) {
    Session::put('usuario_list_message', 'No puedes eliminar tu propio usuario desde esta pantalla.');
    header('Location: usuarios.php', true, 302);
    exit;
}

$repository = new UserRepository();
$existing = $repository->findById($idUsuario);
if (!$existing) {
    Session::put('usuario_list_message', 'El usuario solicitado no existe.');
    header('Location: usuarios.php', true, 302);
    exit;
}

if (!$repository->deleteById($idUsuario)) {
    Session::put('usuario_list_message', 'No fue posible eliminar el usuario.');
    header('Location: usuarios.php', true, 302);
    exit;
}

Session::put('usuario_list_message', 'Usuario eliminado correctamente.');
header('Location: usuarios.php', true, 302);
exit;
