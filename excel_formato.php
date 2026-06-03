<html>

<head>

<title>Formato Universal de Verificacion</title>

<meta http-equiv="Content-type" content="text/html; charset=utf-8" />



</head>

<body bgcolor="#FFFFFF">

<form>

<?



  $conf=$_GET['conf'];

  require_once("dbcontroller.php");

  $db_handle = new DBController();

  $cat="select DISTINCT(categoria) as categoria from Campo";

  header("Content-Type: text/html;charset=utf-8");


$tabla='<table border="1" width="100%" align="center">';

?>






  <?php

  $r_cat=$db_handle->runQuery($cat);

  foreach($r_cat as $r1)

  {

    $categoria=$r1['categoria'];

    $tabla.='<tr>
            <td bgcolor="#0000FF" colspan="41">
            <font size="3" color="#FFFFFF"><b>'.$categoria.'</b></font>
            </td>
            </tr>';

    $sub="select DISTINCT(concat(categoria, subcategoria)), subcategoria from Campo where categoria='$categoria'";

    $r_sub=$db_handle->runQuery($sub);

    foreach($r_sub as $r2)

    {

      $subcategoria=$r2['subcategoria'];

    

$tabla.='      <tr>

        <td bgcolor="#C0C0C0" colspan="1">

          <font size="3" color="#000000">'.$subcategoria.'</font>

        </td>

       
        <td bgcolor="#C0C0C0" align="center" valign="middle">

          <font size="3" color="#000000"><i>Criticidad</i></font>

        </td>

    
        
        
         <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>fp</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>ft</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>fv</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>fq</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>sp</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>st</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>sv</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>sq</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>up</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>ut</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>uv</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>uq</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>c</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>mfp</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>mft</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>mfv</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>mfq</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>msp</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>mst</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>msv</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>msq</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>mup</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>mut</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>muv</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>muq</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>tracto</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>rp</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>rt</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>rv</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>rq</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>convertidor</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>spc</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>fpc</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>mspc</td>
 <td bgcolor="#C0C0C0" align="center" valign="middle" nowrap>mfpc</td>


      </tr>';

      $campo="select DISTINCT(campo) as campo, tipo, criticidad, ID_campo, fp,
ft,
fv,
fq,
sp,
st,
sv,
sq,
up,
ut,
uv,
uq,
c,
mfp,
mft,
mfv,
mfq,
msp,
mst,
msv,
msq,
mup,
mut,
muv,
muq,
tracto,
rp,
rt,
rv,
rq,
convertidor,
spc,
fpc,
mspc,
mfpc  from Campo where categoria='$categoria' AND subcategoria='$subcategoria'";

      //$campo="SELECT convert(convert(campo, binary) using latin1) AS campo, convert(cast(convert(tipo using latin1) as binary) using utf8) as tipo  from Campo where $conf AND categoria='$categoria' AND subcategoria='$subcategoria'";

      $r_campo=$db_handle->runQuery($campo);

      foreach($r_campo as $r3)

      {

        $camp=$r3['campo'];

        $ID_campo=$r3['ID_campo'];

        if($r3['criticidad']=="1")
          $criticidad="";
        else
          $criticidad="FC";

$fp=$r3['fp'];
$ft=$r3['ft'];
$fv=$r3['fv'];
$fq=$r3['fq'];
$sp=$r3['sp'];
$st=$r3['st'];
$sv=$r3['sv'];
$sq=$r3['sq'];
$up=$r3['up'];
$ut=$r3['ut'];
$uv=$r3['uv'];
$uq=$r3['uq'];
$c=$r3['c'];
$mfp=$r3['mfp'];
$mft=$r3['mft'];
$mfv=$r3['mfv'];
$mfq=$r3['mfq'];
$msp=$r3['msp'];
$mst=$r3['mst'];
$msv=$r3['msv'];
$msq=$r3['msq'];
$mup=$r3['mup'];
$mut=$r3['mut'];
$muv=$r3['muv'];
$muq=$r3['muq'];
$tracto=$r3['tracto'];
$rp=$r3['rp'];
$rt=$r3['rt'];
$rv=$r3['rv'];
$rq=$r3['rq'];
$convertidor=$r3['convertidor'];
$spc=$r3['spc'];
$fpc=$r3['fpc'];
$mspc=$r3['mspc'];
$mfpc=$r3['mfpc'];

        
            
     $tabla.='

        <tr id="row$ID_campo">

          <td width="67%">

            <font size="3" color="#000000"> '.$camp.' </font>

          </td>

       
          <td width="10%" align="center" valign="middle">

            <font size="3" color="#000000"> '.$criticidad.' </font>

          </td>

       <td width="5%" align="center" valign="middle">'.$fp.'</td>
<td width="5%" align="center" valign="middle">'.$ft.'</td>
<td width="5%" align="center" valign="middle">'.$fv.'</td>
<td width="5%" align="center" valign="middle">'.$fq.'</td>
<td width="5%" align="center" valign="middle">'.$sp.'</td>
<td width="5%" align="center" valign="middle">'.$st.'</td>
<td width="5%" align="center" valign="middle">'.$sv.'</td>
<td width="5%" align="center" valign="middle">'.$sq.'</td>
<td width="5%" align="center" valign="middle">'.$up.'</td>
<td width="5%" align="center" valign="middle">'.$ut.'</td>
<td width="5%" align="center" valign="middle">'.$uv.'</td>
<td width="5%" align="center" valign="middle">'.$uq.'</td>
<td width="5%" align="center" valign="middle">'.$c.'</td>
<td width="5%" align="center" valign="middle">'.$mfp.'</td>
<td width="5%" align="center" valign="middle">'.$mft.'</td>
<td width="5%" align="center" valign="middle">'.$mfv.'</td>
<td width="5%" align="center" valign="middle">'.$mfq.'</td>
<td width="5%" align="center" valign="middle">'.$msp.'</td>
<td width="5%" align="center" valign="middle">'.$mst.'</td>
<td width="5%" align="center" valign="middle">'.$msv.'</td>
<td width="5%" align="center" valign="middle">'.$msq.'</td>
<td width="5%" align="center" valign="middle">'.$mup.'</td>
<td width="5%" align="center" valign="middle">'.$mut.'</td>
<td width="5%" align="center" valign="middle">'.$muv.'</td>
<td width="5%" align="center" valign="middle">'.$muq.'</td>
<td width="5%" align="center" valign="middle">'.$tracto.'</td>
<td width="5%" align="center" valign="middle">'.$rp.'</td>
<td width="5%" align="center" valign="middle">'.$rt.'</td>
<td width="5%" align="center" valign="middle">'.$rv.'</td>
<td width="5%" align="center" valign="middle">'.$rq.'</td>
<td width="5%" align="center" valign="middle">'.$convertidor.'</td>
<td width="5%" align="center" valign="middle">'.$spc.'</td>
<td width="5%" align="center" valign="middle">'.$fpc.'</td>
<td width="5%" align="center" valign="middle">'.$mspc.'</td>
<td width="5%" align="center" valign="middle">'.$mfpc.'</td>


          

        </tr>';

 

      }

    }

  }

  

$tabla.='</table>';



?>

</form>
</body>


</html>

<?php 


$file1.=header('Content-disposition: attachment; filename=filename.xls'); 
$file1.=header("Content-type: application/vnd.ms-excel; name='excel"); 
$file1.=readfile('/file/filename.xls'); 
$tabla;

$file1.=$tabla;

$fp1 = fopen('/home/kpcertification/public_html/verificacion/reportes/file/CAMPO.xls', "w");
fwrite($fp1, $file1);
	fclose($fp1);



echo $tabla;

?>