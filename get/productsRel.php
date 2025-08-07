<?php
include_once("functions/url_amigables.php");
include_once("class/Products.class.php");

$objProd = new Products();
$rsProd = $objProd->getRelProducts($categoriesId,$prod);
echo "<div class='float'><h2>Productos relacionados</h2></div>";

while ($rowProd = $rsProd->fetchObject()) {

	$id_articulo=$rowProd->id_articulo;
	$productId_articulo=$rowProd->productId_articulo;
	$title_articulo=$rowProd->title_articulo;
	$desc_articulo=strip_tags($rowProd->desc_articulo);
	$num_desc_show="50";
	$desc_articulo = substr($desc_articulo, 0, $num_desc_show)."...";
	$precio_articulo=$rowProd->precio_articulo;
	$descPrecio_articulo=$rowProd->descPrecio_articulo;
	$name_categories=$rowProd->name_categories;
	$categoriesId_categories=$rowProd->categoriesId_categories;

	$rsImg = $objProd->getImages($productId_articulo);

	if ($rowImg = $rsImg->fetchObject()) {
		$imagen_articulo=$rowImg->name_imgproducts;
	}

	$id=base64_encode($id_articulo);
	$url = $title_articulo;
    // mostramos la url terminada 
    $url_full= "detail?prod=".$id."&/" . urls_amigables($url);

	echo "<div class='articleHome'>";
		echo "<div class='hoverProduct'>
			<div class='contentBtnProducts'>
				<a class=\"fancybox-effects-d\" href=\"mbpanel/images/products/$imagen_articulo\" 
				title=\"$title_articulo\">
					<div class='btnZoom'>Zoom imagen <i class=\"fa fa-search\" aria-hidden=\"true\"></i></div>
				</a>
				<a href=\"$url_full\" target='_self'>
					<div class='btnZoom'>VER M&Aacute;S <i class=\"fa fa-plus\" aria-hidden=\"true\"></i></div>
				</a>
			</div>
		</div>";
		echo "<div class='imgProductHome'>";
			echo "<div class='centerImg'>";
				echo "<img src='mbpanel/images/products/$imagen_articulo' alt='$title_articulo' />";
			echo "</div>";
		echo "</div>";
		echo "<div class='empProductHome'>".$title_articulo."</div>";
		echo "<div class='categoryProductHome'>".$name_categories."</div>";
	echo "</div>";
	$precio_articulo="";
}
?>