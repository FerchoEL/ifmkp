<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<?php
/* Attempt MySQL server connection. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
$link = mysqli_connect("localhost", "wwkpgr_userVerif", "@2018#KP", "wwkpgr_dbVerification");
 mysqli_set_charset($link,"utf8");
// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
 
// Escape user inputs for security
$term = mysqli_real_escape_string($link, $_REQUEST['term']);
 header("Content-Type: text/html;charset=utf-8");
 
if(isset($term)){
    // Attempt select query execution
    $sql = "SELECT
            Transportista.nombre,
            Unidad.ID_unidad,
            Unidad.fecha AS fechareg,
            Unidad.configuracion,
            Unidad.placa_tracto,
            Unidad.tipo,
            Unidad.serie,
            Unidad.o_serie,
            Unidad.modelo,
            Unidad.placa,
            Unidad.idsap,
            Unidad.o_placa,
            Unidad.t_placa,
            Unidad.entidad,
            Unidad.eje,
            Unidad.permiso,
            Unidad.motor,
            Unidad.hp,
            Unidad.torque,
            Unidad.traccion,
            Unidad.capacidad,
            IF (Unidad.abs = 'ABS','Si','No') AS abs,
            Unidad.suspension,
            Unidad.alto,
            Unidad.ancho,
            Unidad.largo,
            Unidad.peso,
            Unidad.auxiliar,
            Unidad.cadena,
            Unidad.t_convertidor,
            Unidad.camara,
            Unidad.regulador,
            Unidad.cinta,
            Unidad.ubicacion,
            Unidad.qr,
            Unidad.mod_tipo,
            Unidad.mod_motor,
            Unidad.mod_freno,
            Unidad.mod_suspension,
            Unidad.mod_eje,
            (SELECT Sis_sujecion.sis_sujecion from Sis_sujecion WHERE Sis_sujecion.ID_sis_sujecion = Unidad.eje_dir) AS eje_dir,
            (SELECT Sis_sujecion.sis_sujecion from Sis_sujecion WHERE Sis_sujecion.ID_sis_sujecion = Unidad.eje_arr1) AS eje_arr1,
            (SELECT Sis_sujecion.sis_sujecion from Sis_sujecion WHERE Sis_sujecion.ID_sis_sujecion = Unidad.eje_arr2) AS eje_arr2,
            (SELECT Sis_sujecion.sis_sujecion from Sis_sujecion WHERE Sis_sujecion.ID_sis_sujecion = Unidad.eje_arr3) AS eje_arr3,
            Marca.marca,
            Usuario.nombre as usuario,
						Documentos_unidad.vig_cer_FM,
						Documentos_unidad.vig_cer_Nem,
						Documentos_unidad.vig_pol_seg,
						Documentos_unidad.vig_Mtto
            FROM
            Unidad
            INNER JOIN Transportista ON Unidad.idsap = Transportista.idsap
            INNER JOIN Marca ON Unidad.marca = Marca.ID_marca
            LEFT JOIN Usuario ON Unidad.usuario = Usuario.usuario 
            Left JOIN Documentos_unidad ON Unidad.ID_unidad=Documentos_unidad.ID_unidad
            where Unidad.placa='$term' OR Unidad.qr='$term'";

$q_verificacion="select ID_verificacion, DATE_FORMAT(Verificacion.fecha_real,'%d/%m/%Y') AS fecha, p_motriz, s_motriz, p_semirremolque, s_semirremolque, p_convertidor, s_convertidor, p_remolque, s_remolque, usuario, ubicacion, operador, configuracion, estatus, comentarios, IF (Verificacion.estatus = 'NO APROBADO','INMEDIATA',Verificacion.fecha_prox) AS proxima from Verificacion where p_motriz='$term' OR p_semirremolque='$term' OR p_convertidor='$term' OR p_remolque='$term' OR s_motriz='$term' OR s_semirremolque='$term' OR s_convertidor='$term' OR s_remolque='$term'";

if($result2 = mysqli_query($link, $q_verificacion))
{
  if(mysqli_num_rows($result2) > 0)
  {
    while($row2 = mysqli_fetch_array($result2))
    {
      $ID_verificacion=$row2['ID_verificacion'];
      $fecha=$row2['fecha'];
      $usuario=$row2['usuario'];
      $ubicacion=$row2['ubicacion'];
      $operador=$row2['operador'];
      $configuracion=$row2['configuracion'];
      $estatus=$row2['estatus'];
      $comentarios=$row2['comentarios'];
      $proxima=$row2['proxima'];
      $p_motriz=$row2['p_motriz'];
      $s_motriz=$row2['s_motriz'];
      $p_semirremolque=$row2['p_semirremolque'];
      $s_semirremolque=$row2['s_semirremolque'];
      $p_convertidor=$row2['p_convertidor'];
      $s_convertidor=$row2['s_convertidor'];
      $p_remolque=$row2['p_remolque'];
      $s_remolque=$row2['s_remolque'];
    }
  }
}

    if($result = mysqli_query($link, $sql)){
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_array($result))
            {
            ?>
              <div align="center">
                <font size="6" ><b>Informacion de la Unidad</b></font>
              </div>
               <div align="center">
              <table width="10%" border="1"   align="center" style="max-width: 850px;" class="table table-condensedr">
              <tr>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Folio de Registro:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Fecha de Registro:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Verificador Registra:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Ubicacion del Registro:</b>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['ID_unidad']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['fechareg']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['usuario']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['ubicacion']; ?>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Propietario:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Configuracion:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Tipo de Componente:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Serie de Chasis:</b>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['nombre']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['configuracion']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['tipo']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['serie']; ?>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Marca:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Modelo:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Tipo de Placa:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Entidad:</b>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['marca']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['modelo']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['t_placa']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['entidad']; ?>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Ejes:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Frenos ABS:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Suspension:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Freno Aux. de Motor:</b>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['eje']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['abs']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['suspension']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['auxiliar']; ?>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Camara de Doble Freno:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Regulador de Velocidad:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Cinta Reflejante:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Modificacion de Chasis:</b>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['camara']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['regulador']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['cinta']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['mod_tipo']; ?>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Modificacion de Motor:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Modificacion de Frenos:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Modificacion de Suspension:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Modificacion de Ejes:</b>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['mod_motor']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['mod_freno']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['mod_suspension']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['mod_eje']; ?>
                 </td>
              </tr>
              <tr>
                 <td align="center" colspan="4" valign="middle" bgcolor="#DEDEDE">
                   <b>Sistema de sujeciòn</b>
                 </td>
                 
              </tr>
              <tr >
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Eje direccional:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Eje arrastre ó carga 1:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Eje arrastre ó carga 2:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Eje arrastre ó carga 3:</b>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['eje_dir']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['eje_arr1']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $row['eje_arr2']; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                  <?php echo $row['eje_arr3']; ?>
                 </td>
              </tr>
              <tr >
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Certificado Fisico Mecanico:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Poliza de seguro:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Certificado No emisiones:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Rutinas de mantenimiento:</b>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php 
                        
                        if(is_null($row['vig_cer_FM'] )){
                          echo "<span style='color:blue;'>Subir Documento</span>";
                        }else{
                          if($row['vig_cer_FM'] < date("Y-m-d")){
                              echo "<span style='color:red;'>Vencida (".$row['vig_cer_FM'].")</span>";
                            }else{
                              echo $row['vig_cer_FM'] ;
                            }
                        }
                  ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php  
                        if(is_null($row['vig_pol_seg'] )){
                          echo "<span style='color:blue;'>Subir Documento</span>";
                        }else{
                          if($row['vig_pol_seg'] < date("Y-m-d")){
                              echo "<span style='color:red;'>Vencida (".$row['vig_pol_seg'].")</span>";
                            }else{
                              echo $row['vig_pol_seg'] ;
                            }
                        }
                  ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php
                        if(is_null($row['vig_cer_Nem'] )){
                          echo "<span style='color:blue;'>Subir Documento</span>";
                        }else{
                          if($row['vig_cer_Nem'] < date("Y-m-d")){
                              echo "<span style='color:red;'>Vencida (".$row['vig_cer_Nem'].")</span>";
                            }else{
                              echo $row['vig_cer_Nem'] ;
                            }
                        }

                  ?>

                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php 
                        if(is_null($row['vig_Mtto'] )){
                          echo "<span style='color:blue;'>Subir Documento</span>";
                        }else{
                          if($row['vig_Mtto'] < date("Y-m-d")){
                              echo "<span style='color:red;'>Vencida (".$row['vig_Mtto'].")</span>";
                            }else{
                              echo $row['vig_Mtto'] ;
                            }
                        }
                  ?>
                 </td>
              </tr>

              </table>
              <br>
              <div align="center">
                <font size="6" ><b>Ultima Verificacion</b></font>
              </div>
              <table width="50%" border="1" align="center" style="max-width: 850px;" class="table table-condensedr">
                <tr>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Folio de Verificacion:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Fecha de Verificacion:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Proxima Verificacion:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Verificador:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Ubicacion de Verificacion:</b>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $ID_verificacion; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $fecha; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $proxima; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $usuario; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $ubicacion; ?>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#DEDEDE" colspan="2">
                   <b>P. U. Motriz / F. U. Motriz:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>P. Semirremolque / F. Semirremolque</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>P. Convertidor / F. Convertidor</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>P. Remolque / F. Remolque</b>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" colspan="2" bgcolor="#FFFFFF">
                   <?php echo "$p_motriz / $s_motriz"; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo "$p_semirremolque / $s_semirremolque"; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo "$p_convertidor / $s_convertidor"; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo "$p_remolque / $s_remolque"; ?>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Operador:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Configuracion:</b>
                 </td>
                 <td align="center" valign="middle" bgcolor="#DEDEDE">
                   <b>Resultado:</b>
                 </td>
                 <td align="center" valign="middle"  bgcolor="#DEDEDE" colspan="2">
                   <b>Comentarios:</b>
                 </td>
              </tr>
              <tr>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $operador; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $configuracion; ?>
                 </td>
                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                   <?php echo $estatus; ?>
                 </td>
                 <td align="center" valign="middle" colspan="2" bgcolor="#FFFFFF">
                   <?php echo $comentarios; ?>
                 </td>
              </tr>

              </table>
            <?php
            if (!$estatus)
            {
              echo "Unidad sin Verificacion previa";
            }
            else
            {
            if ($estatus!="APROBADO")
            {
              $q_detalle="SELECT Campo.categoria, Campo.subcategoria, Campo.campo, Detalle.criticidad, Detalle.estatus, Detalle.comentario FROM Detalle INNER JOIN Campo ON Detalle.ID_campo = Campo.ID_campo WHERE Detalle.ID_verificacion='$ID_verificacion'";
              if($result2 = mysqli_query($link, $q_detalle))
              {
                if(mysqli_num_rows($result2) > 0)
                {
                  ?>
                  <br>
                    <div align="center">
                      <font size="4" ><b>Detalle de Ultima Verificacion</b></font>
                    </div>
                    
                    <table width="100%" align="center" style="max-width: 850px;" class="table table-condensed">
                      <tr>
                        <td align="center" valign="middle" bgcolor="#DEDEDE">
                          <b>Componente:</b>
                        </td>
                        <td align="center" valign="middle" bgcolor="#DEDEDE">
                          <b>Subcategoria:</b>
                        </td>
                        <td align="center" valign="middle" bgcolor="#DEDEDE">
                          <b>Concepto:</b>
                        </td>
                        <td align="center" valign="middle" bgcolor="#DEDEDE">
                          <b>Criticidad:</b>
                        </td>
                        <td align="center" valign="middle" bgcolor="#DEDEDE">
                          <b>Estatus:</b>
                        </td>
                        <td align="center" valign="middle" bgcolor="#DEDEDE">
                          <b>Comentario:</b>
                        </td>
                      </tr>
                  <?php
                  while($row2 = mysqli_fetch_array($result2))
                  {
                    $categoria=$row2['categoria'];
                    $subcategoria=$row2['subcategoria'];
                    $campo=$row2['campo'];
                    $criticidad=$row2['criticidad'];
                    $estatus=$row2['estatus'];
                    $comentario=$row2['comentario'];
                    ?>
                      <tr>
                        <td align="center" valign="middle" bgcolor="#FFFFFF">
                          <?php echo $categoria; ?>
                        </td>
                        <td align="center" valign="middle" bgcolor="#FFFFFF">
                          <?php echo $subcategoria; ?>
                        </td>
                        <td align="center" valign="middle" bgcolor="#FFFFFF">
                          <?php echo $campo; ?>
                        </td>
                        <td align="center" valign="middle" bgcolor="#FFFFFF">
                          <?php echo $criticidad; ?>
                        </td>
                        <td align="center" valign="middle" bgcolor="#FFFFFF">
                          <?php echo $estatus; ?>
                        </td>
                        <td align="center" valign="middle" bgcolor="#FFFFFF">
                          <?php echo $comentario; ?>
                        </td>
                      </tr>
                    <?php
                  }
                  ?>

                    </table>
                     </div>
                  <?php
                }
              }
            }
            }
            }
            // Close result set
            mysqli_free_result($result);
        } else{
            echo "<p>Matricula no localizada</p>";
        }
    } else{
        echo "ERROR: al ejecutar busqueda <br> $sql. " . mysqli_error($link);
    }
}
 
// close connection
mysqli_close($link);
?>