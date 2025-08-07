<?php
session_start();
if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') 
{
	if(isset($_GET["delete"]) && $_GET["delete"] == true)
	{
		include "../../class/Products.class.php";
		$filename = $_GET["filename"];
		$destino="../../images/products/";

		@$ext = end(explode('.',$filename)); // obtengo la extension
		$GUID = $_SESSION["GUID"];
		// random 4 digitos
		$nameMd5=md5($filename);
		$file_name_big=$nameMd5."--".$GUID."-big.".$ext;
		$file_name_small=$nameMd5."--".$GUID."-small.".$ext;

		if(file_exists('../../images/products/'.$file_name_big))
		{
			unlink('../../images/products/'.$file_name_big);
			$objImgDel = new Products();
			$objImgDel->delProductsImg($file_name_big);
		}

		if(file_exists('../../images/products/'.$file_name_small))
		{
			unlink('../../images/products/'.$file_name_small);
			$objImgDel = new Products();
			$objImgDel->delProductsImg($file_name_small);
			echo json_encode(array("res" => true));
		}
		else
		{
			echo json_encode(array("res" => false));
		}
	}
	else
	{
		include "../../class/Products.class.php";
		include "../../functions/redim_img.php";
		$file = $_FILES["file"]["name"];
		$filetype = $_FILES["file"]["type"];
		$filesize = $_FILES["file"]["size"];

		$origen="../../images/products/";
		$destino="../../images/products/";
		$temporal=tempnam("../../images/products/tmp/","../../images/products/tmp");
		date_default_timezone_set('America/Argentina/Buenos_Aires');
		$dateUpd = date("Y-m-d H:i:s");

		$extension = end(explode('.',$file)); // obtengo la extension
		$GUID = $_SESSION["GUID"];

		// random 4 digitos
		$random_digit=md5($file);
		$new_file_name_small=$random_digit."--".$GUID."-small.".$extension;
		$new_file_name_big=$random_digit."--".$GUID."-big.".$extension;

		// random 4 digitos
		//$random_digit=md5($file);
		//$new_file_name=$random_digit."--".$GUID.".".$extension;

		if(!is_dir("../../images/products/"))
			mkdir("../../images/products/", 0777);

		if($file && copy($_FILES["file"]["tmp_name"], $destino.$new_file_name_small))
		{
			$objImgUpl = new Products();
			$objImgUpl->instProductsImg($new_file_name_small,$GUID,1);
		}
		if($file && move_uploaded_file($_FILES["file"]["tmp_name"], $destino.$new_file_name_big))
		{
			$objImgUpl = new Products();
			$objImgUpl->instProductsImg($new_file_name_big,$GUID,2);
		}
	}
}