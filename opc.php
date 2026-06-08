<?php
require_once(__DIR__ . '/bootstrap/app.php');

Auth::requireAuth();

$auth_user = Auth::user() ?: [];
$usuario = (string)($auth_user['usuario'] ?? '');
$nombre = (string)($auth_user['nombre'] ?? '');
$tipo = (string)($auth_user['tipo'] ?? '');
$ubicacion_actual = Auth::ubicacion() ?? '';
$opc = (string)($_POST['opc'] ?? '');
$menu = '';

if ($usuario === '') {
    header('Location: index.php', true, 302);
    exit;
}

if ($ubicacion_actual === '') {
    header('Location: ubicacion.php', true, 302);
    exit;
}

switch ($opc) {
    case "1":
        $menu = "registro.php";
        break;
    case "2":
        $menu = "nva_verif.php";
        break;
    case "3":
        $menu = "verif_unidad.php";
        break;
    case "4":
        $menu = "consulta.php";
        break;
    case "5":
        $menu = "modificacion.php?idsap=1";
        break;
    case "6":
        $menu = "edicion.php";
        break;
    case "7":
        $menu = "contrasena.php";
        break;
    case "8":
        $menu = "reportes/RegistroTotal2.php";
        break;
    case "9":
        $menu = "reportes/Verificaciones2.php";
        break;
    case "10":
        $menu = "reportes/reportes.php";
        break;
    case "11":
        $menu = "comprobar_datos.php?idsap=1";
        break;
    case "12":
        $menu = "documentos.php";
        break;
    case "13":
        $menu = "consulta_documentos.php";
        break;
    case "14":
        $menu = "consultar_verificacion.php";
        break;
    case "15":
        $menu = "usuarios.php";
        break;
    default:
        $menu = "";
        break;
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
  <title>Cargando...</title>
  <meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
  <meta name="generator" content="HAPedit 3.1">
</head>
<body bgcolor="#FFFFFF">

<?php if ($menu === ''): ?>
  <script>
    window.location.href = "menu.php";
  </script>
<?php else: ?>
  <form id="opc" action="<?php echo htmlspecialchars($menu, ENT_QUOTES, 'UTF-8'); ?>" name="opc" method="post">
    <input type="hidden" name="user" value="<?php echo htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8'); ?>" />
    <input type="hidden" name="usuario" value="<?php echo htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8'); ?>" />
    <input type="hidden" name="nombre" value="<?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?>" />
    <input type="hidden" name="ubicacion" value="<?php echo htmlspecialchars($ubicacion_actual, ENT_QUOTES, 'UTF-8'); ?>" />
    <input type="hidden" name="tipo" value="<?php echo htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8'); ?>" />
  </form>

  <script>
    document.getElementById('opc').submit();
  </script>
<?php endif; ?>

</body>
</html>
