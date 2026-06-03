<?php
  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $ID_cadena=$_POST["ID_cadena"];

if($_POST['ID_cadena'])
{
    $query="SELECT * from Configuracion where cadena like '%$ID_cadena%';";
    $results = $db_handle->runQuery($query);
?>
    <option value="">Seleccione Configuracion</option>
<?php
    foreach($results as $concepto) {
?>
    <option value="<?php echo $concepto['clave']; ?>"><?php echo $concepto['configuracion']; ?></option>
<?php
    }
}
?>