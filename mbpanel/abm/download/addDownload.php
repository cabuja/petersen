<?php
session_start();
$_SESSION["GUID"]="";
include "../../get/getAccess.php";
include "../../class/Download.class.php";
$nameNews = $_POST["nameNews"];

if (!empty($nameNews)) {
    $objAdd = new Download();
    $GUID = $objAdd->setDownload();
    // ARCHIVO
    if (isset($_FILES["imagenes"])) {
    	$objAdd->setDownloadFile($GUID);
	}
	echo "<script>alert('Archivo Ingresado con exito')</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>MB Download</title>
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
<!-- ======== -->
<!--
<link href="http://netdna.bootstrapcdn.com/bootstrap/3.3.2/css/bootstrap.min.css" rel="stylesheet">
<link href="../../css/fileinput.min.css" media="all" rel="stylesheet" type="text/css" />
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
<script src="../../js/fileinput.min.js" type="text/javascript"></script>
<script src="http://netdna.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js" type="text/javascript"></script>
-->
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
				<h2>ALTA DE ARCHIVO</h2>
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
							<div class="divFormResponsiveCol2">
								<div class="conntentLabelForm">Titulo *</div>
								<div class="contentFormInput">
									<input type="text" name="nameNews" placeholder="Ingrese Titulo" 
									required />
								</div>
							</div>
		
							<div class="divFormResponsiveCol2">
								<div class="conntentLabelForm">Fecha</div>
								<div class="contentFormInput">
									<?php //$hoy = date("Y-m-d"); ?>
									<input type="date" name="date"  placeholder="Ingrese Fecha" required />
								</div>
							</div>

							<div class="float">
								<textarea name="description" class="ckeditor" id="editor1" required></textarea>
							</div>

							<div class="contentFormInput" id="contentImages">
								<div class="conntentLabelForm"><b>Imagen de portada</b></div>
								<input id="portada" name="portada" type="file" class="file-loading">
							</div>

							<div class="contentFormInput" id="contentImages">
								<div class="conntentLabelForm"><b>Seleccionar Archivo</b></div>
								<input id="archivos" name="imagenes" type="file" class="file-loading">
							</div>
							<div class="contentFormInput">
								<div class="btnSend">
									<button type="submit">GUARDAR ARCHIVO&nbsp;<i class="fa fa-check" aria-hidden="true"></i></button>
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
<?php 	
$directory = "../../images/products/";      
$images = glob($directory . "*.*");
?>
<!--
<script>
$("#archivos").fileinput({
uploadUrl: "upload.php", 
uploadAsync: true,
minFileCount: 1,
maxFileCount: 20,
showUpload: false, 
showRemove: false,
initialPreview: [
<?php /*foreach($images as $image){?>
	"<img src='<?php echo $image; ?>' height='120px' class='file-preview-image'>",
<?php }*/ ?>],
initialPreviewConfig: [<?php foreach($images as $image){ $infoImagenes=explode("/",$image);?>
{caption: "<?php echo $infoImagenes[1];?>",  height: "120px", url: "borrar.php", key:"<?php echo $infoImagenes[1];?>"},
<?php } ?>]
}).on("filebatchselected", function(event, files) {

$("#archivos").fileinput("upload");

});
</script>
-->
</html>