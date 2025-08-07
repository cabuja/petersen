<?php
session_start();
include "../../get/getAccess.php";
include "../../class/Download.class.php";
if ($_GET["accion"]=="del") {
	$idDownload=$_GET["idDownload"];
	include "../../get/getAccess.php";
	$objDel=new Download();
	// ELIMINO EL ARTICULO
	$objDel->delIdDownload($idDownload);
	// ELIMINO LOS ARCHIVOS
	$rsGet=$objDel->getfileDownload($idProduct);
	while ($rowGet=$rsGet->fetchObject()) {
		$fileName=$rowGet->name_filedownload;
		$objDel->delFullFile($fileName);
	}
	echo "<script>alert('Archivo eliminado con exito');</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>MB Products</title>
	<meta name="robots" content="NOINDEX,NOFOLLOW,NOARCHIVE,NOODP,NOSNIPPET">
	<link rel="shortcut icon" href="../../images/favicon.png">
	<link rel="stylesheet" type="text/css" href="../../css/main.css">
	<link rel="stylesheet" type="text/css" href="../../css/products.css">
	<!-- ICON FONTS -->
	<link rel="stylesheet" href="../../css/font-awesome.min.css">
	<script type="text/javascript">
	function submitForm() {
		document.form.submit();
	}
	function confirmDelete()
	{
	var agree=confirm("Esta seguro de eliminar el archivo?");
	if (agree)
		return true ;
	else
		return false ;
	}
	</script>

</head>
<body>
	<header>
		<div class="floatTop">
			<section>
				<?php
					include "../../inc/logo.php";
					if (!empty($_SESSION["id_access"]) OR !empty($_COOKIE["id_access"])) {
						include "../../inc/topHeader.php";
						include "../../inc/keypad.php";
					}
				?>
			</section>
		</div>
	</header>
	<section>
		<?php
		//echo $_SESSION["id_access"];
		if (empty($_SESSION["id_access"]) AND empty($_COOKIE["id_access"])) {
			include "../../inc/FormLogin.php";
		}
		else {
		?>
			<div class="titlePage">
				<h2>ADMINISTRAR ARCHIVOS WEB</h2>
			</div>
			<div class="float" style="min-height: 800px;">
				<div class="filterMenu">
					<div class="contentSubMenu">
						<?php
						include "menu/mnuDownload.php";
						?>
					</div>
				</div>
				<div class="contentList">
					<?php
					echo "<div class='contenedor'>";
						echo "
						<div class='filaPar' id='headerList'>
							<div class='columna headColumn'></div>
							<div class='columna headColumn'>Fecha</div>
							<div class='columna headColumn'>Titulo</div>
							<div class='columna headColumn'></div>
							<div class='columna headColumn'>Estado</div>
							<div class='columna headColumn'></div>
							<div class='columna headColumn'></div>
							<div class='columna headColumn'></div>
						</div>";
						include "get/getDownload.php";
					echo "</div>";
					?>
				</div>
			</div>
		<?php
		}
		?>
	</section>
<footer>
	
</footer>
</body>
</html>