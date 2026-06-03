<?php

require_once __DIR__ . '/bootstrap/app.php';

$link = Db::connection();

// Charset correcto con mysqli
mysqli_set_charset($link, 'utf8');
mysqli_query($link, "SET NAMES 'utf8'");

// Escape user inputs for security
$term = mysqli_real_escape_string($link, $_REQUEST['term']);
$user = $_GET['user'] ?? '';
$ubicacion = $_GET['ubic'] ?? '';

$Msg_vig_cer_FM='';
$Msg_vig_pol_seg='';
$Msg_vig_cer_Nem='';
$Msg_vig_Mtto='';
$mtto=true;
$hoy = date("Y-m-d");   
                
if(isset($term)){
    
    mysqli_set_charset($link, 'utf8');
    mysqli_query($link, "SET NAMES 'utf8'"); 
    // Attempt select query execution

    $tipo=$_GET['tipo'];
    $sql = "SELECT t1.placa, t1.mod_tipo, t1.mod_motor, t1.mod_freno, t1.mod_suspension, t1.mod_eje,up_date, 
    t1.ID_unidad, t1.t_placa,t1.permiso,
    t2.vig_cer_FM,t2.vig_pol_seg,t2.vig_cer_Nem,t2.vig_Mtto From Unidad as t1 LEFT JOIN Documentos_unidad as t2
    on t2.ID_unidad= t1.ID_unidad 
    WHERE qr = '$term' AND tipo='$tipo'";
    
    if($result = mysqli_query($link, $sql)){

        if(mysqli_num_rows($result) > 0){

            while($row = mysqli_fetch_array($result)){
                $fecha_lim=date('2020-05-01');
                $fecha_up=date($row['up_date']);              
                $fecha_vig_cer_FM=date($row['vig_cer_FM']);
                $fecha_vig_pol_seg=date($row['vig_pol_seg']);
                $fecha_vig_cer_Nem=date($row['vig_cer_Nem']);
                $fecha_vig_Mtto=date($row['vig_Mtto']);
                $t_placa=$row['t_placa'];
                $permiso=$row['permiso'];
                
                if($fecha_up>$fecha_lim){
                    $pos=strpos($tipo,"Unitario");
                    if($tipo=="Camioneta" ||$tipo=="Tractocamion" || $pos !== false){
                      echo "<br>Modificaciones: <b>Tipo</b>=".$row['mod_tipo'].", <b>Motor</b>=".$row['mod_motor'].", <b>Freno</b>=".$row['mod_freno'].", <b>Suspension</b>=".$row['mod_suspension'].", <b>Ejes</b>=".$row['mod_eje']."";
                      ?>
                      <form id="opc" action="modificacion.php?idsap=1" name="opc" method="post">
                        <input type="hidden" name="user" value="<?php echo $user; ?>" />
                        <input type="hidden" name="ubicacion" value="<?php echo $ubicacion; ?>" />
                        <input type="submit" name="Modificar Unidad" id="continuar" class="btn btn-primary " value="Modificar Unidad" />
                      </form>
    
                      <?php 
                         if(!$mtto){
                            $Msg_vig_Mtto='<p>Vigencia  de Matto<span style="color:red;"> VENCIDA =>  '.$fecha_vig_Mtto.' </span></p>';
                        }
                      
                        if( $t_placa == 'Federal' || $permiso == 'SI'){           
                            if($fecha_vig_cer_FM<$hoy){
                                $Msg_vig_cer_FM='<p>Vigencia  de certificado de conficiones fisico-mecanicas<span style="color:red;"> VENCIDA =>  '.$fecha_vig_cer_FM.' </span></p>';
                            }
                            if($fecha_vig_pol_seg<$hoy){
                                $Msg_vig_pol_seg='<p>Vigencia  de poliza de seguros<span style="color:red;"> VENCIDA =>  '.$fecha_vig_pol_seg.' </span></p>';
                            }
                            if($fecha_vig_cer_Nem<$hoy){
                                $Msg_vig_cer_Nem='<p>Vigencia 
                                de certificado de NO emisiones <span style="color:red;">VENCIDA =>  '.$fecha_vig_cer_Nem.' </span></p>';
                            }
                            
                            if($fecha_vig_cer_FM>$hoy and $fecha_vig_pol_seg>$hoy and $fecha_vig_cer_Nem>$hoy){
                                echo "matricula valida";                                
                            }                            
                        }else{
                            if($fecha_vig_pol_seg>$hoy){
                                echo "matricula valida";
                            }else{
                                 $Msg_vig_pol_seg='<p>Vigencia  de poliza de seguros<span style="color:red;"> VENCIDA =>  '.$fecha_vig_pol_seg.' </span></p>';
                            }
                        } 
                    }else{////// comprueba Semiremolques, dolys, remolques
                       if($mtto){
                           echo "matricula valida";
                       }else{
                            $Msg_vig_Mtto='<p>Vigencia  de Matto<span style="color:red;"> VENCIDA =>  '.$fecha_vig_Mtto.' </span></p>';
                            
                       }
                    }
                }else{
                    if($fecha_lim>=$fecha_up){
                        echo '<input type="hidden" name="errores[]" id="errores" value="false" />';
                        echo "<span style='color:yellow;'>Necesita comprobar datos de registro </span>";
                        echo "<script>document.getElementById('guardar').disabled = true; </script>";
                        ?>
                        <form id="opc" action="comprobar_datos.php?idsap=1" name="opc" method="post">
                            <input type="hidden" name="user" value="<?php echo $_GET['user'] ?>" />
                            <input type="hidden" name="ubicacion" value="<?php echo $_GET['ubic'];?>" />
                            <input type="submit" id="verif" class="btn btn-danger " value="Comprobar datos de registro" />
                        </form>
                      <?php
                    }
                }
                //si tiene un error
                if($Msg_vig_Mtto != '' || $Msg_vig_cer_FM != '' ||$Msg_vig_pol_seg != '' || $Msg_vig_cer_Nem != '' ){
                    /*echo '<input type="hidden" name="errores[]" id="errores" value="false" />';*/
                    echo '<button type="button"  class="btn btn-danger" name="boton_modal" data-toggle="modal" data-target="#miModal">Comprobar vigencias de documentos</button>';
                    echo '<div class="modal fade" id="miModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document" id="mdialTamanio">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span id="cerrar" aria-hidden="true">&times;</span>
                                        </button>
                                        <h4 class="modal-title" id="myModalLabel">Comprobar vigencia de documentos</h4>
                
                                    </div>
                                    <div class="modal-body">
                                        <p> Es necesario contar con todos los documentos vigentes para contiguar con la verificación.</p>
                                        '.$Msg_vig_cer_FM.$Msg_vig_pol_seg.$Msg_vig_cer_Nem.'
                                    </div>
                                </div>
                            </div>
                        </div>';
                        
                    echo'   <script>
                    $(document).ready(function()
                    {
                        // id de nuestro modal
                        alert("Comprobar vigencias de documentos");                    
                    });
                    </script>'; 
                  //  echo "<script>document.getElementById('guardar').disabled = true; </script>";  
                       
                }  
                
            }
            echo'<script type="text/javascript">
            
            xyz();
          </script>';
            // Close result set
            mysqli_free_result($result);   

        }else{
            echo "Matricula no Valida";
            
            if( strlen($term)==  7){
               // echo "<script>document.getElementById('guardar').disabled = true; </script>";
               echo '<input type="hidden" name="errores[]" id="errores" value="false" />';
               echo'<script type="text/javascript">                        
                        xyz();
                      </script>'; 
            }            
        }

    }else{
        echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
    }

}



// close connection

mysqli_close($link);

?>
