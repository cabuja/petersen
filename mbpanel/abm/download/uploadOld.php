<?php
session_start();
$carpetaAdjunta="../../images/products/";
// Contar envían por el plugin
$Imagenes =count(isset($_FILES['imagenes']['name'])?$_FILES['imagenes']['name']:0);
$infoImagenesSubidas = array();
for($i = 0; $i < $Imagenes; $i++) {

	// El nombre y nombre temporal del archivo que vamos para adjuntar
	$nombreArchivo=isset($_FILES['imagenes']['name'][$i])?$_FILES['imagenes']['name'][$i]:null;
	$nombreTemporal=isset($_FILES['imagenes']['tmp_name'][$i])?$_FILES['imagenes']['tmp_name'][$i]:null;

	$extension = end(explode('.',$_FILES['imagenes']['name'][$i])); // obtengo la extension
	$GUID = $_SESSION["GUID"];
	// random 4 digitos
	$random_digit=md5($_FILES['imagenes']['name'][$i]);
	$new_file_name=$random_digit."--".$GUID.".".$extension;
	
	$rutaArchivo=$carpetaAdjunta.$new_file_name;
	move_uploaded_file($nombreTemporal,$rutaArchivo);

	$new_file_name[$i]=$new_file_name;
	
	$infoImagenesSubidas[$i]=array("caption"=>"$nombreArchivo","height"=>"120px","url"=>"borrar.php","key"=>$nombreArchivo);
	$ImagenesSubidas[$i]="<img  height='120px'  src='$rutaArchivo' class='file-preview-image'>";

}

$arr = array("file_id"=>0,"overwriteInitial"=>true,"initialPreviewConfig"=>$infoImagenesSubidas,
			 "initialPreview"=>$ImagenesSubidas);

include "../../functions/formatDate.php";
date_default_timezone_set('America/Argentina/Buenos_Aires');
$dateUpd = date("Y-m-d H:i:s");
$date = formatDateMySql($date,$separador);

@$link = mysql_connect("localhost", "root", "");
mysql_select_db("viksi26281812", $link);
mysql_query("INSERT INTO imgproducts VALUES(0, '$new_file_name','$GUID','2','$dateUpd','1')", $link);
mysql_close($link);

echo json_encode($arr);
?>


