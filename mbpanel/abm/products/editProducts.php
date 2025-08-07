<?php
session_start();
include "../../get/getAccess.php";
include "../../class/Products.class.php";
include "../../class/Categories.class.php";
$idProduct = $_GET["idProduct"];

if (!empty($_POST["nameProducts"])) {
    $objUpdProd = new Products();
    $productId=$_POST["productId"];
    $objUpdProd->setUpdProducts($productId);
    //$_SESSION["GUID"] = $GUID;
     // CATEGORIAS
    $objUpdProd->delProductCategories($productId); // ELIMINO CATEGORIAS RELACIONADAS CON EL PRODUCTO
    $objUpdProd->setProductCategories($productId); // AGREGO CATEGORIAS RELACIONADAS CON EL PRODUCTO
    echo "<script>alert('Producto actualizado con exito')</script>";
}
if (!empty($idProduct)) {
	$objProd = new Products();
	$result = $objProd->getIdProducts($idProduct);
	if ($row = $result->fetchObject()) {
		$id_products = $row->id_articulo;
		$productId_products = $row->productId_articulo;
		$title_products = $row->title_articulo;
		$desc_products = $row->desc_articulo;
		$cod_products = $row->cod_articulo;
		$codBarra_articulo = $row->codBarra_articulo;
		$stock_products = $row->stock_articulo;
		$prePurchase_articulo = $row->prePurchase_articulo;
		$preSale_articulo = $row->preSale_articulo;
		$precio_products = $row->precio_articulo;
		$moneda_articulo = $row->moneda_articulo;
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
	<script type="text/javascript">
	function submitForm() {
		document.form.submit();
	}
</script>
<!-- ckeditor -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.0.1/ckeditor.js" integrity="sha512-bInPHQYV0tIhTh8G1j1RrFU1616Hi7b/zG9WHXEzljqKkbKvRvuimXKtNxJ2KxB6CIlTzbM8DCdkXbXQBCYjXQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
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
<style type="text/css" media="screen">
	#menu_arbol {
		width: 100%;
	}
	ul#menu_arbol, ul#menu_arbol ul {
     list-style-type: none;
     background: url(images/linea_vertical.gif) repeat-y;
  }
ul#menu_arbol li {
     padding: 0 10px;
     text-align: left;
     /*background: url(images/nodo.gif) no-repeat;*/
     background: transparent url(images/cierre.gif) left top no-repeat;
  }
  ul#menu_arbol ul {
     margin-left: 5px;
  }

  ul#menu_arbol li.cierre {
     background: transparent url(images/cierre.gif) left top no-repeat;
}
</style>
<script type="text/javascript">
window.onload = function () {
	var tree = document.getElementById("menu_arbol");
	var lists = [ menu_arbol ];
	for (var i = 0; i < tree.getElementsByTagName("ul").length; i++)
	  lists[lists.length] = tree.getElementsByTagName("ul")[i];
	for (var i = 0; i < lists.length; i++) {
	  var item = lists[i].lastChild;
	  while (!item.tagName || item.tagName.toLowerCase() != "li")
	  item = item.previousSibling;
	  item.className += " cierre";
	}
};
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
				<h2>EDITAR PRODUCTO</h2>
			</div>
			<div class="float">
				<div class="center">
					<div class="filterMenu">
						<a href="index.php" target="_self">
							<div class="btnNav" style="float:left;"><i class="fa fa-arrow-left"></i> VOLVER</div>
						</a>
					</div>
					<form action="" method="post">
						<div class="contentForm">
							<div class="divForm">
								<input type="text" name="productId" value="<?php echo $productId_products ?>" hidden>
								<div class="conntentLabelForm">C&oacute;digo corto</div>
								<div class="contentFormInput">
									<input type="text" name="codigo" placeholder="Ingrese Codigo"
									 style="width:250px;"
									 value="<?php echo $cod_products; ?>"/>
								</div>
							</div>
							<div class="divForm">
								<div class="conntentLabelForm">C&oacute;digo de Barra</div>
								<div class="contentFormInput">
									<input type="text" name="codbarra" placeholder="Ingrese Codigo de Barra"
									value="<?php echo $codBarra_articulo; ?>"/>

								</div>
							</div>
							<div class="divForm">
								<div class="conntentLabelForm">Nombre del Producto *</div>
								<div class="contentFormInput">
									<input type="text" name="nameProducts" placeholder="Ingrese Nombre del Producto" 
									required 
									value="<?php echo $title_products; ?>"/>
								</div>
							</div>

							<div class="float">
								<textarea name="description" class="ckeditor" id="editor1" required><?php echo $desc_products; ?></textarea>
							</div>

							<div class="float">
								<div class="divFormResponsive">
									<div class="conntentLabelForm">Moneda</div>
									<div class="contentFormInputStock">
										<select name="moneda">
											<?php
											if ($moneda_articulo==1) {
												echo "
												<option value='1' selected>$ Pesos</option>
												<option value='2'>u$s Dolares</option>";
											}
											else
											{
												echo "
												<option value='1'>$ Pesos</option>
												<option value='2' selected>USD Dolares</option>";
											}
											?>
										</select>
									</div>
								</div>
								<div class="divFormResponsive">
									<div class="conntentLabelForm">Precio</div>
									<div class="contentFormInputStock">
										<input type="text" name="precio" placeholder="Ingrese Precio"
										value="<?php echo $precio_products; ?>"/>
									</div>
								</div>
								<div class="divFormResponsive">
									<div class="conntentLabelForm">Stock Inicial</div>
									<div class="contentFormInputStock">
										<input type="text" name="stock" placeholder="Stock Inicial" 
										value="<?php echo $stock_products; ?>"/>
									</div>
								</div>
								<div class="divFormResponsive">
									<div class="conntentLabelForm">Pre Compra</div>
									<div class="contentFormInputStock">
										<input type="text" name="stockpc" placeholder="Stock precompra" 
										value="<?php echo $prePurchase_articulo; ?>"/>
									</div>
								</div>
								<div class="divFormResponsive">
									<div class="conntentLabelForm">Pre Venta</div>
									<div class="contentFormInputStock">
										<input type="text" name="stockpv" placeholder="Stock preventa" 
										value="<?php echo $preSale_articulo; ?>"/>
									</div>
								</div>
							</div>
							<div class="contentFormInput">
								<div class="conntentLabelForm"><b>Seleccionar Categor&iacute;as</b></div>
								<div class="contentFormInput">
								<br>
									<?php
									 	$objCatFilter = new Categories();
				                        function imprimeMenuInfinito( array $menuTotal , $idPai = 0, $nivel = 0 )
										{
										        // abrimos a ul do menu principal
										        echo str_repeat( "\t" , $nivel ),'<ul id="menu_arbol">',PHP_EOL;
										        // itera o array de acordo com o idPai passado como parâmetro na função
										        foreach( $menuTotal[$idPai] as $idMenu => $menuItem)
										        {
										            $id=$menuItem['id'];
										            $catId=$menuItem['catId'];
										            //onclick="action('$idCod')"
										            // imprime o item do menu
										            // BUSCA CATEGORIAS DEL moneda_articulo
										            $objCatFilt = new Categories();
										            $rs=$objCatFilt->getProdIdCategories();

													while ($row = $rs->fetchObject()) {
														$productCategoryId_catproducts = $row->productCategoryId_catproducts;
											           //echo $catId."=".$productCategoryId_catproducts."--";
											            if ($catId==$productCategoryId_catproducts) {
											            	$checked="checked=checked";
											            }
												    }

										            echo str_repeat( "\t" , $nivel + 1 ),
										            '<li>', utf8_encode($menuItem['name']), '<input type="checkbox" name="categoria[]" value="',$catId,'" class="checkCatForm" ',$checked,'>' , PHP_EOL;
										            // se o menu desta interação tiver submenus, chama novamente a função
										            if( isset( $menuTotal[$catId] ) ) imprimeMenuInfinito( $menuTotal , $catId , $nivel + 2);
										            // fecha o li do item do menu
										            echo str_repeat( "\t" , $nivel + 1 ),'</li>',PHP_EOL;
										            $checked="";
										        }
										        // fecha o ul do menu principal
										        echo str_repeat( "\t" , $nivel ),'</ul>',PHP_EOL;
										}
										    $rsCatId=$objCatFilter->getAllCategories();
										    while($row = $rsCatId->fetchObject()){
										        $menuItems[$row->parentId_categories][$row->id_categories] = array('name' => $row->name_categories, 'pai' => $row->parentId_categories, 'id' => $row->id_categories, 'catId' => $row->categoriesId_categories);
										    }
										    echo imprimeMenuInfinito($menuItems);
				                      ?>
								</div>
							</div>
							<div class="contentFormInput">
								<div class="btnSend">
									<button type="submit">GUARDAR PRODUCTO&nbsp;<i class="fa fa-check" aria-hidden="true"></i></button>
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