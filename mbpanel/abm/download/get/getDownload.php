<?php
$objFile = new Download();
$result = $objFile->getDownload();

while ($row = $result->fetchObject()) {
	$id_download = $row->id_download;
	$downloadId_download = $row->downloadId_download;
	$name_download = $row->name_download;
	$date_download = $row->date_download;
	$state_download = $row->state_download;

	$cont_registro++;                                
	if ($cont_registro%2 == 0){  
		$classFila="filaImpar";
	}   
	else{   
		$classFila="filaPar";
	}

	if ($state_download==1) {
		$state="Disponible";
	}

	echo "
	<div class=\"$classFila\">
		<div class=\"columna\"></div>
		<div class=\"columna\">$date_download</div>
		<div class=\"columna\">$name_download</div>
		<div class=\"columna\">$file_download</div>
		<div class=\"columna\">$state</div>
		<div class=\"columna\">
			<a href=\"editDownload.php?idDownload=$downloadId_download\" target=\"_self\">
				<div class='btnAccionDisp' title='Editar Archivo'><i class='fa fa-pencil' aria-hidden='true'></i></div>
			</a>
		</div>
		<div class=\"columna\">
			<a href=\"editFileDownload.php?idDownload=$downloadId_download\" target=\"_self\">
				<div class='btnAccionCancel' title='Editar Archivo'><i class='fa fa-picture-o' aria-hidden='true'></i></div>
			</a>
		</div>
		<div class=\"columna\">
			<a onclick='return confirmDelete();' href=\"?accion=del&idDownload=$downloadId_download\" class=\"btn btn-danger btn-xs\">
				<div class='btnAccionDel' title='Eliminar Archivo'><i class='fa fa-times' aria-hidden='true'></i>
				</div>
			</a>
		</div>
	</div>
	";
}

?>