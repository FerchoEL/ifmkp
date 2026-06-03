<?php
$carpeta_placa = $_SERVER['DOCUMENT_ROOT'].'/verificacion_pruebas/fotos/';
if (!file_exists($carpeta_placa)) {
 mkdir($carpeta_placa, 0777, true);
}
  require_once("uploadimg.php");
  require_once("resize.php");
  $nombre_img_cer_FM=$_FILES['img_cer_FM']['name']; 
  $nombre_temp_img_cer_FM=$_FILES['img_cer_FM']['tmp_name']; 
  $tipo_img_cer_FM=$_FILES['img_cer_FM']['type'];
  $tamano_img_cer_FM=$_FILES['img_cer_FM']['size'];
  $extension_img_cer_FM= end(explode(".", $nombre_img_cer_FM)); 
  $archivo_img_cer_FM='img_cer_FM';
  //var_dump($_FILES['img_cer_FM']);
  if(!empty($nombre_img_cer_FM)){
      
      $Up_img_cer_FM = new UploaderIMG();  
      echo  $result=$Up_img_cer_FM ->upLoadImg($carpeta_placa,$nombre_img_cer_FM,$nombre_temp_img_cer_FM,$tamano_img_cer_FM,$archivo_img_cer_FM);
      $Re_img_cer_FM  = new Resizer();    
      echo   $result=$Re_img_cer_FM ->resize_image($carpeta_placa,$nombre_img_cer_FM,$extension_img_cer_FM);
  }
  echo  "<br>";  
  echo  "<hr>";  
  echo  "<br>"; 
   
  $nombre_img_pol_seg=$_FILES['img_pol_seg']['name']; 
  $nombre_temp_img_pol_seg=$_FILES['img_pol_seg']['tmp_name']; 
  $tipo_img_pol_seg=$_FILES['img_pol_seg']['type'];
  $tamano_img_pol_seg=$_FILES['img_pol_seg']['size'];
  $extension_img_pol_seg= end(explode(".", $nombre_img_pol_seg)); 
  $archivo_img_pol_seg='img_pol_seg';
  //var_dump($_FILES['img_pol_seg']);
  if(!empty($nombre_img_pol_seg)){
      
      $Up_img_pol_seg = new UploaderIMG();  
      echo  $result=$Up_img_pol_seg ->upLoadImg($carpeta_placa,$nombre_img_pol_seg,$nombre_temp_img_pol_seg,$tamano_img_pol_seg,$archivo_img_pol_seg);
      $Re_img_pol_seg  = new Resizer();    
      echo   $result=$Re_img_pol_seg ->resize_image($carpeta_placa,$nombre_img_pol_seg,$extension_img_pol_seg);
  }
  echo  "<br>";  
  echo  "<hr>";  
  echo  "<br>";   

  $nombre_img_cer_Nem=$_FILES['img_cer_Nem']['name']; 
  $nombre_temp_img_cer_Nem=$_FILES['img_cer_Nem']['tmp_name']; 
  $tipo_img_cer_Nem=$_FILES['img_cer_Nem']['type'];
  $tamano_img_cer_Nem=$_FILES['img_cer_Nem']['size'];
  $extension_img_cer_Nem= end(explode(".", $nombre_img_cer_Nem)); 
  $archivo_img_cer_Nem='img_cer_Nem';
  //var_dump($_FILES['img_cer_Nem']);
  if(!empty($nombre_img_cer_Nem)){
      
      $Up_img_cer_Nem = new UploaderIMG();  
      echo  $result=$Up_img_cer_Nem ->upLoadImg($carpeta_placa,$nombre_img_cer_Nem,$nombre_temp_img_cer_Nem,$tamano_img_cer_Nem,archivo_img_cer_Nem);
      
      $Re_img_cer_Nem  = new Resizer();    
      echo   $result=$Re_img_cer_Nem ->resize_image($carpeta_placa,$nombre_img_cer_Nem,$extension_img_cer_Nem);
  }
  echo  "<br>";  
  echo  "<hr>";  
  echo  "<br>";  

  $nombre_img_Mtto=$_FILES['img_Mtto']['name']; 
  $nombre_temp_img_Mtto=$_FILES['img_Mtto']['tmp_name']; 
  $tipo_img_Mtto=$_FILES['img_Mtto']['type'];
  $tamano_img_Mtto=$_FILES['img_Mtto']['size'];
  $extension_img_Mtto= end(explode(".", $nombre_img_Mtto)); 
  $archivo_img_Mtto='img_Mtto';
  //var_dump($_FILES['img_Mtto']);
  if(!empty($nombre_img_Mtto)){
      
      $Up_img_Mtto = new UploaderIMG();  
      echo  $result=$Up_img_Mtto ->upLoadImg($carpeta_placa,$nombre_img_Mtto,$nombre_temp_img_Mtto,$tamano_img_Mtto,archivo_img_Mtto);
      
      $Re_img_Mtto  = new Resizer();    
      echo   $result=$Re_img_Mtto ->resize_image($carpeta_placa,$nombre_img_Mtto,$extension_img_Mtto);
  }
  echo  "<br>";  
  echo  "<hr>";  
  echo  "<br>";  
   
   /*

  echo   $result1=$ob_img->upLoadImg($carpeta_placa,$nombre_imagen,$nombre_imagen_temp,$tamano_imagen);
  var_dump($ob_img);
  echo "<br>";   
echo "<br>";echo "<br>";
     
    $ob_r = new Resizer();
    
  echo   $result=$ob_r->resize_image($carpeta_placa,$nombre_imagen,$extension);
*/


    