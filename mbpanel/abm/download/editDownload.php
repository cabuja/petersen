<?php
session_start();
include "../../get/getAccess.php";
include "../../class/Download.class.php";
$idDownload = $_GET["idDownload"];

if (!empty($_POST["nameNews"])) {
    $objUpd = new Download();
    $downloadId=$_POST["downloadId"];
    $objUpd->setUpdDownload($downloadId);
    //$_SESSION["GUID"] = $GUID;
    echo "<script>alert('Datos actualizados con exito')</script>";
}
if (!empty($idDownload)) {
	$obj = new Download();
	$result = $obj->getIdDownload($idDownload);
	if ($row = $result->fetchObject()) {
		$id_download = $row->id_download;
		$downloadId_download = $row->downloadId_download;
		$name_download = $row->name_download;
		$date_download = $row->date_download;
		$state_download = $row->state_download;
		$txt_download = $row->txt_download;
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>MB Download</title>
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
				<h2>EDITAR DATOS DEL ARCHIVO</h2>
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
							<input type="text" name="downloadId"
									value="<?php echo $downloadId_download; ?>" style="display: none;" />

							<div class="divFormResponsiveCol2">
								<div class="conntentLabelForm">Titulo *</div>
								<div class="contentFormInput">
									<input type="text" name="nameNews" placeholder="Ingrese Titulo"
									value="<?php echo $name_download; ?>"
									required />
								</div>
							</div>
		
							<div class="divFormResponsiveCol2">
								<div class="conntentLabelForm">Fecha</div>
								<div class="contentFormInput">
									<?php //$hoy = date("Y-m-d"); ?>
									<input type="date" name="date"  placeholder="Ingrese Fecha"
									value="<?php echo $date_download; ?>"
									required />
								</div>
							</div>
							<div class="float">
								<textarea name="description" class="ckeditor" id="editor1" required><?php echo $txt_download; ?></textarea>
							</div>
							<div class="contentFormInput">
								<div class="btnSend">
									<button type="submit">ACTUALIZAR&nbsp;<i class="fa fa-check" aria-hidden="true"></i></button>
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