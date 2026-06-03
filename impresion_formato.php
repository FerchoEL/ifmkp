<html>

<head>

<title>Formato Universal de Verificacion</title>

<meta http-equiv="Content-type" content="text/html; charset=utf-8" />



</head>

<body bgcolor="#FFFFFF">



<script>

function desactiva(tag, tag2, tag3) {

    document.getElementById(tag).disabled = true;

    document.getElementById(tag2).required = false;

    document.getElementById(tag3).style.backgroundColor = "#FFFFFF";

}



function activa(tag, tag2, tag3) {

    document.getElementById(tag).disabled = false;

    document.getElementById(tag2).required = true;

    document.getElementById(tag3).style.backgroundColor = '#FF0000';

}

</script>



<?

  $conf=$_GET['conf'];

  require_once("dbcontroller.php");

  $db_handle = new DBController();

  $cat="select DISTINCT(categoria) as categoria from Campo";

  header("Content-Type: text/html;charset=utf-8");



?>



<form action="test2.php" name="verificacion" method="post">

<div align="center">

<b>  <font size="6">Formato Universal de Verificacion</font></b>

</div>

<br>

<table width="100%" border="1" align="center">

  <tr>

     <td align="center" valign="middle" bgcolor="#DEDEDE">

       <b>Cadena:</b>

     </td>

     <td align="center" valign="middle" bgcolor="#DEDEDE">

       <b>Verificador:</b>

     </td>

     <td align="center" valign="middle" bgcolor="#DEDEDE">

       <b>U.N.:</b>

     </td>

     <td align="center" valign="middle" bgcolor="#DEDEDE">

      <b> Fecha:</b>

     </td>

  </tr>

  <tr>

     <td align="center" valign="middle">

       <br>

     </td>

     <td align="center" valign="middle">

       <br>

     </td>

     <td align="center" valign="middle">

       <br>

     </td>

     <td align="center" valign="middle">

       <br>

     </td>

  </tr>

  <tr>

     <td align="center" valign="middle" bgcolor="#DEDEDE">

       <b>Configuracion:</b>

     </td>

     <td align="center" valign="middle" colspan="3" bgcolor="#DEDEDE">

       <b>Transportista:</b>

     </td>

  </tr>

  <tr>

     <td align="center" valign="middle">

       <br>

     </td>

     <td align="center" valign="middle" colspan="3">

       <br>

     </td>

  </tr>

  <tr>

     <td align="center" valign="middle" bgcolor="#DEDEDE">

      <b> Placa Tractocamion:</b>

     </td>

     <td align="center" valign="middle" bgcolor="#DEDEDE">

      <b> Placa Semirremolque:</b>

     </td>

     <td align="center" valign="middle" bgcolor="#DEDEDE">

     <b>  Placa Convertidor:</b>

     </td>

     <td align="center" valign="middle" bgcolor="#DEDEDE">

      <b> Placa Remolque:</b>

     </td>

  </tr>

  <tr>

     <td align="center" valign="middle">

       <br>

     </td>

     <td align="center" valign="middle">

       <br>

     </td>

     <td align="center" valign="middle">

       <br>

     </td>

     <td align="center" valign="middle">

       <br>

     </td>

  </tr>



</table>

<br>

<br>


<table border="1" width="100%" align="center">

  <?php

  $r_cat=$db_handle->runQuery($cat);

  foreach($r_cat as $r1)

  {

    $categoria=$r1['categoria'];

    ?>

    <tr>

      <td bgcolor="#0000FF" colspan="6">

        <font size="3" color="#FFFFFF"><b><?php echo $categoria; ?></b></font>

      </td>

    </tr>

    <?php

    $sub="select DISTINCT(concat(categoria, subcategoria)), subcategoria from Campo where categoria='$categoria'";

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

      </tr>

      <?php

      $campo="select DISTINCT(campo) as campo, tipo, criticidad, ID_campo from Campo where categoria='$categoria' AND subcategoria='$subcategoria'";

      //$campo="SELECT convert(convert(campo, binary) using latin1) AS campo, convert(cast(convert(tipo using latin1) as binary) using utf8) as tipo  from Campo where $conf AND categoria='$categoria' AND subcategoria='$subcategoria'";

      $r_campo=$db_handle->runQuery($campo);

      foreach($r_campo as $r3)

      {

        $camp=$r3['campo'];

        $tipo=$r3['tipo'];

        $ID_campo=$r3['ID_campo'];

        if($r3['criticidad']=="1")
          $criticidad="";
        else
          $criticidad="FC";

        ?>

        <tr id="row<?php echo $ID_campo; ?>">

          <td width="67%">

            <font size="3" color="#000000"><?php echo $camp; ?></font>

          </td>

          <td width="10%" align="center" valign="middle">

            <font size="3" color="#000000"><?php echo $tipo; ?></font>

          </td>
          <td width="10%" align="center" valign="middle">

            <font size="3" color="#000000"><?php echo $criticidad; ?></font>

          </td>

          <td width="5%" align="center" valign="middle">

            <font size="3" color="#000000"><input type="radio" name="cumple<?php echo $ID_campo; ?>" value="1" onclick="desactiva('boton<?php echo $ID_campo; ?>','foto<?php echo $ID_campo; ?>','row<?php echo $ID_campo; ?>')" /></font>

          </td>

          <td width="5%" align="center" valign="middle" nowrap>

            <font size="3" color="#000000"><input type="radio" name="cumple<?php echo $ID_campo; ?>" value="-1" onclick="activa('boton<?php echo $ID_campo; ?>','foto<?php echo $ID_campo; ?>','row<?php echo $ID_campo; ?>')" /><input type="file" id="foto<?php echo $ID_campo; ?>" name="foto<?php echo $ID_campo; ?>" hidden/></font>

          </td>

          <td width="5%" align="center" valign="middle">

            <font size="3" color="#000000"><input type="radio" name="cumple<?php echo $ID_campo; ?>" value="0" onclick="desactiva('boton<?php echo $ID_campo; ?>','foto<?php echo $ID_campo; ?>','row<?php echo $ID_campo; ?>')" /></font>

          </td>

        </tr>

        <?php

      }

    }

  }

  ?>

</table>







</form>



</body>



</html>