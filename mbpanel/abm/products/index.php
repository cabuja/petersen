<?php
session_start();
include "../../get/getAccess.php";
include "../../class/Products.class.php";
/*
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
*/
include "../../class/Categories.class.php";
include "../../get/getCategories.php";
if (!empty($_GET["cat"])) {
	$cat=base64_decode($_GET["cat"]);
	$objGetTitle=new Categories();
	$rsGetTitle=$objGetTitle->getIdCategories($cat);
	if ($rsRowTitle=$rsGetTitle->fetchObject()) {
		$category=$rsRowTitle->name_categories;
	}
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
	<!-- MENU TREE -->
	<script type="text/javascript" src="../../js/jquery-1.10.1.min.js"></script>
	<link rel="stylesheet" href="../../css/stylesTree.css">
	<script src="../../js/scriptTree.js"></script>
	<!-- AJAX -->
	<script src="../../js/ajax.js"></script>
	<script src="js/listAjax.js"></script>
</head>
<body>
<div class="message" id="message">
	<p id="txtMessage"></p>
</div>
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
			include "../../inc/formLogin.php";
		}
		else
		{
		?>
			<div class="titlePage">
				<h2>ADMINISTRAR PRODUCTOS</h2>
			</div>
			<div class="float" style="min-height: 800px;">
				<div class="filterMenu">
					<div class="contentSubMenu">
						<?php
						include "menu/mnuProducts.php";
						?>
					</div>
					<div class="contentSubMenu">
						<input type="text" name="search" id="search" placeholder="Buscar producto por Codigo o Nombre" class="inputSearch" onChange="getListProducts('this.value','','');">
					</div>
				</div>
				<div>
				</div>
				<!-- CATEGORIAS -->
				<div class="float">
					<div id='cssmenu'>
					<?php echo buildMenu(0, $menu); ?>
					</div>
				</div>
				<div class="nameFilter" id="nameFilter">
					<p id="valueNameFilter"></p>
				</div>
				<div class="contentList">
					<?php
					echo "<div id='list'>";
							//include "get/getProducts.php";
					echo "</div>";
					?>
				</div>
			</div>
		<?php
		}
		?>
	</section>
<?php
	echo "<script type=\"text/javascript\">";
		if ($_GET["all"]=="true") {
			$search="";
			$cat="";
			$page="";
		}
		else
		{
			$search=$_SESSION["search"];
			$cat=$_SESSION["cat"];
			$page=$_SESSION["page"];
		}
		//echo $cat;
		echo "getListProducts('".$search."','".$cat."','".$page."')";
	echo "</script>";
?>
<footer>
</footer>
</body>
</html>