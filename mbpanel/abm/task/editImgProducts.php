<?php
session_start();
include "../../get/getAccess.php";
include "../../class/Products.class.php";
include "../../class/Categories.class.php";
$idProduct = $_GET["idProduct"];
$_SESSION["GUID"] = $_GET["idProduct"];

if (!empty($_GET["idImg"])) {
	$idImg = $_GET["idImg"];
	$id = $_GET["id"];
	$name = $_GET["name"];

	$objEditImg = new Products();
	$objEditImg->setEditImg($idImg,$name);
	echo "<script>
	    alert('Imagen eliminada con exito');
	    location.href='editImgProducts.php?idProduct=$id';
	</script>";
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
	<link rel="stylesheet" type="text/css" href="../../css/dropzone.css">
	<!-- IMAGES -->
	<link href="http://netdna.bootstrapcdn.com/bootstrap/3.3.2/css/bootstrap.min.css" rel="stylesheet">
	<link href="../../css/fileinput.min.css" media="all" rel="stylesheet" type="text/css" />
	<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
	<script src="../../js/fileinput.min.js" type="text/javascript"></script>
	<script src="http://netdna.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js" type="text/javascript"></script>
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
				<h2>ADMINISTRAR IMAGENES</h2>
			</div>
			<div class="float">
				<div class="center">
					<div class="filterMenu">
						<a href="index.php" target="_self">
							<div class="btnNav" style="float:left;"><i class="fa fa-arrow-left"></i> VOLVER</div>
						</a>
					</div>
					<form action="" method="post" enctype="multipart/form-data" >
						<div class="contentForm">
							<div class="conntentLabelForm"><b>Im&aacute;genes del Producto</b></div>
							<?php
			                    echo "<div id=\"formContent\">";
			                ?>
			                <!-- id news post -->
			                <input name="idNews" type="text" value="<?php echo $idNews; ?>" style="display:none;" />
			                <div class="contentEditImage">
			                    <?php
			                    $objProd = new Products();
								$result = $objProd->getImgProducts($idProduct);
								$directory = "../../images/products/"; 
			                    while ($rowImg = $result->fetchObject()) {
			                    	$id_uploads = $rowImg->id_imgproducts;
			                        $productId_imgproducts = $rowImg->productId_imgproducts;
									$file = $rowImg->name_imgproducts;
									if (strpos($file,"small")) {
										$file_uploads=$file;
										$url=$directory.$file_uploads;
				                        echo "
				                        <div class=\"image-edit\">
				                            <a href='editImgProducts.php?idImg=$id_uploads&id=$productId_imgproducts&name=$file_uploads' target='_self'>
				                                <div class='iconDelete' title='Eliminar Imagen'></div>
				                            </a>
				                            <img src='$url' alt='$file_uploads' width='200'>
				                        </div>";
									}
									else
									{
										$file_uploads="";
									}
			                    }
			                    ?>  
			                </div>
			                <?php
			                if (!empty($date) && !empty($title) && !empty($descr)) {
			                    echo "<div id=\"dropOnLoad\">";
			                }
			                else
			                {
			                    echo "<div id=\"dropOnLoad\">";
			                }
			                ?>
			                    <?php
			                        echo "<h2 style=\"font-size:22px; color:#333;\">AGREGAR NUEVAS IMAGENES<small> (Tamaño maximo 3Mb cada imagen)</small></h2>";
			                    ?>
			                    <div class="dropzone" action="upload.php" style="border: 1px solid #e5e5e5; min-height: 300px;" id="dropzone"></div>
			                        <div class="form-group" style="margin-top:25px; margin-left:250px;">
			                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
			                            </div>
			                        </div>
			                	</div>
			                <!-- -->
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
<?php 	
$directory = "../../images/products/";  
?>
<!-- dropzone -->
        <script src="../../js/dropzone/dropzone.js"></script>
        <script type="text/javascript">
        $(document).ready(function()
        {
            Dropzone.autoDiscover = false;
            $("#dropzone").dropzone({
                url: "upload.php",
                addRemoveLinks: true,
                maxFileSize: 10,
                dictResponseError: "Ha ocurrido un error en el server",
                acceptedFiles: 'image/*,.jpeg,.jpg,.png,.gif,.JPEG,.JPG,.PNG,.GIF,.rar,application/pdf,.psd',
                complete: function(file)
                {
                    if(file.status == "success")
                    {
                        //alert("El siguiente archivo ha subido correctamente: " + file.name);
                    }
                },
                error: function(file)
                {
                    alert("Error subiendo el archivo " + file.name);
                },
                removedfile: function(file, serverFileName)
                {
                    var name = file.name;
                    //alert(name);
                    $.ajax({
                        type: "GET",
                        url: "upload.php?delete=true",
                        data: "filename="+name,
                        success: function(data)
                        {
                            var json = JSON.parse(data);
                            if(json.res == true)
                            {
                                var element;
                                (element = file.previewElement) != null ? 
                                element.parentNode.removeChild(file.previewElement) : 
                                false;
                                //alert("El elemento fué eliminado: " + name); 
                            }
                        }
                    });
                }
            });
        });
        </script>
</body>
</html>