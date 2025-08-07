<?php
session_start();
include "../../get/getAccess.php";
include "../../class/Categories.class.php";
if (!empty($_POST["categoria"])) {
	$categoria = $_POST["categoria"];
	$objCat = new Categories();
	$objCat->setAddFirstCategories($categoria);
	echo "<script>alert('Categoria principal agregada con exito');location.href='index.php'</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>MB Categories</title>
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
<!-- CATEGORIAS Y SUBCATEGORIAS -->
<script>
    var xhrvar=null;
    function ajaxCat(){
        var cat=document.getElementById('cat').value; // guardamos en la variable el elemento con Id forma, periodos
        xhrvar=getXHR();
        xhrvar.open('GET','ajax_cat.php?cat='+cat);
        xhrvar.onreadystatechange=callbackCat; //cuando cambie la propiedad readychanged llama a callback
        xhrvar.send();
    }
    
    function callbackCat(){
        //if (xhr.readyState==4){ //ver pag. 35
            if(xhrvar.status==200){
                //alert(xhr.responseText);
                var categorias=document.getElementById('categorias');
                categorias.innerHTML=xhrvar.responseText;
            }
        //}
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
				<h2>ALTA DE CATEGORIAS</h2>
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
							<div class="divForm">
								<div class="conntentLabelForm">Categoria Principal</div>
								<div class="contentFormInput">
									<input type="text" name="categoria" placeholder="Ingrese Categoria Principal"
									 style="width:250px;" required/>
								</div>
							</div>
							<div class="contentFormInput">
								<div class="btnSend">
									<button type="submit">GUARDAR CATEGORIA&nbsp;<i class="fa fa-check" aria-hidden="true"></i></button>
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
</body>
</html>