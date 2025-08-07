<?php
session_start();
include "../../get/getAccess.php";
include "../../class/Task.class.php";
$id = $_GET["id"];

if (!empty($_POST["name"]) && !empty($_POST["description"])) {
    $objUpd= new Task();
    $taskId=$_POST["taskId"];
    $objUpd->setUpdTask($taskId);
    //$_SESSION["GUID"] = $GUID;
    echo "<script>alert('Tarea actualizada con exito')</script>";
}
if (!empty($id)) {
	$obj = new Task();
	$result = $obj->getIdTask($id);
	if ($row = $result->fetchObject()) {
		$id_task = $row->id_task;
		$guid_task = $row->guid_task;
		$title_task = $row->title_task;
		$text_task = $row->text_task;
		$date_task = $row->date_task;
		$lastUpdate_task = $row->lastUpdate_task;
		$state_task = $row->state_task;
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>MB Task</title>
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
				<h2>EDITAR TAREA</h2>
			</div>
			<div class="float">
				<div class="center">
					<div class="filterMenu">
						<a href="index.php" target="_self">
							<div class="btnNav" style="float:left;"><i class="fa fa-arrow-left"></i> VOLVER</div>
						</a>
					</div>
					<form action="" method="post">
						<input type="text" name="taskId" value="<?php echo $guid_task ?>" hidden>
						<div class="contentForm">
							<div class="divForm">
								<div class="conntentLabelForm">Fecha</div>
								<div class="contentFormInput">
									<input type="date" name="dateTask" value="<?php echo $date_task; ?>"  placeholder="Ingrese Fecha" required />
								</div>
							</div>
							<div class="divForm">
								<div class="conntentLabelForm">Titulo de la tarea *</div>
								<div class="contentFormInput">
									<input type="text" name="name" placeholder="Ingrese Titulo" 
									value="<?php echo $title_task; ?>"
									required />
								</div>
							</div>
							<div class="divForm">
								<div class="conntentLabelForm">Estado</div>
								<div class="contentFormInput">
									<select name="state">
										<?php 
										if ($state_task==1) {
											echo "<option value='1' selected>A desarrollar</option>";
											echo "<option value='2'>En proceso actualmente</option>";
											echo "<option value='3'>Finalizada</option>";
										}
										if ($state_task==2) {
											echo "<option value='1'>A desarrollar</option>";
											echo "<option value='2' selected>En proceso actualmente</option>";
											echo "<option value='3'>Finalizada</option>";
										}
										if ($state_task==3) {
											echo "<option value='1'>A desarrollar</option>";
											echo "<option value='2'>En proceso actualmente</option>";
											echo "<option value='3' selected>Finalizada</option>";
										}
										?>
										
									</select>
								</div>
							</div>

							<div class="float">
								<textarea name="description" class="ckeditor" id="editor1" required><?php echo $text_task; ?></textarea>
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
</html>