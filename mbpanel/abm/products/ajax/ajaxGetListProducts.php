<?php
session_start();
unset($_SESSION["search"]);
unset($_SESSION["cat"]);
unset($_SESSION["page"]);

if (!empty($_GET["search"])) {
	$search=$_GET["search"];
	$_SESSION["search"]=$search;
}
if (!empty($_GET["page"]) AND $_GET["page"]!="undefined") {
	$page=$_GET["page"];
	$_SESSION["page"]=$page;
}
if (!empty($_GET["cat"]) AND $_GET["cat"]!="undefined") {
	$cat=$_GET["cat"];
	$_SESSION["cat"]=$cat;
	include "../../../class/Categories.class.php";
	$objCat=new Categories();
	$rsCat=$objCat->getCategoryIdCategories($cat);
	$rowCat=$rsCat->fetchObject();
	$name_categories=$rowCat->name_categories;
	echo "
	<div class=\"nameFilter\">
		<p><i class=\"fa fa-angle-right\" aria-hidden=\"true\"></i> $name_categories</p>
	</div>";
}
echo "<div class='contenedor'>";
echo "
<div class='filaPar' id='headerList'>
	<div class='columna headColumn'></div>
	<div class='columna headColumn'>C&oacute;digo</div>
	<div class='columna headColumn'>Nombre</div>
	<div class='columna headColumn'>Stock</div>
	<div class='columna headColumn'>Pre Venta</div>
	<div class='columna headColumn'>Pre Compra</div>
	<div class='columna headColumn alignRight'>Precio</div>
	<div class='columna headColumn'></div>
	<div class='columna headColumn'></div>
	<div class='columna headColumn'></div>
</div>";
include "../../../class/Products.class.php";
$objProd = new Products();
$result = $objProd->getProducts($search,$cat,$page);

$paginaActual = $objProd->paginaActual;
$cantPaginas = $objProd->cantPaginas;
$regsPorPagina = $objProd->regsPorPagina;

$CantRow = $objProd->row; 

while ($row = $result->fetchObject()) {
	$id_products = $row->id_articulo;
	$productId_products = $row->productId_articulo;
	$title_products = $row->title_articulo;
	$desc_products = $row->desc_articulo;
	$cod_products = $row->cod_articulo;
	$stock_products = $row->stock_articulo;
	$prePurchase_products = $row->prePurchase_articulo;
	$preSale_products = $row->preSale_articulo;
	$precio_products = $row->precio_articulo;
	//$precio_products = number_format($precio_products,0,',','');

	$cont_registro++;                                
	if ($cont_registro%2 == 0){  
		$classFila="filaImpar";
	}   
	else
	{
		$classFila="filaPar";
	}

	echo "
	<div class=\"$classFila\">
		<div class=\"columna\"><input type='checkbox' name='id'></div>
		<div class=\"columna alignLeft\">$cod_products</div>
		<div class=\"columna alignLeft\">$title_products</div>
		<div class=\"columna\">$stock_products</div>
		<div class=\"columna\">$preSale_products</div>
		<div class=\"columna\">$preSale_products</div>
		<div class=\"columna alignRight\">$ $precio_products</div>
		<div class=\"columna\">
			<a href=\"editProducts.php?idProduct=$productId_products\" target=\"_self\">
				<div class='btnAccionDisp' title='Editar Producto'><i class='fa fa-pencil' aria-hidden='true'></i></div>
			</a>
		</div>
		<div class=\"columna\">
			<a href=\"editImgProducts.php?idProduct=$productId_products\" target=\"_self\">
				<div class='btnAccionCancel' title='Editar Imagenes'><i class='fa fa-picture-o' aria-hidden='true'></i></div>
			</a>
		</div>
		<div class=\"columna\">
			<a onclick=\"confirmDelete('".$productId_products."');\" href=\"#\" class=\"btn btn-danger btn-xs\">
				<div class='btnAccionDel' title='Eliminar Producto'><i class='fa fa-times' aria-hidden='true'></i>
				</div>
			</a>
		</div>
	</div>
	";
}
echo "</div>";
include "../page.php";
?>