<?php
class Resizer{

    public $carpeta_placa;
    public $archivo;
    public $extension;

    public function resize_image($carpeta_placa,$archivo,$extension) {

        $this->carpera_placa=$carpeta_placa;
        $this->archivo=$archivo;
        $this->extension=$extension;
        
        if( $extension=="jpeg" ||  $extension=="jpg" ){
            $img_origen= imagecreatefromjpeg($carpeta_placa.$archivo);
        } 
        if( $extension=="png" ){
            $img_origen= imagecreatefrompng($carpeta_placa.$archivo);
        }
        $ancho_origen = imagesx($img_origen); //se obtiene el ancho de la imagen
            $alto_origen = imagesy($img_origen);//se obtiene el alto de la imagen
        $ancho_limite=1200;
        if ($ancho_origen>$alto_origen) {
        $ancho_dest=$ancho_limite;
        $alto_dest=($ancho_limite*imagesy($img_origen))/imagesx($img_origen);
        }else{
            $alto_dest=$ancho_limite;
            $ancho_dest=($ancho_limite*imagesx($img_origen))/imagesy($img_origen);
        }
        $img_destino= imagecreatetruecolor($ancho_dest, $alto_dest);
        //se crea la imagen segun las dimenciones dadas
        imagecopyresampled($img_destino, $img_origen,0,0,0,0,$ancho_dest,$alto_dest,$ancho_origen,$alto_origen) or imagecopyresized($img_destino, $img_origen,0,0,0,0,$ancho_dest,$alto_dest,$ancho_origen,$alto_origen); 

        if( $extension=="jpeg" ||  $extension=="jpg" ){
        imagejpeg($img_destino,$carpeta_placa.$archivo);
        }
        if( $extension=="png"){
        imagepng($img_destino,$carpeta_placa.$archivo);
        } 
    }

}