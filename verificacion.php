<html>
<head>
<title>Formato de Verificacion</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
 <link rel="stylesheet" href="estilo2.css">
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
 <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
 <!-- Website Font style -->
	    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
		<link rel="stylesheet" href="style2.css">
		<!-- Google Fonts -->
		<link href='https://fonts.googleapis.com/css?family=Passion+One' rel='stylesheet' type='text/css'>
		<link href='https://fonts.googleapis.com/css?family=Oxygen' rel='stylesheet' type='text/css'>
</head>
<body bgcolor="#FFFFFF">

<script>
function desactiva(tag, tag2, tag3, tag4) {
    document.getElementById(tag).hidden = true;
    document.getElementById(tag4).required = false;
    document.getElementById(tag2).required = false;
    document.getElementById(tag3).style.backgroundColor = "#FFFFFF";
}

function activa(tag, tag2, tag3, color,tag4) {
    document.getElementById(tag).hidden = false;
    document.getElementById(tag4).required = true;
    document.getElementById(tag2).required = true;
    document.getElementById(tag3).style.backgroundColor = color;
}

function activa2(tag, tag2, tag3, color,tag4) {
    document.getElementById(tag).hidden = false;
    document.getElementById(tag4).required = true;
    document.getElementById(tag2).required = true;
    document.getElementById(tag3).style.backgroundColor = color;
}

function desactiva2(tag, tag2, tag3, tag4) {
    document.getElementById(tag).hidden = true;
    document.getElementById(tag4).required = false;
    document.getElementById(tag2).required = false;
    document.getElementById(tag3).style.backgroundColor = "#E5AEE1";
}

function x(tag,tag2) {
    
    
     var x = document.getElementById(tag2);
    
      if (x.files.length != 0) {
      document.getElementById(tag).hidden = true;
    } 
}

function comprobarSelect(namecumple,idselec) {
    
    var sel = document.getElementById(idselec);
    var selectedOption = sel.options[sel.selectedIndex];
    console.log(selectedOption.value + ': ' + selectedOption.text);
 
    var radioCumple=document.getElementsByName(namecumple);
     for(var i=0;i<radioCumple.length;i++)
        {
            if(radioCumple[i].checked)
                valCumple=radioCumple[i].value;
        }
         
    var selcumple=selectedOption.text;

    selcumple=selcumple.substr(-9);

    if (selcumple=="NO CUMPLE" & valCumple==-1) 
      {
       // alert("desbloquear boton");
        document.getElementById("continuar").disabled=false;
        document.getElementById(idselec).style.color = 'black';
      }
    if (selcumple=="-- CUMPLE" & valCumple==1)
      {
       // alert("Desbloquear boton");
        document.getElementById("continuar").disabled=false;
        document.getElementById(idselec).style.color = 'black';
      }
    if (valCumple==0) 
      {
        document.getElementById("continuar").disabled=false;
        document.getElementById(idselec).style.color = 'black';
      }
    if (selcumple=="NO CUMPLE" & valCumple==1||selcumple=="-- CUMPLE" & valCumple==-1)
      {
        alert("El valor seleccionado no coincide con el estado marcado CUMPLE/NO CUMPLE");
        document.getElementById(idselec).style.color = 'red';
        sel.selectedIndex=0;
        document.getElementById("continuar").disabled=true;
      }

      
}
</script>

<?php
  $conf=$_GET['conf'];
  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $user=$_GET['usuario'];
  $ubicacion=$_GET['ubic'];
  $array_elements = array();
  $modelo = 0;
  $modificado = 0;
  $t_placa = '';
  $fed = '';
  if (!$user || !$ubicacion || !$_GET['cadena'] || !$_GET['operador'] || !$conf  )
  {
    ?>
      <script>
        window.location.href="http://kpcertification.com/prueba/";
      </script>
    <?php
  }
//  echo "UNIDAD MOTRIZ= ".$_GET['unidad']['motriz'];
  if($_GET['unidad']['motriz'])
  {
    $placa=$_GET['unidad']['motriz'];
    $q_placa="select * from Unidad where qr='$placa';";
    $r_placa=$db_handle->runQuery($q_placa);
    foreach($r_placa as $rpla)
    {
      $modelo=$rpla['modelo'];
      $modificado=$rpla['modificado'];
      $t_placa=$rpla['t_placa'];
//      echo "tipo placa = $t_placa <br><br>";
    }
    if( ((2120-$modelo)>10 || $modificado) && $conf!="c")
    {
      $conf="m".$conf;
    }
  }
  if ($t_placa=="Federal")
  {
    $fed="";
  }
  else
  {
    if($t_placa=="Estatal")
    {
      $fed="and federal='0'";
    }
  }
 // echo "Tipo de Unidad=$conf<br>";
  $cat="select DISTINCT(categoria) as categoria from Campo where $conf";
  //echo "$cat<br>";
  header("Content-Type: text/html;charset=utf-8");
?>
<form accept-charset="utf-8" action="resumen.php" name="verificacion" method="post" >
<input type="hidden" name="motriz" value="<?php echo $_GET['unidad']['motriz']; ?>" />
<input type="hidden" name="semirremolque" value="<?php echo $_GET['unidad']['semirremolque'] ?? ''; ?>" />
<input type="hidden" name="convertidor" value="<?php echo $_GET['unidad']['convertidor'] ?? ''; ?>" />
<input type="hidden" name="remolque" value="<?php echo $_GET['unidad']['Remolque'] ?? ''; ?>" />
<input type="hidden" name="conf" value="<?php echo $conf; ?>" />
<input type="hidden" name="ubic" value="<?php echo $_GET['ubic']; ?>" />
<input type="hidden" name="cadena" value="<?php echo $_GET['cadena']; ?>" />
<input type="hidden" name="usuario" value="<?php echo $_GET['usuario']; ?>" />
<input type="hidden" name="operador" value="<?php echo $_GET['operador']; ?>" />
<input type="hidden" name="fecha_real" value="<?php echo $_GET['fecha_real']; ?>" />
<input type="hidden" name="latitud" value="<?php echo $_GET['latitud']; ?>" />
<input type="hidden" name="longitud" value="<?php echo $_GET['longitud']; ?>" />

<table border="1" width="100%" align="center">
  <?php
  $r_cat=$db_handle->runQuery($cat);
  foreach($r_cat as $r1)
  {
    $categoria=$r1['categoria'];
    ?>
    <tr>
      <td bgcolor="#0000FF" colspan="9">
        <font size="3" color="#FFFFFF"><b><?php echo $categoria; ?></b></font>
      </td>
    </tr>
    <?php
    $sub="select DISTINCT(concat(categoria, subcategoria)), subcategoria from Campo where $conf AND categoria='$categoria'";
    $r_sub=$db_handle->runQuery($sub);
    foreach($r_sub as $r2)
    {
      $subcategoria=$r2['subcategoria'];
      ?>
      <tr>
        <td bgcolor="#C0C0C0" colspan="1">
          <font size="3" color="#000000"><i><?php echo $subcategoria; ?></i></font>
        </td>
        <td bgcolor="#C0C0C0" align="center" valign="middle">
          <font size="3" color="#000000"><i>Info</i></font>
        </td>
        <td bgcolor="#C0C0C0" align="center" valign="middle">
          <font size="3" color="#000000"><i>Tipo</i></font>
        </td>
        <td bgcolor="#C0C0C0" align="center" valign="middle">
          <font size="3" color="#000000"><i>Criticidad</i></font>
        </td>
        <td bgcolor="#C0C0C0" align="center" valign="middle">
          <font size="3" color="#000000"><i>Cumple</i></font>
        </td>
        <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>
          <font size="3" color="#000000"><i>No Cumple</i></font>
        </td>
        <td bgcolor="#C0C0C0" align="center" valign="middle">
          <font size="3" color="#000000"><i>N/A</i></font>
        </td>
        <td bgcolor="#C0C0C0" align="center" valign="middle">
          <font size="3" color="#000000"><i>Valor numerico</i></font>
        </td>
        <td bgcolor="#C0C0C0" align="center" valign="middle">
          <font size="3" color="#000000"><i>Comentario</i></font>
        </td>
      </tr>
      <?php
      $campo="select DISTINCT(campo) as campo, tipo, ID_campo, criticidad, info from Campo where $conf AND categoria='$categoria' AND subcategoria='$subcategoria' and desactivar!=1 $fed";
//      echo "$campo <br><br>";
      //$campo="SELECT convert(convert(campo, binary) using latin1) AS campo, convert(cast(convert(tipo using latin1) as binary) using utf8) as tipo  from Campo where $conf AND categoria='$categoria' AND subcategoria='$subcategoria'";
      $r_campo=$db_handle->runQuery($campo);
      foreach($r_campo as $r3)
      {
        $camp=$r3['campo'];
        $tipo=$r3['tipo'];
        $ID_campo=$r3['ID_campo'];
        $criticidad=$r3['criticidad'];
        $info=$r3['info'];
        ?>

        <tr  bgcolor= "#FFFFFF" id="row<?php echo $ID_campo; ?>">
          <td width="50%">
            <font size="3" color="#000000"><?php echo $camp; ?></font>
          </td>
           
          <td width="5%" align="center" valign="middle">
            <div class="modal fade" id="miModal<?php echo $ID_campo; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            	<div class="modal-dialog" role="document" id="mdialTamanio">
            		<div class="modal-content">
            			<div class="modal-header">
            				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
            					<span id="cerrar" aria-hidden="true">&times;</span>
            				</button>
            				<h4 class="modal-title" id="myModalLabel">Factores a verificar</h4>
            			</div>
            			<div class="modal-body">
            			<?php echo $info; ?>	
            			</div>
            		</div>
            	</div>
            </div>
            <?php 
                if($info <> ""){
            ?>
           <!-- <button type="button"  data-toggle="modal" data-target="#miModal<?php echo $ID_campo; ?>">
	           <img src="img/bt_info_s.png" width="39" height="38">
            </button>-->

            <img src="img/bt_info_s.png" width="39" height="38"  data-toggle="modal" data-target="#miModal<?php echo $ID_campo; ?>">
             <?php  } ?>
             
          </td>
          <td width="5%" align="center" valign="middle">
            <font size="3" color="#000000"><?php echo $tipo; ?></font>
          </td>
          <td width="5%" align="center" valign="middle">
            <font size="3" color="#000000"><?php if ($criticidad==5) {echo "FC"; $color='#FF0000'; $a="";} else { $color='#FFFF00'; $a="2";} ?></font>
          </td>
          <td width="5%" align="center" valign="middle">
            <font size="3" color="#000000"><input type="radio" name="cumple<?php echo $ID_campo; ?>" value="1" checked onclick="desactiva('boton<?php echo $ID_campo; ?>','foto<?php echo $ID_campo; ?>','row<?php echo $ID_campo; ?>', 'comentario<?php echo $ID_campo; ?>')" /></font>
          </td>
          <td width="5%" align="center" valign="middle" nowrap>
            <font size="3" color="#000000"><input type="radio" name="cumple<?php echo $ID_campo; ?>" value="-1" onclick="activa<?php echo $a; ?>('boton<?php echo $ID_campo; ?>','foto<?php echo $ID_campo; ?>','row<?php echo $ID_campo; ?>', '<?php echo $color; ?>', 'comentario<?php echo $ID_campo; ?>')" /><input type="file" id="foto<?php echo $ID_campo; ?>" name="foto<?php echo $ID_campo; ?>" hidden  onchange="x('boton<?php echo $ID_campo; ?>','foto<?php echo $ID_campo; ?>')"/><input type="button" name="boton<?php echo $ID_campo; ?>" id="boton<?php echo $ID_campo; ?>" value="Foto" onclick="document.getElementById('foto<?php echo $ID_campo; ?>').click()" hidden /></font>
          </td>
          <td width="5%" align="center" valign="middle">
            <font size="3" color="#000000"><input type="radio" name="cumple<?php echo $ID_campo; ?>" value="0" onclick="desactiva2('boton<?php echo $ID_campo; ?>','foto<?php echo $ID_campo; ?>','row<?php echo $ID_campo; ?>', 'comentario<?php echo $ID_campo; ?>')" /></font>
          </td>
          <td width="5%" align="center" valign="middle" nowrap>
            <?php
            
                 $sqlval="select * from Valor_Detalle where ID_campo='$ID_campo'";
                $r_sqlval=$db_handle->runQuery($sqlval);
             if ($r_sqlval != null) {
                
            ?>

           <select id="val_num<?php echo $ID_campo; ?>" name="val_num<?php echo $ID_campo; ?>" onchange="comprobarSelect('cumple<?php echo $ID_campo; ?>','val_num<?php echo $ID_campo; ?>')" required>
            <option disabled selected value=''  >Selecciona un valor</option>
            <?php 
            foreach($r_sqlval as $r3)
                {
                  $ID_valor=$r3['ID_valor'];
                  $descripcion=$r3['descripcion'];
                  if($r3['cumple']==1){
                     $cumpleV="CUMPLE";
                  }
                  else{
                     $cumpleV="NO CUMPLE";
                  }
                 

                  echo "<option value=$ID_valor >$descripcion -- $cumpleV</option>";

                } 
              ?>

           </select>
           <?php
            }
           ?>
          </td>
          <td width="5%" align="center" valign="middle" nowrap>
           <input type="text" id="comentario<?php echo $ID_campo; ?>" name="comentario<?php echo $ID_campo; ?>" <?php echo ($ID_campo==661) ? "minlength='10' required":"minlength='20'" ?> />
          </td>
        </tr>
        <?php
       
        	if (empty($_FILES['foto'.$ID_campo]['tmp_name'])) {
          	 $array_elements[] = "foto".$ID_campo;
       		
        }
      }
    }
  }

  ?>
</table>
  <div class="form-group ">
             <input type="submit" name="enviar" value="Continuar" class="btn btn-primary btn-lg btn-block login-button" id="continuar" />
          </div>
  
</div>
 <input type="hidden" name="array" value='<?php echo serialize($array_elements);?>'>
</form>

</body>
</html>
