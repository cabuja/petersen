<?php
include "inc/setCategories.php";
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
        if ($nivel==0) {
            $class = "NivelPrincipal";
        }
        else {
            $class = "Nivel";
        }
        echo str_repeat( "\t" , $nivel + 1 ),
        '<li class="',$class,'">',utf8_encode($menuItem['name']), '&nbsp;&nbsp;
            &nbsp;&nbsp;<a href="#" onclick="action(\'edt\',\'',$id,'\')"  title="Editar Categoria"><i class="fa fa-pencil" style="color:#8BC34A;"></i></a>
            &nbsp;&nbsp;<a href="?accion=add&id=', $menuItem['catId'], '" title="Agregar SubCategoria"><i class="fa fa-plus-circle" style="color:#1565C0;"></i></a>
            &nbsp;&nbsp;&nbsp;&nbsp;<a onclick="return confirmDelete(this);" href="?accion=del&id=', $menuItem['id'], '" title="Borrar Categoria"><i class="fa fa-trash-o" style="color:red;"></i></a>' , PHP_EOL;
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
        echo "<br>NO HAY CATEGORIAS INGRESADAS";
    }
?>