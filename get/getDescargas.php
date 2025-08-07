<?php
require_once "class/Descargas.class.php";

$objDesc = new Descargas();
$rs = $objDesc->getDescargas();

while ($row = $rs->fetchObject()) {

	$id_descarga = $row->id_filedownload;
	$titulo = utf8_encode($row->name_download);
	$txt_download = html_entity_decode($row->txt_download);
	//$desc_desc = $row->desc_desc;
	$archivo = $row->name_filedownload;
	$urlFile="/mbpanel/images/download/" . $archivo;

	$cover = $row->cover_filedownload;
	$urlCover="/mbpanel/images/download/cover/" . $cover;

	// Me fijo extension del archivo
	$extFile = explode(".", $archivo);
	$extFile[1];
	$extFile = strtolower($extFile[1]);

	if ($extFile=="ppt" or $extFile=="pptx") {
		$icon = "<i class='fa fa-file-powerpoint-o'></i>";	
	}
	if ($extFile=="doc" or $extFile=="docx") {
		$icon = "<i class='fa fa-file-word-o'></i>";	
	}
	if ($extFile=="xls" or $extFile=="xlsx") {
		$icon = "<i class='fa fa-file-excel-o'></i>";	
	}
	if ($extFile=="txt") {
		$icon = "<i class='fa fa-file-text-o'></i>";	
	}
	if ($extFile=="pdf") {
		$icon = "<i class='fa fa-file-pdf-o'></i>";	
	}
	if ($extFile=="html" OR $extFile=="htm") {
		$icon = "<i class='fa fa-code' aria-hidden='true'></i>";	
	}

	echo "<div class='descargas'>";
		echo "<div class='titleDescargas'>";
			echo $titulo;
		echo "</div>";
		echo "<div class='iconDescargas'>";
			if (empty($cover)) {
				echo $icon;
			}
			else
			{
				echo "<img src=\"$urlCover\" alt='$titulo'>";
			}
		echo "</div>";
		echo "<div class='txtDescargas'>";
			echo $txt_download;
		echo "</div>";
		echo "<div class='floatDescargas'>";
			echo "<a href='$urlFile' target='_blank'>";
				echo "<div class='btnDescargas'>DESCARGAR&nbsp;&nbsp;<i class='fa fa-cloud-download'></i></div>";
			echo "</a>";
		echo "</div>";
	echo "</div>";

}
?>