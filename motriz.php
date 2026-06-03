<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>

<head>
<title>Verificacion - Unidad Motriz -</title>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<meta name="generator" content="HAPedit 3.1">
</head>
<body bgcolor="#FFFFFF">

<form action="verif2.php" name="verif" method="post">

<?php
  $conf=$_POST['conf'];
  $ubic=$_POST['ubic'];
  $cadena=$_POST['cadena'];
  $usuario=$_POST['usuario'];
  $unidad=$_POST['unidad'];
  ?>
  <input type="hidden" name="conf" value="<?php echo $conf; ?>" />
  <input type="hidden" name="ubic" value="<?php echo $ubic; ?>" />
  <input type="hidden" name="cadena" value="<?php echo $cadena; ?>" />
  <input type="hidden" name="usuario" value="<?php echo $usuario; ?>" />
  <input type="hidden" name="unidad[motriz]" value="<?php echo $unidad['motriz']; ?>" />
  <input type="hidden" name="unidad[semirremolque]" value="<?php echo $unidad['semirremolque']; ?>" />
  <input type="hidden" name="unidad[convertidor]" value="<?php echo $unidad['convertidor']; ?>" />
  <input type="hidden" name="unidad[remolque]" value="<?php echo $unidad['remolque']; ?>" />
  <?php
  require_once("dbcontroller.php");
  starter();
  $found=0;
  $db_handle = new DBController();
  switch($conf)
  {
    case "Camioneta":$q_m="Select * from Campo where configuracion='CAMIONETA' and unidad='MOTRIZ'";
                     $r_m=$db_handle->runQuery($q_m);
                     $q_mi="Select * from Campo where configuracion='CAMIONETA' and unidad='MOTRIZ (INFERIOR)'";
                     $r_mi=$db_handle->runQuery($q_mi);
                     break;
    case "Unitario Plataforma":$q_m="Select * from Campo where configuracion='UNITARIO PLATAFORMA' and unidad='MOTRIZ'";
                               $r_m=$db_handle->runQuery($q_m);
                               $q_mi="Select * from Campo where configuracion='UNITARIO PLATAFORMA' and unidad='MOTRIZ (INFERIOR)'";
                               $r_mi=$db_handle->runQuery($q_mi);
                               break;
    case "Unitario Tolva":$q_m="Select * from Campo where configuracion='UNITARIO TOLVA' and unidad='MOTRIZ'";
                          $r_m=$db_handle->runQuery($q_m);
                          $q_mi="Select * from Campo where configuracion='UNITARIO TOLVA' and unidad='MOTRIZ (INFERIOR)'";
                          $r_mi=$db_handle->runQuery($q_mi);
                          break;
    case "Unitario Volteo":$q_m="Select * from Campo where configuracion='UNITARIO VOLTEO' and unidad='MOTRIZ'";
                           $r_m=$db_handle->runQuery($q_m);
                           $q_mi="Select * from Campo where configuracion='UNITARIO VOLTEO' and unidad='MOTRIZ (INFERIOR)'";
                           $r_mi=$db_handle->runQuery($q_mi);
                           break;
    case "Sencillo Plataforma":$q_m="Select * from Campo where configuracion='TRAILER PLATAFORMA' and unidad='MOTRIZ'";
                               $r_m=$db_handle->runQuery($q_m);
                               $q_s="Select * from Campo where configuracion='TRAILER PLATAFORMA' and unidad='SEMIRREMOLQUE'";
                               $r_s=$db_handle->runQuery($q_s);
                               $q_mi="Select * from Campo where configuracion='TRAILER PLATAFORMA' and unidad='MOTRIZ (INFERIOR)'";
                               $r_mi=$db_handle->runQuery($q_mi);
                               $q_si="Select * from Campo where configuracion='TRAILER PLATAFORMA' and unidad='SEMIRREMOLQUE (INFERIOR)'";
                               $r_si=$db_handle->runQuery($q_s);
                               break;
    case "Sencillo Tanque": $q_m="Select * from Campo where configuracion='TRAILER TANQUE' and unidad='MOTRIZ'";
                            $r_m=$db_handle->runQuery($q_m);
                            $q_s="Select * from Campo where configuracion='TRAILER TANQUE' and unidad='SEMIRREMOLQUE'";
                            $r_s=$db_handle->runQuery($q_s);
                            $q_mi="Select * from Campo where configuracion='TRAILER TANQUE' and unidad='MOTRIZ (INFERIOR)'";
                            $r_mi=$db_handle->runQuery($q_mi);
                            $q_si="Select * from Campo where configuracion='TRAILER TANQUE' and unidad='SEMIRREMOLQUE (INFERIOR)'";
                            $r_si=$db_handle->runQuery($q_s);
                            break;
    case "Sencillo Tolva": $q_m="Select * from Campo where configuracion='TRAILER TOLVA' and unidad='MOTRIZ'";
                           $r_m=$db_handle->runQuery($q_m);
                           $q_s="Select * from Campo where configuracion='TRAILER TOLVA' and unidad='SEMIRREMOLQUE'";
                           $r_s=$db_handle->runQuery($q_s);
                           $q_mi="Select * from Campo where configuracion='TRAILER TOLVA' and unidad='MOTRIZ (INFERIOR)'";
                           $r_mi=$db_handle->runQuery($q_mi);
                           $q_si="Select * from Campo where configuracion='TRAILER TOLVA' and unidad='SEMIRREMOLQUE (INFERIOR)'";
                           $r_si=$db_handle->runQuery($q_s);
                           break;
    case "Sencillo Volteo": $q_m="Select * from Campo where configuracion='TRAILER VOLTEO' and unidad='MOTRIZ'";
                            $r_m=$db_handle->runQuery($q_m);
                            $q_s="Select * from Campo where configuracion='TRAILER VOLTEO' and unidad='SEMIRREMOLQUE'";
                            $r_s=$db_handle->runQuery($q_s);
                            $q_mi="Select * from Campo where configuracion='TRAILER VOLTEO' and unidad='MOTRIZ (INFERIOR)'";
                            $r_mi=$db_handle->runQuery($q_mi);
                            $q_si="Select * from Campo where configuracion='TRAILER VOLTEO' and unidad='SEMIRREMOLQUE (INFERIOR)'";
                            $r_si=$db_handle->runQuery($q_s);
                            break;
    case "Full Plataforma": $q_m="Select * from Campo where configuracion='FULL PLATAFORMA' and unidad='MOTRIZ'";
                            $r_m=$db_handle->runQuery($q_m);
                            $q_s="Select * from Campo where configuracion='FULL PLATAFORMA' and unidad='SEMIRREMOLQUE'";
                            $r_s=$db_handle->runQuery($q_s);
                            $q_c="Select * from Campo where configuracion='FULL PLATAFORMA' and unidad='CONVERTIDOR'";
                            $r_c=$db_handle->runQuery($q_c);
                            $q_r="Select * from Campo where configuracion='FULL PLATAFORMA' and unidad='REMOLQUE'";
                            $r_r=$db_handle->runQuery($q_r);
                            $q_mi="Select * from Campo where configuracion='FULL PLATAFORMA' and unidad='MOTRIZ (INFERIOR)'";
                            $r_mi=$db_handle->runQuery($q_mi);
                            $q_si="Select * from Campo where configuracion='FULL PLATAFORMA' and unidad='SEMIRREMOLQUE (INFERIOR)'";
                            $r_si=$db_handle->runQuery($q_si);
                            $q_ci="Select * from Campo where configuracion='FULL PLATAFORMA' and unidad='CONVERTIDOR (INFERIOR)'";
                            $r_ci=$db_handle->runQuery($q_ci);
                            $q_ri="Select * from Campo where configuracion='FULL PLATAFORMA' and unidad='REMOLQUE (INFERIOR)'";
                            $r_ri=$db_handle->runQuery($q_ri);
                            break;
    case "Full Tanque": $q_m="Select * from Campo where configuracion='FULL TANQUE' and unidad='MOTRIZ'";
                        $r_m=$db_handle->runQuery($q_m);
                        $q_s="Select * from Campo where configuracion='FULL TANQUE' and unidad='SEMIRREMOLQUE'";
                        $r_s=$db_handle->runQuery($q_s);
                        $q_c="Select * from Campo where configuracion='FULL TANQUE' and unidad='CONVERTIDOR'";
                        $r_c=$db_handle->runQuery($q_c);
                        $q_r="Select * from Campo where configuracion='FULL TANQUE' and unidad='REMOLQUE'";
                        $r_r=$db_handle->runQuery($q_r);
                        $q_mi="Select * from Campo where configuracion='FULL TANQUE' and unidad='MOTRIZ (INFERIOR)'";
                        $r_mi=$db_handle->runQuery($q_mi);
                        $q_si="Select * from Campo where configuracion='FULL TANQUE' and unidad='SEMIRREMOLQUE (INFERIOR)'";
                        $r_si=$db_handle->runQuery($q_si);
                        $q_ci="Select * from Campo where configuracion='FULL TANQUE' and unidad='CONVERTIDOR (INFERIOR)'";
                        $r_ci=$db_handle->runQuery($q_ci);
                        $q_ri="Select * from Campo where configuracion='FULL TANQUE' and unidad='REMOLQUE (INFERIOR)'";
                        $r_ri=$db_handle->runQuery($q_ri);
                        break;
    case "Full Tolva": $q_m="Select * from Campo where configuracion='FULL TOLVA' and unidad='MOTRIZ'";
                       $r_m=$db_handle->runQuery($q_m);
                       $q_s="Select * from Campo where configuracion='FULL TOLVA' and unidad='SEMIRREMOLQUE'";
                       $r_s=$db_handle->runQuery($q_s);
                       $q_c="Select * from Campo where configuracion='FULL TOLVA' and unidad='CONVERTIDOR'";
                       $r_c=$db_handle->runQuery($q_c);
                       $q_r="Select * from Campo where configuracion='FULL TOLVA' and unidad='REMOLQUE'";
                       $r_r=$db_handle->runQuery($q_r);
                       $q_mi="Select * from Campo where configuracion='FULL TOLVA' and unidad='MOTRIZ (INFERIOR)'";
                       $r_mi=$db_handle->runQuery($q_mi);
                       $q_si="Select * from Campo where configuracion='FULL TOLVA' and unidad='SEMIRREMOLQUE (INFERIOR)'";
                       $r_si=$db_handle->runQuery($q_si);
                       $q_ci="Select * from Campo where configuracion='FULL TOLVA' and unidad='CONVERTIDOR (INFERIOR)'";
                       $r_ci=$db_handle->runQuery($q_ci);
                       $q_ri="Select * from Campo where configuracion='FULL TOLVA' and unidad='REMOLQUE (INFERIOR)'";
                       $r_ri=$db_handle->runQuery($q_ri);
                       break;
    case "Full Volteo": $q_m="Select * from Campo where configuracion='FULL VOLTEO' and unidad='MOTRIZ'";
                        $r_m=$db_handle->runQuery($q_m);
                        $q_s="Select * from Campo where configuracion='FULL VOLTEO' and unidad='SEMIRREMOLQUE'";
                        $r_s=$db_handle->runQuery($q_s);
                        $q_c="Select * from Campo where configuracion='FULL VOLTEO' and unidad='CONVERTIDOR'";
                        $r_c=$db_handle->runQuery($q_c);
                        $q_r="Select * from Campo where configuracion='FULL VOLTEO' and unidad='REMOLQUE'";
                        $r_r=$db_handle->runQuery($q_r);
                        $q_mi="Select * from Campo where configuracion='FULL VOLTEO' and unidad='MOTRIZ (INFERIOR)'";
                        $r_mi=$db_handle->runQuery($q_mi);
                        $q_si="Select * from Campo where configuracion='FULL VOLTEO' and unidad='SEMIRREMOLQUE (INFERIOR)'";
                        $r_si=$db_handle->runQuery($q_si);
                        $q_ci="Select * from Campo where configuracion='FULL VOLTEO' and unidad='CONVERTIDOR (INFERIOR)'";
                        $r_ci=$db_handle->runQuery($q_ci);
                        $q_ri="Select * from Campo where configuracion='FULL VOLTEO' and unidad='REMOLQUE (INFERIOR)'";
                        $r_ri=$db_handle->runQuery($q_ri);
                        break;
  }
?>

UNIDAD MOTRIZ
    <table width="100%" border="1">
      <tr>
         <td width="5%" align="center">
           #
         </td>
         <td width="50%" align="center">
           Campo
         </td>
         <td width="5%" align="center">
           Cumple
         </td>
         <td width="5%" align="center">
           No Cumple
         </td>
         <td width="5%" align="center">
           N/A
         </td>
      </tr>
      <?php
      $cont=1;
      $enc="";
      foreach($r_m as $r1)
      {
        if ($enc != $r1['ID_subarea'])
        {
          $enc=$r1['ID_subarea'];
          ?>
          <tr>
            <td bgcolor="#808080" colspan="5">
             <?php echo $enc;  ?>
            </td>
          </tr>
          <?php
        }
        ?>
        <tr>
         <td width="5%" align="center">
         <?php echo $cont++;  ?>
         </td>
         <td width="50%">
           <?php echo $r1['campo']; ?>
         </td>
         <td width="5%" align="center" bgcolor="#80FF00">
           <input type="radio" name="<?php echo $r1['ID_campo'] ?>" value="Cumple" checked />
         </td>
         <td width="10%" align="center" bgcolor="#FFFF00">
           <input type="radio" name="<?php echo $r1['ID_campo'] ?>" value="No Cumple" /><input type="file" name="f_<?php echo $r1['ID_campo'] ?>" id="f_<?php echo $r1['ID_campo'] ?>"> <input type='button' name="b_<?php echo $r1['ID_campo'] ?>" id="b_<?php echo $r1['ID_campo'] ?>" value='Foto' size='5' onclick="document.getElementById('f_<?php echo $r1['ID_campo'] ?>').click()" ><input type="checkbox" name="c_<?php echo $r1['ID_campo'] ?>" />
         </td>
         <td width="5%" align="center" bgcolor="#00FFFF">
           <input type="radio" name="<?php echo $r1['ID_campo'] ?>" value="N/A" />
         </td>
      </tr>
      <?php
      }
    ?>
    </table>

<div align="center">
  <br>
  <br>
  <input type="submit" name="Guardar y Continuar" value="Guardar y Continuar" />
</div>

</form>
</body>

</html>