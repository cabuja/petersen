<?php
session_start();
$idProduct=$_GET["productId"];
include "../../../get/getAccess.php";
include "../../../class/Products.class.php";
$objDelProd=new Products();
// ELIMINO EL ARTICULO
$objDelProd->delIdProducts($idProduct);
// ELIMINO LAS IMAGENES DEL ARTICULO
$rsGetProdImg=$objDelProd->getImgProducts($idProduct);
while ($rowImgProd=$rsGetProdImg->fetchObject()) {
    $fileName=$rowImgProd->name_imgproducts;
    $objDelProd->delFullProductImg($fileName);
}
// ELIMINO LAS CATEGORIAS RELACIONADAS DEL ARTICULO
$objDelProd->delProductCategories($idProduct);
echo "<script>alert('Producto eliminado con exito');</script>";

if (!empty($_SESSION["search"])) {
    $search=$_SESSION["search"];
}
if (!empty($_SESSION["page"]) AND $_SESSION["page"]!="undefined") {
    $page=$_SESSION["page"];
}
if (!empty($_SESSION["cat"]) AND $_SESSION["cat"]!="undefined") {
    $cat=$_SESSION["cat"];
    include "../../../class/Categories.class.php";
    $objCat=new Categories();
    $rsCat=$objCat->getCategoryIdCategories($cat);
    $rowCat=$rsCat->fetchObject();
    $name_categories=$rowCat->name_categories;
    echo "
    <div class=\"nameFilter\">
        <p><i class=\"fa fa-angle-right\" aria-hidden=\"true\"></i> $name_categories</p>
    </div>";
}
echo "<div class='contenedor'>";
echo "
<div class='filaPar' id='headerList'>
    <div class='columna headColumn'></div>
    <div class='columna headColumn'>C&oacute;digo</div>
    <div class='columna headColumn'>Nombre</div>
    <div class='columna headColumn'>Stock</div>
    <div class='columna headColumn'>Pre Venta</div>
    <div class='columna headColumn'>Pre Compra</div>
    <div class='columna headColumn alignRight'>Precio</div>
    <div class='columna headColumn'></div>
    <div class='columna headColumn'></div>
    <div class='columna headColumn'></div>
</div>";
$objProd = new Products();
$result = $objProd->getProducts($search,$cat,$page);

$paginaActual = $objProd->paginaActual;
$cantPaginas = $objProd->cantPaginas;
$regsPorPagina = $objProd->regsPorPagina;

$CantRow = $objProd->row; 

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
    //$precio_products = number_format($precio_products,0,',','');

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
echo "</div>";
include "../page.php";
?>