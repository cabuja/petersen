<?php
include_once("functions/url_amigables.php");
$objCat = new Categories();
$resultado = $objCat->getCategoriesFull();

//create a multidimensional array to hold a list of menu and parent menu
$menu = array(
	'menus' => array(),
	'parent_menus' => array()
);

//build the array lists with data from the menu table
while($rowCat = $resultado->fetch()){
	$id_categories = $rowCat['categoriesId_categories'];
	$name_categories = $rowCat['name_categories'];
	$parentId_categories = $rowCat['parentId_categories'];
 	$url = $name_categories;
	$menu['menus'][$id_categories] = $rowCat;
	//creates entry into parent_menus array. parent_menus array contains a list of all menus with children
	$menu['parent_menus'][$parentId_categories][] = $id_categories;
}

// Create the main function to build milti-level menu. It is a recursive function.	
function buildMenu($parent, $menu) {
	$html = "";
	if (isset($menu['parent_menus'][$parent])) {
		$html .= "<ul>";
		foreach ($menu['parent_menus'][$parent] as $menu_id) {
			$categoriesId_categories=$menu['menus'][$menu_id]['categoriesId_categories'];
			$categoriesId_categories=base64_encode($categoriesId_categories);
			$url_full= "products?cat=".$categoriesId_categories."&/" . urls_amigables($url);
			if (!isset($menu['parent_menus'][$menu_id])) {
				$html .= "<li><a href='" . $url_full . "'>" . $menu['menus']
				[$menu_id]['name_categories'] . "</a></li>";
			}
			if (isset($menu['parent_menus'][$menu_id])) {
				$html .= "<li><a href='" . $url_full . "'>" . $menu['menus'][$menu_id]['name_categories'] . "</a>";
				$html .= buildMenu($menu_id, $menu);
				$html .= "</li>";
			}
		}
		$html .= "</ul>";
	}
	return $html;
}
?>