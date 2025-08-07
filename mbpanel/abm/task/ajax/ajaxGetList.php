<?php
if (!empty($_GET["search"])) {
	$search=$_GET["search"];
}
if (!empty($_GET["page"]) AND $_GET["page"]!="undefined") {
	$page=$_GET["page"];
}
if (!empty($_GET["state"]) AND $_GET["state"]!="undefined") {
	$cat=$_GET["state"];
	echo "
	<div class=\"nameFilter\">
		<p><i class=\"fa fa-angle-right\" aria-hidden=\"true\"></i> </p>
	</div>";
}
echo "<br>";
echo "<i class='fa fa-circle' aria-hidden='true' style='color:#FF1744;'></i> <span style='color:#666; font-size:14px; font-weight:300;'>Tarea a desarrollar</span>&nbsp;&nbsp;";

echo "<i class='fa fa-circle' aria-hidden='true' style='color:#CDDC39;'></i> <span style='color:#666; font-size:14px; font-weight:300;'>Tarea en proceso</span>&nbsp;&nbsp;";

echo "<i class='fa fa-circle' aria-hidden='true' style='color:#039BE5;'></i> <span style='color:#666; font-size:14px; font-weight:300;'>Tarea finalizada</span>";
	
echo "<div class='contenedor'>";
echo "
<div class='filaPar' id='headerList'>
	<div class='columna headColumn'>Fecha</div>
	<div class='columna headColumn'>Titulo</div>
	<div class='columna headColumn'>Descripcion</div>
	<div class='columna headColumn'>Estado</div>
	<div class='columna headColumn'>Ult.Actualizaci&oacute;n</div>
	<div class='columna headColumn'></div>
	<div class='columna headColumn'></div>
</div>";
include "../../../class/Task.class.php";
include "../../../functions/formatDate.php";
$obj = new Task();
$result = $obj->getTask($search,$state,$page);

$paginaActual = $obj->paginaActual;
$cantPaginas = $obj->cantPaginas;
$regsPorPagina = $obj->regsPorPagina;

$CantRow = $obj->row; 

while ($row = $result->fetchObject()) {
	$separador="-";
	$id_task = $row->id_task;
	$guid_task = $row->guid_task;
	$title_task = $row->title_task;
	$text_task = $row->text_task;
	$date_task = $row->date_task;
	$date_task = formatDateUser($row->date_task,$separador);
	$lastUpdate_task = $row->lastUpdate_task;
	$state_task = $row->state_task;                               

	if ($state_task==1) {
		$state="<i class='fa fa-circle' aria-hidden='true' style='color:#FF1744;'></i>";
	}
	if ($state_task==2) {
		$state="<i class='fa fa-circle' aria-hidden='true' style='color:#CDDC39;'></i>";
	}
	if ($state_task==3) {
		$state="<i class='fa fa-circle' aria-hidden='true' style='color:#039BE5;'></i>";
	}

	$cont_registro++;                                
	if ($cont_registro%2 == 0){  
		$classFila="filaImpar";
	}   
	else
	{
		$classFila="filaPar";
	}

	echo "
	<div class=\"$classFila\">
		<div class=\"columna\">$date_task</div>
		<div class=\"columna alignLeft\">$title_task</div>
		<div class=\"columna alignLeft\">$text_task</div>
		<div class=\"columna\">$state</div>
		<div class=\"columna\">$lastUpdate_task</div>
		<div class=\"columna\">
			<a href=\"editTask.php?id=$guid_task\" target=\"_self\">
				<div class='btnAccionDisp' title='Editar Tarea'><i class='fa fa-pencil' aria-hidden='true'></i></div>
			</a>
		</div>
		<div class=\"columna\">
			<a onclick='return confirmDelete();' href=\"?accion=del&id=$guid_task\" class=\"btn btn-danger btn-xs\">
				<div class='btnAccionDel' title='Eliminar Tarea'><i class='fa fa-times' aria-hidden='true'></i>
				</div>
			</a>
		</div>
	</div>
	";
}
echo "</div>";
include "../page.php";
?>