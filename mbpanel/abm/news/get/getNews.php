<?php
$objNews = new News();
$result = $objNews->getNews();
include "../../functions/formatDate.php";
$separador="-";

while ($row = $result->fetchObject()) {
	$id_news = $row->id_news;
	$newsId_news = $row->newsId_news;
	$name_news = $row->name_news;
	$txt_news = $row->txt_news;
	$fecha_news = formatDateUser($row->fecha_news,$separador);
	$link_news = $row->link_news;
	$type_news = $row->type_news;
	$updNews_news = $row->updNews_news;
	if (!empty($row->since_news) AND $row->since_news!="0000-00-00") {
		$since_news = formatDateUser($row->since_news,$separador);
	}
	else
	{
		$since_news="-";
	}
	if (!empty($row->until_news) AND $row->until_news!="0000-00-00") {
		$until_news = formatDateUser($row->until_news,$separador);
	}
	else
	{
		$until_news="-";
	}
	$state_news = $row->state_news;
	if ($state_news==1) {
		$state="Disponible";
	}
	if ($state_news==2) {
		$state="No Disponible";
	}

	$cont_registro++;                                
	if ($cont_registro%2 == 0){  
		$classFila="filaImpar";
	}   
	else{   
		$classFila="filaPar";
	}

	echo "
	<div class=\"$classFila\">
		<div class=\"columna\"></div>
		<div class=\"columna\">$name_news</div>
		<div class=\"columna\">$fecha_news</div>
		<div class=\"columna\">$since_news</div>
		<div class=\"columna\">$until_news</div>
		<div class=\"columna\">$state</div>
		<div class=\"columna\">$updNews_news</div>
		<div class=\"columna\">
			<a href=\"editNews.php?idNews=$newsId_news\" target=\"_self\">
				<div class='btnAccionDisp' title='Editar Noticia'><i class='fa fa-pencil' aria-hidden='true'></i></div>
			</a>
		</div>
		<div class=\"columna\">
			<a href=\"editImgNews.php?idNews=$newsId_news\" target=\"_self\">
				<div class='btnAccionCancel' title='Editar Noticia'><i class='fa fa-picture-o' aria-hidden='true'></i></div>
			</a>
		</div>
		<div class=\"columna\">
			<a onclick='return confirmDelete();' href=\"?accion=del&idNews=$newsId_news\" class=\"btn btn-danger btn-xs\">
				<div class='btnAccionDel' title='Eliminar Noticia'><i class='fa fa-times' aria-hidden='true'></i>
				</div>
			</a>
		</div>
	</div>
	";
}

?>