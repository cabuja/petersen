<?php
	require_once "DB.class.php";

class Products extends dbConexion {

	public function getProduct($cat) {
		try {

			$this->getConexion();

			if (!empty($cat)) {
				$sql = "SELECT articulos.*,categories.* FROM articulos ";
				$sql .="INNER JOIN cat_products ON articulos.productId_articulo=cat_products.productId_catproducts ";
				$sql .="INNER JOIN categories ON cat_products.productCategoryId_catproducts=categories.categoriesId_categories ";
				$sql .= "WHERE categories.categoriesId_categories='$cat' AND estado_articulo='1' ";
			}
			else
			{
				$sql = "SELECT articulos.*,categories.* FROM articulos ";
				$sql .="INNER JOIN cat_products ON articulos.productId_articulo=cat_products.productId_catproducts ";
				$sql .="INNER JOIN categories ON cat_products.productCategoryId_catproducts=categories.categoriesId_categories ";
				$sql .= "WHERE estado_articulo='1' ";
			}

			$resultado=$this->cnx->query($sql);
			$rowCount=$resultado->rowCount();
			$this->row = $rowCount;

			// PAGINACION ===================================
			//$rs = mysql_query($_pagi_sql ) or die ("Error en la consulta!");
			$cantRegs=$resultado->rowCount();
			$regsPorPagina=15;
			$this->regsPorPagina = $regsPorPagina;
			$this->cantPaginas=ceil($cantRegs / $regsPorPagina);// ceil=redondea para arriba

			if (!isset($_GET["pagina"]) )
			{
				$this->paginaActual = 1;
			} 
			else 
			{
				$this->paginaActual = $_GET["pagina"];  
			}
			$limiteInf=($this->paginaActual - 1) * $regsPorPagina; // calcula cantidad de registros por pagina
			// XXXXXXXXXXX
			$_pagi_cuantos = 15; // CANTIDAD DE IMAGENES A MOSTRAR POR PAGINA
			//===============================================

			if (!empty($cat)) {
				$sql .= " ORDER BY title_articulo LIMIT $limiteInf,$regsPorPagina";
			}
			else
			{
				$sql .= " ORDER BY title_articulo LIMIT $limiteInf,$regsPorPagina";
			}

			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();
		}
	}

	public function getProductHome() {
		try {

			$this->getConexion();
			$sql = "SELECT articulos.*,categories.* FROM articulos ";
			$sql .="INNER JOIN cat_products ON articulos.productId_articulo=cat_products.productId_catproducts ";
			$sql .="INNER JOIN categories ON cat_products.productCategoryId_catproducts=categories.categoriesId_categories ";
			$sql .= " ORDER BY rand() LIMIT 10";
			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();
		}
	}

	public function getLastProducts() {
		try {
			$this->getConexion();
			$sql = "SELECT articulos.*,categories.* FROM articulos ";
			$sql .="INNER JOIN cat_products ON articulos.productId_articulo=cat_products.productId_catproducts ";
			$sql .="INNER JOIN categories ON cat_products.productCategoryId_catproducts=categories.categoriesId_categories ";
			$sql .="ORDER BY lastupdate_articulo DESC";
			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
			echo "Conexion Error: " . $e->getMessage();
		}
	}

	public function getRelProducts($categoriesId,$productId) {
		try {
			$this->getConexion();
			$sql = "SELECT articulos.*,categories.* FROM articulos ";
			$sql .="INNER JOIN cat_products ON articulos.productId_articulo=cat_products.productId_catproducts ";
			$sql .="INNER JOIN categories ON cat_products.productCategoryId_catproducts=categories.categoriesId_categories ";
			$sql .="WHERE cat_products.productCategoryId_catproducts='$categoriesId' ";
			$sql .="AND cat_products.productId_catproducts!='$productId' ";
			$sql .="ORDER BY rand() LIMIT 6";
			
			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
			echo "Conexion Error: " . $e->getMessage();
		}
	}

	public function getLastIdProducts($productId) {
		try {
			$this->getConexion();
			$sql = "SELECT articulos.*,categories.* FROM articulos ";
			$sql .="INNER JOIN cat_products ON articulos.productId_articulo=cat_products.productId_catproducts ";
			$sql .="INNER JOIN categories ON cat_products.productCategoryId_catproducts=categories.categoriesId_categories ";
			$sql .="WHERE articulos.productId_articulo='$productId' ";
			$sql .="ORDER BY lastupdate_articulo DESC";
			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
			echo "Conexion Error: " . $e->getMessage();
		}
	}

	public function getLastImgProducts($productId) {
		try {
			$this->getConexion();
			$sql = "SELECT * FROM imgproducts ";
			$sql .="WHERE productId_imgproducts='$productId' ";
			$sql .="ORDER BY id_imgproducts DESC";
			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
			echo "Conexion Error: " . $e->getMessage();
		}
	}

	public function getImages($id) {
		try {

			$this->getConexion();

			$sql  = "SELECT DISTINCT name_imgproducts FROM imgproducts ";
			$sql .= "WHERE productId_imgproducts='$id' ";
			$sql .= "ORDER BY id_imgproducts DESC";

			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();
		}
	}
}
?>