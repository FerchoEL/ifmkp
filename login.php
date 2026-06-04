<?php
require_once(__DIR__ . '/bootstrap/app.php');

if (Auth::check()) {
    if (Auth::ubicacion()) {
        header('Location: menu.php', true, 302);
        exit;
    }

    header('Location: ubicacion.php', true, 302);
    exit;
}

$show = 0;
$error_message = '';

if (isset($_POST['correo'])) {
    require_once('lib/Env.php');
    $support_email = Env::get('SUPPORT_EMAIL', 'support@kpcertification.com');

    $to = "fernando.espinosa@kplogistics.com.mx";
    $envia = $support_email;
    $subject = "Solicitud de Ayuda - kpcertification.com/verificaciones/";
    $headers = 'From: ' . $envia . "\r\n" . 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
    $message = 'El usuario ha solicitado ayuda para acceder al sistema.';

    mail($to, $subject, $message, $headers);
    ?>
    <script>
      window.alert("En breve recibira un correo de soporte.");
    </script>
    <?php
}

if (isset($_POST['ingresar'])) {
    $user = trim($_POST['user'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($user) || empty($password)) {
        $show = 1;
        $error_message = "Usuario y contraseña son requeridos.";
    } else {
        $auth_result = Auth::attemptLogin($user, $password);

        if ($auth_result) {
            session_write_close();
            header('Location: ubicacion.php', true, 302);
            exit;
        }

        $show = 1;
        $error_message = "Usuario o contraseña incorrecta.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta http-equiv="Content-Type" content="text/html;">
  <title>Acceso | e-IFM</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie-edge">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <link rel="stylesheet" href="index.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <script>
    window.fwSettings={
      'widget_id':204000000465
    };
    !function(){if("function"!=typeof window.FreshworksWidget){var n=function(){n.q.push(arguments)};n.q=[],window.FreshworksWidget=n}}()
  </script>
  <script type='text/javascript' src='https://euc-widget.freshworks.com/widgets/204000000465.js' async defer></script>
</head>
<body bgcolor="#FFFFFF">

<div class="wrapper fadeInDown">
  <div id="formContent">
    <div class="fadeIn first">
      <img src="img/tablaKP2.png" id="icon" alt="User Icon" />
      <h1>e-IFM</h1>
      <p style="margin: 0 20px 20px; color:#838b96;">Acceso seguro a la plataforma de verificaciones</p>
    </div>

    <form action="login.php" name="login" method="post">
      <?php if ($show && $error_message): ?>
        <div class="alert alert-danger" style="margin: 10px 20px; padding: 10px; border-radius: 5px; color: #d9534f;">
          <?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?>
        </div>
      <?php endif; ?>

      <input type="text" name="user" class="fadeIn second"
             value="<?php echo htmlspecialchars($_POST['user'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
             size="20" autocomplete="off" placeholder="Ingrese Usuario" required />

      <input type="password" name="password" id="password" class="fadeIn second"
             value=""
             size="20" autocomplete="off" placeholder="Ingrese Contraseña" required /><br>

      <input type="checkbox" name="mostrar" onchange="if(this.checked) {document.getElementById('password').type='text';} else{document.getElementById('password').type='password' ;}" /> Mostrar contraseña<br>

      <input type="submit" class="fadeIn fourth" name="ingresar" value="Ingresar" />

      <?php if ($show): ?>
        <input type="submit" name="correo" value="Ayuda" />
      <?php endif; ?>
    </form>

    <div id="formFooter">
      <a href="index.php">Volver a inicio</a> <br><br>
      <a href="http://kpcertification.com/verificacion/manual.pdf" target="_blank">Manual de Usuario</a> <br>
      <a href="http://kpcertification.com/verificacion/FUR.pdf" target="_blank">Formato Universal de Registro</a><br>
      <a href="http://kpcertification.com/verificacion/FUV.pdf" target="_blank">Formato Universal de Verificacion</a><br>
      <a href="http://kpcertification.com/verificacion/FUMM.pdf" target="_blank">Formato Unidades Motrices Modificadas</a><br>
      <a href="http://kpcertification.com/verificacion/MUMM.pdf" target="_blank">Manual de Prueba Funcional a Unidades Motrices Modificadas</a>
    </div>
  </div>
</div>

</body>
<script type="text/javascript" src="https://cdn.ywxi.net/js/1.js" async></script>
</html>
