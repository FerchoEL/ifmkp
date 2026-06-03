<?php
class UploaderIMG{

    public $target_dir ;
    public $target_file;
    public $uploadOk=1;
    public $imageFileType;
    public $image_temp_name;
    public $image_name;
    public $image_size;
    
    public function re(){
        return $b="aaaaaaa";
    }
  
    public function upLoadImg($carpeta_placa,$nombre_imagen,$nombre_imagen_temp,$tamano_imagen,$archivo){

        //return "upLoadImg($carpeta_placa,$nombre_imagen,$nombre_imagen_temp,$tamano_imagen)";
        
        $this->target_dir = $carpeta_placa; 
        $this->target_file = $this->target_dir . basename($nombre_imagen);
        $this->imageFileType = strtolower(pathinfo( $this->target_file,PATHINFO_EXTENSION));
        $this->image_temp_name = $nombre_imagen_temp;
        $this->image_name = $nombre_imagen;
        $this->image_size = $tamano_imagen;
        $this->archivo= $archivo;        
        //return $x="targetdir= ".$this->target_dir."|| targetfile= ".$this->target_file."|| targefiletype= ".$this->imageFileType;
        //return $this->target_dir . $this->archivo.".".$this->imageFileType;
        
        
       

 // Check if image file is a actual image or fake image
        $check = getimagesize($this->image_temp_name);
        if($check !== false) {
            //return "File is an image - " . $check["mime"] . ".";
            $uploadOk = 1;
        } else {
            return "File is not an image.";
            $uploadOk = 0;
        }
        
        
        /* Check if file already exists
        if (file_exists($this->target_dir . $this->target_file)) {
        return "Sorry, file already exists.";
        $uploadOk = 0;
        }*/
        
        //Check file size
        if ($this->image_size > 3000000) {
        return "Sorry, your file is too large.";
        $uploadOk = 0;
        }
        
        // Allow certain file formats
        if($this->imageFileType != "jpg" && $this->imageFileType != "png" && $this->imageFileType != "jpeg"
        && $this->imageFileType != "gif" ) {
        return "Sorry, only JPG, JPEG, PNG & GIF files are allowed. $this->imageFileType ";
        $uploadOk = 0;
        }
        
        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
        return "Sorry, your file was not uploaded.";
        // if everything is ok, try to upload file
        } else {
        if (move_uploaded_file($this->image_temp_name , $this->target_dir . $this->archivo.".".$this->imageFileType)) {
            return "The file ". basename( $this->image_name). " has been uploaded. $this->image_temp_name, $this->target_file || $this->target_dir . $this->archivo.".".$this->imageFileType" ;
        } else {
            return "Sorry, there was an error uploading your file.";
        }
        }
    }    
}
    ?>
