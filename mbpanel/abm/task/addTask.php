<?php
session_start();
$_SESSION["GUID"]="";
include "../../get/getAccess.php";
include "../../class/Task.class.php";
$name = $_POST["name"];
$description = $_POST["description"];

if (!empty($name) && !empty($description)) {
    $objAddTask = new Task();
    $GUID = $objAddTask->setTask();
    //$_SESSION["GUID"] = $GUID;
	echo "<script>alert('Tarea Ingresada con exito')</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>MB Tareas</title>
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
				<h2>ALTA DE TAREA</h2>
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
							<div class="divFormResponsiveCol2">
								<div class="conntentLabelForm">Fecha</div>
								<div class="contentFormInput">
									<?php $hoy = date("Y-m-d"); ?>
									<input type="date" name="dateTask" value="<?php echo $hoy; ?>"  placeholder="Ingrese Fecha" required />
								</div>
							</div>
							<div class="divFormResponsiveCol2">
								<div class="conntentLabelForm">Titulo de la tarea *</div>
								<div class="contentFormInput">
									<input type="text" name="name" placeholder="Ingrese Titulo" 
									required />
								</div>
							</div>

							<div class="float">
								<div class="conntentLabelForm">Descripci&oacute;n *</div>
								<textarea name="description" class="ckeditor" id="editor1" required></textarea>
							</div>

							<div class="contentFormInput">
								<div class="btnSend">
									<button type="submit">GUARDAR TAREA&nbsp;<i class="fa fa-check" aria-hidden="true"></i></button>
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
</html>