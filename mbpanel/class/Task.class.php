<?php
require_once "DB.class.php";

class Task extends dbConexion {

	function getTask($search,$state,$page) {

		$this->getConexion();

		if ($state=="undefined") {
			$state="";
		}

		if ($page=="undefined") {
			$page="";
		}

		if ($search=="undefined") {
			$search="";
		}

		if (!empty($search) AND empty($state)) {
			$sql  ="SELECT * FROM task ";
			$sql .="WHERE task.title_task LIKE '%$search%' ";
		}
		if (empty($search) AND !empty($state)) {
			$sql  ="SELECT * FROM task ";
			$sql .="WHERE task.state_task='$state' ";
		}
		if (!empty($search) AND !empty($state)) {
			$sql  ="SELECT * FROM task ";
			$sql .="WHERE task.state_task='$task' AND ";
			$sql .="(task.title_task LIKE '%$search%') ";
		}
		if (empty($search) AND empty($state)) {
			$sql  ="SELECT * FROM task ";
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

		$sql .=" ORDER BY date_task DESC,id_task DESC LIMIT $limiteInf,$regsPorPagina";

		$result=$this->cnx->query($sql);
		return $result;
	}

	function getIdTask($idTask) {

		$this->getConexion();
		$sql  ="SELECT * FROM task ";
		$sql .="WHERE task.guid_task='$idTask' ";

		$result=$this->cnx->query($sql);
		return $result;
	}

	function delIdTask($idTask) {

		$this->getConexion();
		$sql  ="DELETE FROM task ";
		$sql .="WHERE task.guid_task='$idTask' ";
		//echo $sql;

		$this->cnx->query($sql);
	}

	function setUpdTask($idTask) {
		$this->getConexion();
		include "../../functions/formatDate.php";
		include "../../functions/limpiaPost.php";
		//$productId = filtrado($_POST["productId"]);
		$name = filtrado($_POST["name"]);
		$description = $_POST["description"];
		$dateTask = $_POST["dateTask"];
		$state = $_POST["state"];
		$separador = "/";

		date_default_timezone_set('America/Argentina/Buenos_Aires');
		$dateUpd = date("Y-m-d H:i:s");
		$date = formatDateMySql($date,$separador);

		$sql = "UPDATE task SET ";
		$sql .="title_task='$name',text_task='$description',date_task='$dateTask',state_task='$state',lastUpdate_task='$dateUpd' ";
		$sql .="WHERE task.guid_task='$idTask' ";
		
		$this->cnx->query($sql);
	}

	function setTask() {
		$this->getConexion();
		include "../../functions/generateGuid.php";
		include "../../functions/formatDate.php";
		include "../../functions/limpiaPost.php";

		$GUID = getGUID();
		$name = filtrado($_POST["name"]);
		$description = $_POST["description"];
		$dateTask = $_POST["dateTask"];
		$separador = "/";

		date_default_timezone_set('America/Argentina/Buenos_Aires');
		$dateUpd = date("Y-m-d H:i:s");
		$date = formatDateMySql($date,$separador);

		$sql  ="INSERT INTO task VALUES ";
		$sql .="(0,'$GUID','$name','$description','$dateTask','$dateUpd','1')";
		$this->cnx->query($sql);
		return $GUID;
	}
}
?>