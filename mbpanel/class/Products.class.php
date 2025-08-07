<?php
require_once "DB.class.php";

class Products extends dbConexion {

	function getProducts($search,$cat,$page) {
		$this->getConexion();
		if ($cat=="undefined") {
			$cat="";
		}

		if ($page=="undefined") {
			$page="";
		}

		if ($search=="undefined") {
			$search="";
		}

		if (!empty($search) AND empty($cat)) {
			$sql  ="SELECT * FROM articulos ";
			$sql .="WHERE articulos.cod_articulo LIKE '%$search%' ";
			$sql .="OR articulos.title_articulo LIKE '%$search%' ";
		}
		if (empty($search) AND !empty($cat)) {
			$sql  ="SELECT * FROM articulos ";
			$sql .="INNER JOIN cat_products ON articulos.productId_articulo=cat_products.productId_catproducts ";
			$sql .="WHERE cat_products.productCategoryId_catproducts='$cat' ";
			//$sql .="GROUP BY cat_products.productCategoryId_catproducts ";
		}
		if (!empty($search) AND !empty($cat)) {
			$sql  ="SELECT * FROM articulos ";
			$sql .="INNER JOIN cat_products ON articulos.productId_articulo=cat_products.productId_catproducts ";
			$sql .="WHERE cat_products.productId_catproducts='$cat' AND ";
			$sql .="(articulos.cod_articulo LIKE '%$search%' ";
			$sql .="OR articulos.title_articulo LIKE '%$search%') ";
			//$sql .="GROUP BY cat_products.productCategoryId_catproducts ";
		}
		if (empty($search) AND empty($cat)) {
			$sql  ="SELECT * FROM articulos ";
		}
		// PAGINACION ===================================
		$resultado=$this->cnx->query($sql);
		$rowCount=$resultado->rowCount();
		$this->row = $rowCount;
		$cantRegs=$resultado->rowCount();
		$regsPorPagina=50;
		$this->regsPorPagina = $regsPorPagina;
		$this->cantPaginas=ceil($cantRegs / $regsPorPagina);// ceil=redondea para arriba

		if (empty($page) OR $page=="undefined")
		{
			$this->paginaActual = 1;
		} 
		else 
		{
			$this->paginaActual = $page;  
		}

		$limiteInf=($this->paginaActual - 1) * $regsPorPagina; // calcula cantidad de registros por pagina
		// XXXXXXXXXXX
		$_pagi_cuantos = 55; // CANTIDAD DE IMAGENES A MOSTRAR POR PAGINA
		//===============================================

		$sql .=" ORDER BY title_articulo LIMIT $limiteInf,$regsPorPagina";

		$result=$this->cnx->query($sql);
		return $result;
	}

	function getIdProducts($idProduct) {

		$this->getConexion();
		$sql  ="SELECT * FROM articulos ";
		$sql .="WHERE articulos.productId_articulo='$idProduct' ";

		$result=$this->cnx->query($sql);
		return $result;
	}

	function delIdProducts($idProduct) {

		$this->getConexion();
		$sql  ="DELETE FROM articulos ";
		$sql .="WHERE articulos.productId_articulo='$idProduct' ";
		//echo $sql;

		$this->cnx->query($sql);
	}

	function setUpdProducts($productId) {
		$this->getConexion();
		include "../../functions/formatDate.php";
		include "../../functions/limpiaPost.php";
		//$productId = filtrado($_POST["productId"]);
		$codigo = filtrado($_POST["codigo"]);
		$codbarra = filtrado($_POST["codbarra"]);
		$nameProducts = filtrado($_POST["nameProducts"]);
		$description = filtrado($_POST["description"]);
		$moneda = filtrado($_POST["moneda"]);
		$precio = filtrado($_POST["precio"]);
		$stock = filtrado($_POST["stock"]);
		$stockpc = filtrado($_POST["stockpc"]);
		$stockpv = filtrado($_POST["stockpv"]);
		$separador = "/";

		date_default_timezone_set('America/Argentina/Buenos_Aires');
		$dateUpd = date("Y-m-d H:i:s");
		$date = formatDateMySql($date,$separador);

		$sql = "UPDATE articulos SET ";
		$sql .="title_articulo='$nameProducts',desc_articulo='$description',cod_articulo='$codigo',codBarra_articulo='$codbarra', ";
		$sql .="stock_articulo='$stock',prePurchase_articulo='$stockpc',preSale_articulo='$stockpv',precio_articulo='$precio', ";
		$sql .="moneda_articulo='$moneda',lastupdate_articulo='$dateUpd' ";
		$sql .="WHERE articulos.productId_articulo='$productId' ";
		//echo $sql;
		$this->cnx->query($sql);
	}

	function setProducts() {
		$this->getConexion();
		include "../../functions/generateGuid.php";
		include "../../functions/formatDate.php";
		include "../../functions/limpiaPost.php";

		$GUID = getGUID();
		$codigo = filtrado($_POST["codigo"]);
		$codbarra = filtrado($_POST["codbarra"]);
		$nameProducts = filtrado($_POST["nameProducts"]);
		$description = filtrado($_POST["description"]);
		$moneda = filtrado($_POST["moneda"]);
		$precio = filtrado($_POST["precio"]);
		$stock = filtrado($_POST["stock"]);
		$stockpc = filtrado($_POST["stockpc"]);
		$stockpv = filtrado($_POST["stockpv"]);
		$separador = "/";

		date_default_timezone_set('America/Argentina/Buenos_Aires');
		$dateUpd = date("Y-m-d H:i:s");
		$date = formatDateMySql($date,$separador);

		$sql  ="INSERT INTO articulos VALUES ";
		$sql .="(0,'$GUID','$nameProducts','$description','$codigo','$codbarra','$stock','$stockpc','$stockpv' ,'$precio',
		'1','','','','','','','','','$moneda','$dateUpd','')";
		$this->cnx->query($sql);
		return $GUID;
	}

	function getImgProducts($idProduct) {
		$this->getConexion();
		$sql  ="SELECT * FROM imgproducts ";
		$sql .="WHERE imgproducts.productId_imgproducts='$idProduct' ";
		//echo $sql;
		$result=$this->cnx->query($sql);
		return $result;
	}

	function setProductsImg($guid) {
		$this->getConexion();
		//include "../../functions/formatDate.php";
		//include "../../functions/limpiaPost.php";
		include "../../functions/redim_img.php";

		$origen="../../images/products/";
		$destino="../../images/products/";
		$temporal=tempnam("../../images/products/tmp/","../../images/products/tmp");

		$Imagenes =count(isset($_FILES['imagenes']['name'])?$_FILES['imagenes']['name']:0);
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

			$sql  ="INSERT INTO imgproducts VALUES ";
			$sql .="(0,'$new_file_name_small','$guid','2','$dateUpd','1')";
			$this->cnx->query($sql);

			// REDIMENSIONAMOS
			redimensionar_jpeg($destinoImgBig, 800, 500, 80);
			redimensionar_jpeg($destinoImg, 300, 100, 80);

			$sql  ="INSERT INTO imgproducts VALUES ";
			$sql .="(0,'$new_file_name_big','$guid','2','$dateUpd','1')";
			$this->cnx->query($sql);
		}
	}

	function instProductsImg($new_file_name,$GUID,$type) {
		try {
			$this->getConexion();
			date_default_timezone_set('America/Argentina/Buenos_Aires');
			$dateUpd = date("Y-m-d H:i:s");
			$sql  = "INSERT INTO imgproducts VALUES ";
			$sql .= "(0,'$new_file_name','$GUID','$type','$dateUpd','1')";
			$this->cnx->query($sql);
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	function delProductsImg($file_name) {
		try {
			$this->getConexion();
			$sql  = "DELETE FROM imgproducts ";
			$sql .= "WHERE imgproducts.name_imgproducts='$file_name'";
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

	function delFullProductImg($filename) {
		$this->getConexion();

		if(file_exists('../../images/products/'.$filename))
		{
			unlink('../../images/products/'.$filename);
		}
		else
		{
			//echo "NO SE BORRO";
		}
	
		// ELIMINO IMAGEN DE BD
		$sql  ="DELETE FROM imgproducts ";
		$sql .="WHERE name_imgproducts='$filename' ";
		$this->cnx->query($sql);
	}
}
?>