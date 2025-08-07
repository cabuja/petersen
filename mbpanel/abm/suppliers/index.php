<?php
session_start();
include "../../get/getAccess.php";
include "../../class/Products.class.php";
if ($_GET["accion"]=="del") {
	$idProduct=$_GET["idProduct"];
	include "../../get/getAccess.php";
	$objDelProd=new Products();
	// ELIMINO EL ARTICULO
	$objDelProd->delIdProducts($idProduct);
	// ELIMINO LAS IMAGENES DEL ARTICULO
	$rsGetProdImg=$objDelProd->getImgProducts($idProduct);
	while ($rowImgProd=$rsGetProdImg->fetchObject()) {
		$fileName=$rowImgProd->name_imgproducts;
		$objDelProd->delFullProductImg($fileName);
	}
	// ELIMINO LAS CATEGORIAS RELACIONADAS DEL ARTICULO
	$objDelProd->delProductCategories($idProduct);

	echo "<script>alert('Producto eliminado con exito');</script>";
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
				<h2>ADMINISTRAR PROVEEDORES</h2>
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
							<div class='columna headColumn'>Nombre</div>
							<div class='columna headColumn'>C&oacute;digo</div>
							<div class='columna headColumn'>Categor&iacute;a</div>
							<div class='columna headColumn'>Stock</div>
							<div class='columna headColumn'>Pre Venta</div>
							<div class='columna headColumn'>Pre Compra</div>
							<div class='columna headColumn'></div>
							<div class='columna headColumn'></div>
							<div class='columna headColumn'></div>
						</div>";
						include "get/getSuppliers.php";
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