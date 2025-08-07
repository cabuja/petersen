<?php
$acc = $_GET["accion"];
$id = $_GET["id"];

if ($acc=="edt") {
	include_once "../../../class/Categories.class.php";
}
else
{
	include_once "../../class/Categories.class.php";
}
$objCatFilter = new Categories();
if ($acc=="add") {
	$rsCatId=$objCatFilter->getCategoryIdCategories($id);

	 if ($row = $rsCatId->fetchObject()){
	 	$name_categories = utf8_encode($row->name_categories);
	 }

	echo "<form method='post' action=''>";
		echo "<hr><br>Agregar Categoria para&nbsp;<b>$name_categories</b>&nbsp;<input type='text' name='categoria'  class='inputEditCat'/>&nbsp;&nbsp;<input type='submit' value='AGREGAR' class='btnSendCat'/>";
		echo "<br><input type='text' name='idCat' value='$id' style='display:none;'/><br><hr>";
	echo "</form>";
}

if ($acc=="edt") {

	$rsCatId=$objCatFilter->getIdCategories($id);

	 if ($row = $rsCatId->fetchObject()){
	 	$name_categories = utf8_encode($row->name_categories);
	 }

	echo "<form method='post' action=''>";
		echo "<hr><br>Actualizar Categoria <input type='text' name='updateCat' value='$name_categories' class='inputEditCat'/>&nbsp;&nbsp;<input type='submit' value='GUARDAR' class='btnSendCat'/>";
		echo "<br><input type='text' name='idCat' value='$id' style='display:none;'/><br><hr>";
	echo "</form>";
}

if ($_POST["updateCat"]!="") {
	$updateCat = $_POST["updateCat"];
	$idCat = $_POST["idCat"];

	$categoria = $_POST["categoria"];
	$idCat = $_POST["idCat"];

	$rsCatId=$objCatFilter->setUpdCategories($idCat,$updateCat);
	echo "<script>alert('Categoria actualizada con exito');location.href='index.php';</script>";
}

if ($acc=="del") {
	$idCat = $_GET["id"];
	$rsCatId=$objCatFilter->setDelCategories($idCat);
	echo "<script>alert('Categoria eliminada con exito');location.href='index.php'</script>";
}

if ($_POST["categoria"]!="") {
	$categoria = $_POST["categoria"];
	$idCat = $_POST["idCat"];

	$rsCatId=$objCatFilter->setAddCategories($idCat,$categoria);
	echo "<script>alert('Categoria agregada con exito');location.href='index.php'</script>";
}
?>