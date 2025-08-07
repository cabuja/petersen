<?php
require_once "DB.class.php";
class Categories extends dbConexion {

	public function getAllCategories() {
		try {
			$this->getConexion();
			$sql = "SELECT * FROM categories ORDER BY name_categories";
			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	public function getCategories($padre) {
		try {
			$this->getConexion();
			$sql = "SELECT * FROM categories WHERE parentId_categories='$padre' ORDER BY name_categories";
			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	public function getIdCategories($id) {
		try {
			$this->getConexion();
			$sql = "SELECT * FROM categories WHERE id_categories='$id' ORDER BY name_categories";
			//echo $sql;
			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	public function getCategoryIdCategories($id) {
		try {
			$this->getConexion();
			$sql = "SELECT * FROM categories WHERE categoriesId_categories='$id' ORDER BY name_categories";
			//echo $sql;
			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	public function getCategoriesFull() {
		try {
			$this->getConexion();
			$sql = "SELECT * FROM categories";
			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	public function getSubCategories($id) {
		try {
			$this->getConexion();
			$sql = "SELECT * FROM categories WHERE parentId_categories='$id' ORDER BY name_categories";
			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	public function setUpdCategories($id,$updateCat) {
		try {
			$this->getConexion();
			$sql = "UPDATE categories SET name_categories='$updateCat' WHERE id_categories='$id'";
			$this->cnx->query($sql);
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	public function setAddCategories($id,$categoria) {
		try {
			$this->getConexion();
			include "../../functions/generateGuid.php";
			$GUID = getGUID();
			$sql  = "INSERT INTO categories VALUES ";
			$sql .= "(0,'$categoria','$GUID','$id','1')";
			$this->cnx->query($sql);
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	public function setAddFirstCategories($categoria) {
		try {
			$this->getConexion();
			include "../../functions/generateGuid.php";
			$GUID = getGUID();
			$sql  = "INSERT INTO categories VALUES ";
			$sql .= "(0,'$categoria','$GUID','0','1')";
			$this->cnx->query($sql);
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	public function setDelCategories($id) {
		try {
			$this->getConexion();
			$sql = "DELETE FROM categories WHERE id_categories='$id'";
			$this->cnx->query($sql);
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}

	public function getProdIdCategories() {
		try {
			$this->getConexion();
			$id=$_GET["idProduct"];
			$sql = "SELECT * FROM cat_products WHERE productId_catproducts='$id' ORDER BY id_catproducts";
			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();

		}
	}
}
?>