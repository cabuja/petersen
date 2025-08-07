<?php
session_start();
$_SESSION["GUID"]="";
include "../../get/getAccess.php";
include "../../class/News.class.php";
include "../../class/Categories.class.php";
$nameNews = $_POST["nameNews"];
$description = $_POST["description"];

if (!empty($nameNews) && !empty($description)) {
    $objAddNews = new News();
    $GUID = $objAddNews->setNews();
    // IMAGENES
    //echo $_FILES['imagenes']['tmp_name'][0];
    if (!empty($_FILES['imagenes']['tmp_name'][0])) {
    	$objAddNews->setNewsImg($GUID);
	}
	echo "<script>alert('Noticia Ingresado con exito')</script>";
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
</script>
<!-- ckeditor -->
<script type="text/javascript" src="../../ckeditor/ckeditor.js"></script>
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
				<h2>ALTA DE NOTICIA</h2>
			</div>
			<div class="float">
				<div class="center">
					<div class="filterMenu">
						<a href="index.php" target="_self">
							<div class="btnNav" style="float:left;"><i class="fa fa-arrow-left"></i> VOLVER</div>
						</a>
					</div>
					<form action="" method="post" enctype="multipart/form-data" name="form">
						<div class="contentForm">
							<div class="divFormResponsive">
								<div class="conntentLabelForm">Titulo *</div>
								<div class="contentFormInput">
									<input type="text" name="nameNews" placeholder="Ingrese Titulo" 
									required />
								</div>
							</div>
		
							<div class="divFormResponsive">
								<div class="conntentLabelForm">Fecha de la Noticia</div>
								<div class="contentFormInput">
									<?php //$hoy = date("Y-m-d"); ?>
									<input type="date" name="dateNews"  placeholder="Ingrese Fecha Noticia" required />
								</div>
							</div>

							<div class="divFormResponsive">
								<div class="conntentLabelForm">Publicar desde</div>
								<div class="contentFormInput">
									<input type="date" name="dateDesdeNews" placeholder="Ingrese Fecha Desde" />
								</div>
							</div>

							<div class="divFormResponsive">
								<div class="conntentLabelForm">Publicar hasta</div>
								<div class="contentFormInput">
									<input type="date" name="dateHastaNews" placeholder="Ingrese Fecha Desde" />
								</div>
							</div>

							<div class="float">
								<textarea name="description" class="ckeditor" id="editor1" required></textarea>
							</div>
							<div class=\"contentFormInput\">
								<div class="conntentLabelForm"><b>Seleccionar Im&aacute;genes</b></div>
								<input name="imagenes[]" type="file" multiple="true" >
							</div>
							<div class="contentFormInput">
								<div class="btnSend">
									<button type="submit">GUARDAR NOTICIA&nbsp;<i class="fa fa-check" aria-hidden="true"></i></button>
								</div>
							</div>

						</div>
					</form>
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