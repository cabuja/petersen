<?php
session_start();
include "../../get/getAccess.php";
include "../../class/News.class.php";
$idGetNews = $_GET["idNews"];
$idNews = $_POST["idNews"];

if (!empty($idNews)) {
    $objUpdNews= new News();
    $idNews=$_POST["idNews"];
    $objUpdNews->setUpdNews($idNews);
    echo "<script>alert('Noticia actualizada con exito')</script>";
}
if (!empty($idGetNews)) {
	$objNews = new News();
	$result = $objNews->getIdNews($idGetNews);
	if ($row = $result->fetchObject()) {
		include_once "../../functions/formatDate.php";
		$id_news = $row->id_news;
		$newsId_news = $row->newsId_news;
		$name_news = $row->name_news;
		$txt_news = $row->txt_news;
		$separador="-";
		$fecha_news = $row->fecha_news;
		$link_news = $row->link_news;
		$type_news = $row->type_news;
		$updNews_news = $row->updNews_news;
		$since_news = $row->since_news;
		$until_news = $row->until_news;
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>MB Noticia</title>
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
				<h2>EDITAR NOTICIA</h2>
			</div>
			<div class="float">
				<div class="center">
					<div class="filterMenu">
						<a href="index.php" target="_self">
							<div class="btnNav" style="float:left;"><i class="fa fa-arrow-left"></i> VOLVER</div>
						</a>
					</div>
					<form action="" method="post">
						<input type="text" name="idNews" value="<?php echo $newsId_news; ?>" 
						style="display:none;"/>
						<div class="contentForm">
							<div class="divFormResponsive">
								<div class="conntentLabelForm">Titulo *</div>
									<div class="contentFormInput">
										<input type="text" name="nameNews" value="<?php echo $name_news; ?>" placeholder="Ingrese Titulo" 
										required />
									</div>
								</div>
			
								<div class="divFormResponsive">
									<div class="conntentLabelForm">Fecha de la Noticia</div>
									<div class="contentFormInput">
										<input type="date" name="dateNews"
										value="<?php echo $fecha_news; ?>" placeholder="Ingrese Fecha Noticia" required />
									</div>
								</div>

								<div class="divFormResponsive">
									<div class="conntentLabelForm">Publicar desde</div>
									<div class="contentFormInput">
										<input type="date" name="dateDesdeNews" 
										value="<?php echo $since_news; ?>" placeholder="Ingrese Fecha Desde" />
									</div>
								</div>

								<div class="divFormResponsive">
									<div class="conntentLabelForm">Publicar hasta</div>
									<div class="contentFormInput">
										<input type="date" name="dateHastaNews" 
										value="<?php echo $until_news; ?>"  placeholder="Ingrese Fecha Desde" />
									</div>
								</div>

								<div class="float">
									<textarea name="description" class="ckeditor" id="editor1" required>
										<?php echo $txt_news; ?>
									</textarea>
								</div>
							</div>
							
							<div class="contentFormInput">
								<div class="btnSend">
									<button type="submit">GUARDAR NOTICIA&nbsp;<i class="fa fa-check" aria-hidden="true"></i></button>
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