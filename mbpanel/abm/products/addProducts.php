<?php
session_start();
$_SESSION["GUID"]="";
include "../../get/getAccess.php";
include "../../class/Products.class.php";
include "../../class/Categories.class.php";
$codigo = $_POST["codigo"];
$nameProducts = $_POST["nameProducts"];
$categoria = $_POST["categoria"];

if (!empty($nameProducts) && !empty($categoria)) {
    $objAddProd = new Products();
    $GUID = $objAddProd->setProducts();
    //$_SESSION["GUID"] = $GUID;
     // CATEGORIAS
    $objAddProd->setProductCategories($GUID);
    // IMAGENES
    if (isset($_FILES["imagenes"])) {
    	$objAddProd->setProductsImg($GUID);
	}
	echo "<script>alert('Producto Ingresado con exito')</script>";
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
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.0.1/ckeditor.js" integrity="sha512-bInPHQYV0tIhTh8G1j1RrFU1616Hi7b/zG9WHXEzljqKkbKvRvuimXKtNxJ2KxB6CIlTzbM8DCdkXbXQBCYjXQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>-->
<script src="https://cdn.ckeditor.com/ckeditor5/30.0.0/classic/ckeditor.js"></script>;
<!-- ======== -->
<!--
<link href="http://netdna.bootstrapcdn.com/bootstrap/3.3.2/css/bootstrap.min.css" rel="stylesheet">
<link href="../../css/fileinput.min.css" media="all" rel="stylesheet" type="text/css" />
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
<script src="../../js/fileinput.min.js" type="text/javascript"></script>
<script src="http://netdna.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js" type="text/javascript"></script>
-->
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
				<h2>ALTA DE PRODUCTOS</h2>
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
								<div class="conntentLabelForm">C&oacute;digo corto</div>
								<div class="contentFormInput">
									<input type="text" name="codigo" placeholder="Ingrese Codigo"
									 style="width:250px;"/>
								</div>
							</div>
							<div class="divForm">
								<div class="conntentLabelForm">C&oacute;digo de Barra</div>
								<div class="contentFormInput">
									<input type="text" name="codbarra" placeholder="Ingrese Codigo de Barra"/>
								</div>
							</div>
							<div class="divForm">
								<div class="conntentLabelForm">Nombre del Producto *</div>
								<div class="contentFormInput">
									<input type="text" name="nameProducts" placeholder="Ingrese Nombre del Producto" 
									required />
								</div>
							</div>

							<div class="float">
								<textarea name="description" class="ckeditor" id="editor"></textarea>
							</div>

							<div class="float">
								<div class="divFormResponsive">
									<div class="conntentLabelForm">Moneda</div>
									<div class="contentFormInputStock">
										<select name="moneda">
											<option value='1' selected>$ Pesos</option>
											<option value='2'>u$s Dolares</option>
										</select>
									</div>
								</div>
								<div class="divFormResponsive">
									<div class="conntentLabelForm">Precio</div>
									<div class="contentFormInputStock">
										<input type="text" name="precio" placeholder="Ingrese Precio"/>
									</div>
								</div>
								<div class="divFormResponsive">
									<div class="conntentLabelForm">Stock Inicial</div>
									<div class="contentFormInputStock">
										<input type="text" name="stock" placeholder="Stock Inicial" />
									</div>
								</div>
								<div class="divFormResponsive">
									<div class="conntentLabelForm">Pre Compra</div>
									<div class="contentFormInputStock">
										<input type="text" name="stockpc" placeholder="Stock precompra" />
									</div>
								</div>
								<div class="divFormResponsive">
									<div class="conntentLabelForm">Pre Venta</div>
									<div class="contentFormInputStock">
										<input type="text" name="stockpv" placeholder="Stock preventa" />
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
										            echo str_repeat( "\t" , $nivel + 1 ),
										            '<li>', utf8_encode($menuItem['name']), '<input type="checkbox" name="categoria[]" value="',$catId,'"" class="checkCatForm">' , PHP_EOL;
										            // se o menu desta interação tiver submenus, chama novamente a função
										            if( isset( $menuTotal[$catId] ) ) imprimeMenuInfinito( $menuTotal , $catId , $nivel + 2);
										            // fecha o li do item do menu
										            echo str_repeat( "\t" , $nivel + 1 ),'</li>',PHP_EOL;
										        }
										        // fecha o ul do menu principal
										        echo str_repeat( "\t" , $nivel ),'</ul>',PHP_EOL;
										}
									    $rsCatId=$objCatFilter->getAllCategories();
									    while($row = $rsCatId->fetchObject()){
									        $menuItems[$row->parentId_categories][$row->id_categories] = array('name' => $row->name_categories, 'pai' => $row->parentId_categories, 'id' => $row->id_categories, 'catId' => $row->categoriesId_categories);
									    }
									    $countCat = count($menuItems);
									    if ($countCat>0) {
									    	echo imprimeMenuInfinito($menuItems);
									    }
									    else
									    {
									    	echo "DEBE INGRESAR AL MENOS UNA CATEGORIA ANTES DE AGREGAR PRODUCTOS";
									    }
				                      ?>
								</div>
							</div>
							<?php //if (empty($codigo) && empty($nameProducts) && empty($categoria)) {
								echo "<div class=\"contentFormInput\" id=\"contentImages\">";
							//}
							//else {
								//echo "<div class=\"contentFormInput\" id=\"contentImages\">";
							//}
							?>
									<div class="conntentLabelForm"><b>Seleccionar Im&aacute;genes</b></div>
									<input id="archivos" name="imagenes[]" type="file" multiple="true" class="file-loading">
								</div>
							<div class="contentFormInput">
								<?php
								if ($countCat>0) {
								?>
								<div class="btnSend">
									<button type="submit">GUARDAR PRODUCTO&nbsp;<i class="fa fa-check" aria-hidden="true"></i></button>
								</div>
								<?php
								}
								?>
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
<script>
  ClassicEditor
        .create( document.querySelector( '#editor' ) )
        .catch( error => {
            console.error( error );
        } );
</script>
</html>