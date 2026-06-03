<?php
  require_once("dbcontroller.php");
  $db_handle = new DBController();
  $tipo=$_POST['tipo'];
  if($tipo)
  {
    $query="SELECT * from Marca where tipo like '%$tipo%';";
    $results = $db_handle->runQuery($query);
    ?>
    <option value="">Seleccione Marca</option>
    <?php
    foreach($results as $concepto)
    {
    ?>
      <option value="<?php echo $concepto["ID_marca"]; ?>"><?php echo $concepto["marca"]; ?></option>
    <?php
    }
  }
?>