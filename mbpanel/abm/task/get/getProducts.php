<?php
$objProd = new Products();
$result = $objProd->getProducts();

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
			<a onclick='return confirmDelete();' href=\"?accion=del&idProduct=$productId_products\" class=\"btn btn-danger btn-xs\">
				<div class='btnAccionDel' title='Eliminar Producto'><i class='fa fa-times' aria-hidden='true'></i>
				</div>
			</a>
		</div>
	</div>
	";
}

?>