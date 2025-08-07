<?php
require_once "DB.class.php";
	
	class Descargas extends dbConexion {

		public $title;
		public $file;

		public function getDescargas() {

			try {
				$this->getConexion();

				$sql  ="SELECT * FROM download ";
				$sql .="INNER JOIN filedownload ON download.downloadId_download=filedownload.newsId_filedownload ";
				$sql .="ORDER BY name_filedownload";
				
				$resultado=$this->cnx->query($sql);
				return $resultado;
			}
				catch (PDOException $e){
					echo "Conexion Error: " . $e->getMessage();
			}

		}

	}

?>