<?php
	require_once "DB.class.php";

class Slide extends dbConexion {

	public function getSlide() {
		try {

			$this->getConexion();
			$sql  ="SELECT * FROM portada ORDER BY pos_portada ";

			$resultado=$this->cnx->query($sql);
			return $resultado;
		}
			catch (PDOException $e){
				echo "Conexion Error: " . $e->getMessage();
		}
	}
}
?>