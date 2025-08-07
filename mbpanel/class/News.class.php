<?php
require_once "DB.class.php";

class News extends dbConexion {

	function getNews() {

		$this->getConexion();
		$sql  ="SELECT * FROM news ";
		$sql .="ORDER BY id_news DESC LIMIT 0,100";

		$result=$this->cnx->query($sql);
		return $result;
	}

	function getIdNews($idNews) {

		$this->getConexion();
		$sql  ="SELECT * FROM news ";
		$sql .="WHERE news.newsId_news='$idNews' ";

		$result=$this->cnx->query($sql);
		return $result;
	}

	function delIdNews($idNews) {

		$this->getConexion();
		$sql  ="DELETE FROM news ";
		$sql .="WHERE news.newsId_news='$idNews' ";
		//echo $sql;

		$this->cnx->query($sql);
	}

	function setUpdNews($idNews) {
		$this->getConexion();
		include "../../functions/formatDate.php";
		include "../../functions/limpiaPost.php";
		//$productId = filtrado($_POST["productId"]);
		$nameNews = filtrado($_POST["nameNews"]);
		$description = filtrado($_POST["description"]);
		$dateNews = $_POST["dateNews"];
		$dateDesdeNews = $_POST["dateDesdeNews"];
		$dateHastaNews = $_POST["dateHastaNews"];
		$separador = "/";

		date_default_timezone_set('America/Argentina/Buenos_Aires');
		$dateUpd = date("Y-m-d H:i:s");
		$separador = "/";
		$date = formatDateMySql($date,$separador);
		

		date_default_timezone_set('America/Argentina/Buenos_Aires');
		$dateUpd = date("Y-m-d H:i:s");
		$date = formatDateMySql($date,$separador);

		$sql = "UPDATE news SET ";
		$sql .="newsId_news='$nameNews',txt_news='$description',fecha_news='$dateNews',updNews_news='$dateUpd', ";
		$sql .="since_news='$dateDesdeNews',until_news='$dateHastaNews' ";
		$sql .="WHERE news.newsId_news='$idNews' ";
		//echo $sql;
		$this->cnx->query($sql);
	}

	function setNews() {
		$this->getConexion();
		include "../../functions/generateGuid.php";
		include "../../functions/formatDate.php";
		include "../../functions/limpiaPost.php";

		$GUID = getGUID();
		$nameNews = filtrado($_POST["nameNews"]);
		$description = filtrado($_POST["description"]);
		$dateNews = $_POST["dateNews"];
		$dateDesdeNews = $_POST["dateDesdeNews"];
		$dateHastaNews = $_POST["dateHastaNews"];
		$separador = "/";

		date_default_timezone_set('America/Argentina/Buenos_Aires');
		$dateUpd = date("Y-m-d H:i:s");
		$date = formatDateMySql($date,$separador);
		//$dateNews = formatDateMySql($dateNews,$separador);
		$dateDesde = formatDateMySql($dateDesdeNews,$separador);
		$dateHasta = formatDateMySql($dateHastaNews,$separador);

		$sql  ="INSERT INTO news VALUES ";
		$sql .="(0,'$GUID','$nameNews','$description','$dateNews','','1','$dateUpd','$dateDesdeNews','$dateHastaNews','1')";
	//echo $sql;
		$this->cnx->query($sql);
		return $GUID;
	}

	function getImgNews($idNews) {
		$this->getConexion();
		$sql  ="SELECT * FROM imgnews ";
		$sql .="WHERE imgnews.newsId_imgnews='$idNews' ";
		//echo $sql;
		$result=$this->cnx->query($sql);
		return $result;
	}

	function setNewsImg($guid) {
		$this->getConexion();
		//include "../../functions/formatDate.php";
		//include "../../functions/limpiaPost.php";
		include "../../functions/redim_img.php";

		$origen="../../images/news/";
		$destino="../../images/news/";
		$temporal=tempnam("../../images/news/tmp/","../../images/news/tmp");

		$Imagenes =count(isset($_FILES['imagenes']['name'])?$_FILES['imagenes']['name']:0);
		//echo "cantidad:".$Imagenes."<br>";
		$infoImagenesSubidas = array();
		for($i = 0; $i < $Imagenes; $i++) {
			$separador = "/";
			date_default_timezone_set('America/Argentina/Buenos_Aires');
			$dateUpd = date("Y-m-d H:i:s");
			$date = formatDateMySql($date,$separador);
			// El nombre y nombre temporal del archivo que vamos para adjuntar
			//$nombreArchivo=isset($_FILES['imagenes']['name'][$i])?$_FILES['imagenes']['name'][$i]:null;
			//$nombreTemporal=isset($_FILES['imagenes']['tmp_name'][$i])?$_FILES['imagenes']['tmp_name'][$i]:null;
			$nombreTemporal=$_FILES['imagenes']['tmp_name'][$i];

			@$extension = end(explode('.',$_FILES['imagenes']['name'][$i])); // obtengo la extension

			// random 4 digitos
			$random_digit=md5($_FILES['imagenes']['name'][$i]);
			$new_file_name_small=$random_digit."--".$guid."-small.".$extension;
			$new_file_name_big=$random_digit."--".$guid."-big.".$extension;

			// guardamos la imagen CHICA
			$origenImg=$origen.$_FILES['imagenes']['name'][$i];
			$destinoImg=$destino.$new_file_name_small;
			$destinoImgBig=$destino.$new_file_name_big;
			
			copy($nombreTemporal,$destinoImg);
			move_uploaded_file($nombreTemporal,$destinoImgBig);

			$sql  ="INSERT INTO imgnews VALUES ";
			$sql .="(0,'$new_file_name_small','$guid','1','$dateUpd','1')";
			$this->cnx->query($sql);

			// REDIMENSIONAMOS
			redimensionar_jpeg($destinoImgBig, 800, 500, 80);
			redimensionar_jpeg($destinoImg, 300, 100, 80);

			$sql  ="INSERT INTO imgnews VALUES ";
			$sql .="(0,'$new_file_name_big','$guid','2','$dateUpd','1')";
			$this->cnx->query($sql);
		}
	}

	function instNewsImg($new_file_name,$GUID,$type) {
		try {
			$this->getConexion();
			date_default_timezone_set('America/Argentina/Buenos_Aires');
			$dateUpd = date("Y-m-d H:i:s");
			$sql  = "INSERT INTO imgnews VALUES ";
			$sql .= "(0,'$new_file_name','$GUID','$type','$dateUpd','1')";
			$this->cnx->query($sql);
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	function delNewsImg($file_name) {
		try {
			$this->getConexion();
			$sql  = "DELETE FROM imgnews ";
			$sql .= "WHERE imgnews.name_imgnews='$file_name'";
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

		if(file_exists('../../images/news/'.$nameImgSmall))
		{
			unlink('../../images/news/'.$nameImgSmall);
		}
		else
		{
			echo "NO SE BORRO SMALL";
		}
		if(file_exists('../../images/news/'.$nameImgBig))
		{
			unlink('../../images/news/'.$nameImgBig);
		}
		else
		{
			echo "NO SE BORRO BIG";
		}

		// ELIMINO IMAGEN CHICA DE BD
		$sql  ="DELETE FROM imgnews ";
		$sql .="WHERE id_imgnews='$idImg' ";
		$this->cnx->query($sql);
		// ELIMINO IMAGEN GRANDE DE BD
		$sql  ="DELETE FROM imgnews ";
		$sql .="WHERE name_imgnews='$nameImgBig' ";
		$this->cnx->query($sql);
	}

	function delFullProductImg($filename) {
		$this->getConexion();

		if(file_exists('../../images/news/'.$filename))
		{
			unlink('../../images/news/'.$filename);
		}
		else
		{
			echo "NO SE BORRO";
		}
	
		// ELIMINO IMAGEN DE BD
		$sql  ="DELETE FROM imgnews ";
		$sql .="WHERE name_imgnews='$filename' ";
		$this->cnx->query($sql);
	}
}
?>