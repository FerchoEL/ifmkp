<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>

<head>
<title>REPORTES</title>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<meta name="generator" content="HAPedit 3.1">
</head>
<body bgcolor="#FFFFFF">

<script>
  document.body.style.zoom="200%";
</script>
<?php
    $user=$_POST['user'];
    $ubicacion=$_POST['ubicacion'];
    //echo " Usuario:$user<br>";
    //echo " Ubicacion:$ubicacion<br>";
    if (!$user || !$ubicacion)
    {
    ?>
      <script>
        window.location.href="http://kpcertification.com/verificacion/";
      </script>
    <?php
    }
?>

<form action="repo.php" name="menu" method="post">
<input type="hidden" name="user" value="<?php echo $user; ?>" />
<input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
<div align="center">
  <b>REPORTES</b>
</div>

</form>

</body>

</html>