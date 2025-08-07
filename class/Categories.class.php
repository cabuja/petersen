<?php
require_once "DB.class.php";

class Categories extends dbConexion {

	public function getFirstCategories() {
		try {

			$this->getConexion();
			$sql  ="SELECT * FROM categories ";
			$sql .="WHERE parentId_categories='0' ";
			$sql .="ORDER BY name_categories ";
	
			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();
		}
	}

	public function getIdCategories($cat) {
		try {

			$this->getConexion();
			$sql = "SELECT * FROM categories WHERE categoriesId_categories='$cat' ";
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
}
?>