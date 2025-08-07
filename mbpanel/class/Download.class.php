<?php
require_once "DB.class.php";

class Download extends dbConexion {

	function getDownload() {

		$this->getConexion();
		$sql  ="SELECT * FROM download ";
		$sql .="ORDER BY name_download LIMIT 0,100";

		$result=$this->cnx->query($sql);
		return $result;
	}

	function getIdDownload($id) {

		$this->getConexion();
		$sql  ="SELECT * FROM download ";
		$sql .="WHERE download.downloadId_download='$id' ";

		$result=$this->cnx->query($sql);
		return $result;
	}

	function delIdDownload($id) {

		$this->getConexion();
		$sql  ="DELETE FROM download ";
		$sql .="WHERE download.downloadId_download='$id' ";
		//echo $sql;

		$this->cnx->query($sql);
	}

	function setUpdDownload($id) {
		$this->getConexion();
		include "../../functions/formatDate.php";
		include "../../functions/limpiaPost.php";
		//$productId = filtrado($_POST["productId"]);
		$nameNews = filtrado($_POST["nameNews"]);
		$description = filtrado($_POST["description"]);
		$date = $_POST["date"];
		$separador = "/";

		date_default_timezone_set('America/Argentina/Buenos_Aires');
		$dateUpd = date("Y-m-d H:i:s");
		//$date = formatDateMySql($date,$separador);

		$sql = "UPDATE download SET ";
		$sql .="name_download='$nameNews',date_download='$date',txt_download='$description' ";
		$sql .="WHERE download.downloadId_download='$id' ";
		$this->cnx->query($sql);
	}

	function setDownload() {
		$this->getConexion();
		include "../../functions/generateGuid.php";
		include "../../functions/formatDate.php";
		include "../../functions/limpiaPost.php";

		$GUID = getGUID();
		$nameNews = filtrado($_POST["nameNews"]);
		$description = filtrado($_POST["description"]);
		$nameNews=htmlentities($nameNews);
		$description=html_entity_decode($description);
		$dateDownload = $_POST["date"];
		$separador = "/";

		date_default_timezone_set('America/Argentina/Buenos_Aires');
		$dateUpd = date("Y-m-d H:i:s");
		$date = formatDateMySql($date,$separador);

		$sql  ="INSERT INTO download VALUES ";
		$sql .="(0,'$GUID','$nameNews','$description','$dateDownload','1')";
		$this->cnx->query($sql);
		return $GUID;
	}

	function getfileDownload($id) {
		$this->getConexion();
		$sql  ="SELECT * FROM filedownload ";
		$sql .="WHERE filedownload.newsId_filedownload='$id' ";
		//echo $sql;
		$result=$this->cnx->query($sql);
		return $result;
	}

	function setDownloadFile($guid) {
		$this->getConexion();
		// FILE
		include "../../functions/redim_img.php";
		$origen="../../images/download/";
		$destino="../../images/download/";
		$temporal=tempnam("../../images/download/tmp/","../../images/download/tmp");

		//$Imagenes =count(isset($_FILES['imagenes']['name'])?$_FILES['imagenes']['name']:0);
		//for($i = 0; $i < $Imagenes; $i++) {
		$separador = "/";
		date_default_timezone_set('America/Argentina/Buenos_Aires');
		$dateUpd = date("Y-m-d H:i:s");
		$date = formatDateMySql($date,$separador);
		// El nombre y nombre temporal del archivo que vamos para adjuntar
		//$nombreArchivo=isset($_FILES['imagenes']['name'][$i])?$_FILES['imagenes']['name'][$i]:null;
		//$nombreTemporal=isset($_FILES['imagenes']['tmp_name'][$i])?$_FILES['imagenes']['tmp_name'][$i]:null;
		$nombreTemporal=$_FILES['imagenes']['tmp_name'];

		@$extension = end(explode('.',$_FILES['imagenes']['name'])); // obtengo la extension

		// random 4 digitos
		$random_digit=md5($_FILES['imagenes']['name']);
		$new_file_name_small=$random_digit."--".$guid."-file.".$extension;

		// guardamos la imagen CHICA
		$origenImg=$origen.$_FILES['imagenes']['name'];
		$destinoImg=$destino.$new_file_name_small;
		
		copy($nombreTemporal,$destinoImg);

		// PORTADA
	    if (isset($_FILES["portada"])) {
	    	$origenCover="../../images/download/cover/";
			$destinoCover="../../images/download/cover/";
			$temporalCover=tempnam("../../images/download/cover/tmp/","../../images/download/cover/tmp");

			$nombreTemporalCover=$_FILES['portada']['tmp_name'];

			@$extensionCover = end(explode('.',$_FILES['portada']['name'])); // obtengo la extension

			// random 4 digitos
			$random_digitCover=md5($_FILES['portada']['name']);
			$new_file_name_small_cover=$random_digitCover."--".$guid."-cover.".$extensionCover;

			// guardamos la imagen CHICA
			$origenCoverImg=$origenCover.$_FILES['portada']['name'];
			$destinoCoverImg=$destinoCover.$new_file_name_small_cover;
			
			copy($nombreTemporalCover,$destinoCoverImg);

			// REDIMENSIONAMOS PORTADA
			redimensionar_jpeg($destinoCoverImg, 800, 500, 80);
		}

		$sql  ="INSERT INTO filedownload VALUES ";
		$sql .="(0,'$new_file_name_small','$new_file_name_small_cover','$guid','1','$dateUpd','1')";
		$this->cnx->query($sql);
	}

	function instDownloadFile($new_file_name,$GUID,$type) {
		try {
			$this->getConexion();
			date_default_timezone_set('America/Argentina/Buenos_Aires');
			$dateUpd = date("Y-m-d H:i:s");
			$sql  = "INSERT INTO download VALUES ";
			$sql .= "(0,'$new_file_name','$GUID','$type','$dateUpd','1')";
			$this->cnx->query($sql);
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	function delDownloadFile($file_name) {
		try {
			$this->getConexion();
			$sql  = "DELETE FROM download ";
			$sql .= "WHERE download.name_download='$file_name'";
			$this->cnx->query($sql);
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	public function setProductCategories($guid) {
		try {
			$this->getConexion();

			$categoria =$_POST["categoria"];
			$countCategories = count($categories);

			if (!empty($categoria)) {
				foreach($categoria as $i=>$categoriesId) {
					$sql  = "INSERT INTO cat_products VALUES ";
					$sql .= "(0,'$guid','$categoriesId','1')";
					$this->cnx->query($sql);
				}
			}
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	public function delProductCategories($productId) {
		try {
			$this->getConexion();
			$sql  = "DELETE FROM cat_products ";
			$sql .= "WHERE cat_products.productId_catproducts='$productId' ";
			$this->cnx->query($sql);
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	function setEditImg($idImg,$nameImgSmall) {
		$this->getConexion();
		$nameImgBig = str_replace("small", "big", $nameImgSmall);

		if(file_exists('../../images/products/'.$nameImgSmall))
		{
			unlink('../../images/products/'.$nameImgSmall);
		}
		else
		{
			echo "NO SE BORRO SMALL";
		}
		if(file_exists('../../images/products/'.$nameImgBig))
		{
			unlink('../../images/products/'.$nameImgBig);
		}
		else
		{
			echo "NO SE BORRO BIG";
		}

		// ELIMINO IMAGEN CHICA DE BD
		$sql  ="DELETE FROM imgproducts ";
		$sql .="WHERE id_imgproducts='$idImg' ";
		$this->cnx->query($sql);
		// ELIMINO IMAGEN GRANDE DE BD
		$sql  ="DELETE FROM imgproducts ";
		$sql .="WHERE name_imgproducts='$nameImgBig' ";
		$this->cnx->query($sql);
	}

	function delFullFile($filename) {
		$this->getConexion();

		if(file_exists('../../images/download/'.$filename))
		{
			unlink('../../images/download/'.$filename);
		}
		else
		{
			echo "NO SE BORRO";
		}
	
		// ELIMINO IMAGEN DE BD
		$sql  ="DELETE FROM name_filedownload ";
		$sql .="WHERE name_filedownload='$filename' ";
		$this->cnx->query($sql);
	}
}
?>