<?php
  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $id_tramo=$_POST["id_tramo"];

if($_POST['id_tramo'])
{
    $query="SELECT * from Marca where tipo like '%$id_tramo%';";
    $results = $db_handle->runQuery($query);
?>
    <option value="">Seleccione Marca</option>
<?php
    foreach($results as $concepto) {
?>
    <option value="<?php echo $concepto["ID_marca"]; ?>"><?php echo $concepto["marca"]; ?></option>
<?php
    }
}
?>