<?php
session_start();
include "../../get/getAccess.php";
include "../../class/News.class.php";
if ($_GET["accion"]=="del") {
	$idNews=$_GET["idNews"];
	include "../../get/getAccess.php";
	$objDelNews=new News();
	// ELIMINO EL ARTICULO
	$objDelNews->delIdNews($idNews);
	// ELIMINO LAS IMAGENES DEL ARTICULO
	$rsGetNewsImg=$objDelNews->getImgNews($idNews);
	while ($rowImgNews=$rsGetNewsImg->fetchObject()) {
		$fileName=$rowImgNews->name_imgnews;
		$objDelNews->delFullProductImg($fileName);
	}

	echo "<script>alert('Noticia eliminado con exito');</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>MB Noticias</title>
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
	var agree=confirm("Esta seguro de eliminar el producto?");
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
				<h2>ADMINISTRAR NOTICIAS</h2>
			</div>
			<div class="float" style="min-height: 800px;">
				<div class="filterMenu">
					<div class="contentSubMenu">
						<?php
						include "menu/mnuProducts.php";
						?>
					</div>
				</div>
				<div class="contentList">
					<?php
					echo "<div class='contenedor'>";
						echo "
						<div class='filaPar' id='headerList'>
							<div class='columna headColumn'></div>
							<div class='columna headColumn'>Titulo</div>
							<div class='columna headColumn'>Fecha Noticia</div>
							<div class='columna headColumn'>Publicado Desde</div>
							<div class='columna headColumn'>Publicado Hasta</div>
							<div class='columna headColumn'>Estado</div>
							<div class='columna headColumn'>Ultima Actualizaci&oacute;n</div>
							<div class='columna headColumn'></div>
							<div class='columna headColumn'></div>
							<div class='columna headColumn'></div>
						</div>";
						include "get/getNews.php";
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