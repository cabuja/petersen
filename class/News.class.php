<?php
require_once "DB.class.php";

class News extends dbConexion {

	function getLastNews() {
		$this->getConexion();
		$sql  ="SELECT news.* FROM news ";
		$sql .="ORDER BY id_news DESC LIMIT 10";

		$result=$this->cnx->query($sql);
		return $result;
	}

	function getNews() {
		$this->getConexion();
		$sql  ="SELECT news.* FROM news ";
		$sql .="ORDER BY id_news DESC ";

		$result=$this->cnx->query($sql);
		return $result;
	}

	function getDetNews($idNews) {
		$this->getConexion();
		$sql  ="SELECT news.* FROM news ";
		$sql .="WHERE news.id_news='$idNews' ";
		$sql .="ORDER BY id_news DESC ";

		$result=$this->cnx->query($sql);
		return $result;
	}

	function getDetGuidNews($guid_news) {
		$this->getConexion();
		$sql  ="SELECT news.* FROM news ";
		$sql .="WHERE news.newsId_news='$guid_news' ";
		$sql .="ORDER BY id_news DESC ";

		$result=$this->cnx->query($sql);
		return $result;
	}

	function getImgNews($guidNews) {
		$this->getConexion();
		$sql  ="SELECT imgnews.* FROM imgnews ";
		$sql .="WHERE imgnews.newsId_imgnews='$guidNews' ";

		$result=$this->cnx->query($sql);
		return $result;
	}

	function setNews($title,$descr,$date) {
		$this->getConexion();
		include "../../functions/generateGuid.php";
		include "../../functions/formatDate.php";
		$GUID = getGUID();

		date_default_timezone_set('America/Argentina/Buenos_Aires');
		$dateUpd = date("Y-m-d H:i:s");
		$date = formatDateMySql($date,$separador);

		$sql  ="INSERT INTO news VALUES ";
		$sql .="(0,'$GUID','$descr','$title','$date','$dateUpd','1') ";
		$this->cnx->query($sql);
		return $GUID;
	}

	function setEditNews($idNews,$date,$title,$descr) {
		$this->getConexion();
		include "../../functions/formatDate.php";
		$separador = "/";
		$date = formatDateMySql($date,$separador);

		$sql  ="UPDATE news SET ";
		$sql .="txt_news='$descr',title_news='$title',date_news='$date' ";
		$sql .="WHERE id_news='$idNews' ";
		$this->cnx->query($sql);
	}

	function setDelNews($idNews) {
		$this->getConexion();

		$sql  ="DELETE FROM news ";
		$sql .="WHERE guid_news='$idNews' ";
		$this->cnx->query($sql);
	}

	function setEditImg($idImg,$name) {
		$this->getConexion();

		if(file_exists('./uploads/'.$name))
		{
			unlink('./uploads/'.$name);
		}

		$sql  ="DELETE FROM img_uploads ";
		$sql .="WHERE id_uploads='$idImg' ";
		$this->cnx->query($sql);
	}

	function getPagesNews() {
		$this->getConexion();
		$sql  ="SELECT news.* FROM news ";

		$resultado=$this->cnx->query($sql);
		$rowCount=$resultado->rowCount();
		$this->row = $rowCount;

		//$sql .="ORDER BY id_news DESC ";

		// PAGINACION ===================================
			//$rs = mysql_query($_pagi_sql ) or die ("Error en la consulta!");
		$cantRegs=$resultado->rowCount();
		$regsPorPagina=3;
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
		$_pagi_cuantos = 3; // CANTIDAD DE IMAGENES A MOSTRAR POR PAGINA
		//===============================================

		if (!empty($cat)) {
			$sql .= " ORDER BY id_news DESC LIMIT $limiteInf,$regsPorPagina";
		}
		else
		{
			$sql .= " ORDER BY id_news DESC LIMIT $limiteInf,$regsPorPagina";
		}

		$resultado=$this->cnx->query($sql);
		return $resultado;
	}
}
?>