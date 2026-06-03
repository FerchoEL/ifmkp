<?php
  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $id_tramo=$_POST["id_tramo"];

if($_POST['id_tramo'])
{
    $query="SELECT * from Tipo where configuracion like '%$id_tramo%' order by orden;";
    $results = $db_handle->runQuery($query);
?>
    <option value="">Seleccione Componente</option>
<?php
    foreach($results as $concepto) {
?>
    <option value="<?php echo $concepto["ID_tipo"]; ?>"><?php echo $concepto["tipo"]; ?></option>
<?php
    }
}
?>