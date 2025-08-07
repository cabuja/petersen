<div class="contentPageObras">
	<div class="titlePage"><h2>
	<?php
    if (!empty($category)) {
    	echo $category;
    }
    else {
    	echo "Nuestros Productos";
    }
	?>
	</h2></div>
	<!-- CATEGORIAS -->
	<div class="floatMenu">
		<div id='cssmenu'>
		<?php echo buildMenu(0, $menu); ?>
		</div>
	</div>
	<!-- PRODUCTOS -->
	<div class="contentProducts">
		<?php 
		include "class/Products.class.php";
		include_once("functions/url_amigables.php");
		$objLastProducts=new Products();
		$rsLastProd=$objLastProducts->getProduct($cat);
		$paginaActual = $objLastProducts->paginaActual;
		$cantPaginas = $objLastProducts->cantPaginas;
		$regsPorPagina = $objLastProducts->regsPorPagina;
		$numRow = $rsLastProd->rowCount();
		if ($numRow>0) {
			while ($rowProd=$rsLastProd->fetchObject()) {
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

				$rsImg = $objLastProducts->getImages($productId_articulo);

				if ($rowImg = $rsImg->fetchObject()) {
					$imagen_articulo=$rowImg->name_imgproducts;
				}

				$id=base64_encode($productId_articulo);
				$url = $title_articulo;
			    // mostramos la url terminada 
			    $url_full= "detail?prod=".$id."&/" . urls_amigables($url);

				echo "<div class='articleHome'>";
					echo "<div class='hoverProduct'>
						<div class='contentBtnProducts'>
							<a class=\"fancybox-effects-d\" href=\"/mbpanel/images/products/$imagen_articulo\" 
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
							echo "<img src='/mbpanel/images/products/$imagen_articulo' alt='$title_articulo' />";
						echo "</div>";
					echo "</div>";
					echo "<div class='empProductHome'>".$title_articulo."</div>";
					echo "<div class='categoryProductHome'>".$name_categories."</div>";
				echo "</div>";
				$precio_articulo="";
			}
		}
		else
		{
			echo "NO SE ENCONTRO NINGUN PRODUCTO";
		}
		?>
	</div>
</div>