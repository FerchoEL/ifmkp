
<?php


    $boundary= md5(time()); //valor boundary
	$htmlalt_boundary= $boundary. "_htmlalt"; //boundary suplementario
	$subject="PHP CON ADJUNTO"; //titulo del correo
 
	//cabeceras para enviar correo en formato HTML
	$headers = "MIME-Version: 1.0\r\n";
	$headers .= "Content-Type: multipart/mixed; boundary=\"". $boundary. "\"\r\n"; //datos mixteados 
	$headers .= "From: <support@kpcertification.com>\r\n"; //correo del que lo envia
 
	//incia cuerpo del mensaje que se visualiza
	$cuerpo="--". $boundary. "\r\n";
	$cuerpo .= "Content-Type: multipart/alternative; boundary=\"". $htmlalt_boundary. "\"\r\n\r\n"; //contenido alternativo: texto o html
	$cuerpo .= "--". $htmlalt_boundary. "\r\n";
	
	$cuerpo .= "Content-Type: text/html; charset=iso-8859-1\r\n";
	$cuerpo .= "Content-Transfer-Encoding: 8bits\r\n\r\n";
    $cuerpo .= "\r\n\r\n";
	$cuerpo .= "--". $htmlalt_boundary. "--\r\n\r\n"; //fin cuerpo mensaje a mostrar

	
	//archivos adjuntos
	
		$archivo= "reporte.xls";
	$buf_type= "application/vnd.ms-excel"; //obtenemos tipo archivo
 
      echo  $fp= fopen( "file/".$archivo, "r" ); //abrimos archivo
		$buf= fread( $fp, filesize("file/".$archivo) ); //leemos archivo completamente
		fclose($fp); //cerramos apuntador;
 
		$cuerpo .= "--". $boundary. "\r\n";
		$cuerpo .= "Content-Type: ". $buf_type. "; name=\"". $archivo. "\"\r\n"; //envio directo de datos
		$cuerpo .= "Content-Transfer-Encoding: base64\r\n";
		$cuerpo .= "Content-Disposition: attachment; filename=\"". $archivo. "\"\r\n\r\n";
		$cuerpo .= base64_encode($buf). "\r\n\r\n";
	
	$cuerpo .= "--". $boundary. "--\r\n\r\n"; 
 
   echo $cuerpo;
	mail("lufeesle@gmail.com", $subject, $cuerpo, $headers) ;
	?>