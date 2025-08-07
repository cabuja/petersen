<?php
session_start();
include "../../get/getAccess.php";
?>
<!DOCTYPE html>
<html>
<head>
	<title>MB Products</title>
	<meta charset="utf-8" />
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
<script type="text/javascript" src="js/ajax.js"></script>
<script type="text/javascript">
	var xhr=null;
    var xhrl=null;
    function action(accion,id){
        xhr=getXHR();
        xhr.open('GET','inc/setCategories.php?accion='+accion+'&id='+id);
        xhr.onreadystatechange=callbackpart; //cuando cambie la propiedad readychanged llama a callback
        xhr.send();

    }

	function callbackpart(){
		if(xhr.readyState==1)
		{
		    //var cargando=document.getElementById('cargando'); 
		    //cargando.style.display = "block"; 
		    //contenedor.style.background = "url('/cargador-ajax.gif') no-repeat center"; 

		} else {  

			if (xhr.readyState==4) { // Readystate 4 significa que ya acabó de cargarlo 
			    //var cargando=document.getElementById('cargando'); 
			        //cargando.style.display = "none"; 
			    if(xhr.status==200){
			    	//var rutas=document.getElementById('rutas');
	                //rutas.innerHTML=xhr.responseText;
	                var categories=document.getElementById('categories');
	                categories.innerHTML=xhr.responseText;
	            }
	        }
	    }
	}
</script>
<style type="text/css" media="screen">
	ul#menu_arbol, ul#menu_arbol ul {
     list-style-type: none;
     background: url(images/linea_vertical.gif) repeat-y;
  }
ul#menu_arbol li {
     padding: 0 10px;
     text-align: left;
     background: url(images/nodo.gif) no-repeat;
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
<script type="text/javascript">
	function confirmDelete()
	{
	var agree=confirm("Esta seguro de eliminar la Categoria?");
	if (agree)
		return true ;
	else
		return false ;
	}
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
				<h2>ADMINISTRAR CATEGORIAS</h2>
			</div>
			<div class="float">
				<div class="filterMenu">
					<div class="contentSubMenu">
						<?php
						include "menu/mnuCategories.php";
						?>
					</div>
				</div>
				<div class="contentList" style="min-height: 500px;">
					<div class="contentHeaderList">
						<div class="headerList" style="width:100%;">Categorias y Subcategorias</div>
					</div>
					<?php 
					//include "inc/setCategories.php";
					?>
					<!-- CATEGORIAS -->
					<div id="categories">
						<?php
						include "get/getCategories.php";
						?>
					</div>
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