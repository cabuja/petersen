<?php  
	function arbol( $padre, $nivel ){
    $nivel++;
    $objCat = new Categories();
    //$r = mysql_query( "SELECT * FROM categorias where padre ='$padre' " );
	$result = $objCat->getCategories($padre);

        //while( $rs = mysql_fetch_assoc( $r ) ){
        while ($row = $result->fetchObject()){

        	$id_categories = $row->id_categories;
    		$name_categories = utf8_encode($row->name_categories);
    		$parentId_categories = $row->parentId_categories;

    		if ($nivel=='0') {
    			$sum = 0;
    		} else {
    			$sum = 0;
    		}

            //echo str_pad($name_categories, strlen($name_categories)+($nivel.$sum), "_", STR_PAD_LEFT). "&nbsp;&nbsp;<input type='checkbox' name='categoria[]' value='$id_categories'><br>";
            /*
            if ($nivel==1) {
            	$subCat .="";
            }

            else {
            	$subCat .="----";
            }
            
            echo $subCat.$name_categories."<br>";
    		*/

            if ($nivel==0) {
            	echo "<div style='width:100%; float:left; margin-left:10px;'><b>$name_categories</b></div>";
            }
            if ($nivel==1) {
            	echo "<div style='width:100%; float:left; margin-left:50px; font-size:14px;'><b>$name_categories</b></div>";
            }
            if ($nivel==2) {
            	echo "<div style='width:100%; float:left; margin-left:90px; font-size:14px;'>$name_categories 
            		&nbsp;&nbsp;<a onclick='return eliminar(this);' href='?accion=del&id=$id_categories'><i class=\"fa fa-trash-o\" style='color:red;'></i></a>&nbsp;&nbsp;
    	        	&nbsp;&nbsp;&nbsp;&nbsp;<a href='?accion=edt&id=$id_categories'><i class=\"fa fa-pencil\" style='color:#8BC34A;'></i></a>&nbsp;&nbsp;
    	        	<a href='?accion=add&id=$id_categories'><i class=\"fa fa-plus-circle\" style='color:#1565C0;'></i></a>
            	</div>";
            }
            if ($nivel==3) {
            	echo "<div style='width:100%; float:left; margin-left:130px; font-size:14px;'>$name_categories
            		&nbsp;&nbsp;<a onclick='return eliminar(this);' href='?accion=del&id=$id_categories'><i class=\"fa fa-trash-o\" style='color:red;'></i></a>&nbsp;&nbsp;
    	        	&nbsp;&nbsp;&nbsp;&nbsp;<a href='?accion=edt&id=$id_categories'><i class=\"fa fa-pencil\" style='color:#8BC34A;'></i></a>&nbsp;&nbsp;
    	        	<a href='?accion=add&id=$id_categories'><i class=\"fa fa-plus-circle\" style='color:#1565C0;'></i></a>
            	</div>";
            }
            if ($nivel==4) {
            	echo "<div style='width:100%; float:left; margin-left:170px; font-size:14px;'>$name_categories
            		&nbsp;&nbsp;<a onclick='return eliminar(this);' href='?accion=del&id=$id_categories'><i class=\"fa fa-trash-o\" style='color:red;'></i></a>&nbsp;&nbsp;
    	        	&nbsp;&nbsp;&nbsp;&nbsp;<a href='?accion=edt&id=$id_categories'><i class=\"fa fa-pencil\" style='color:#8BC34A;'></i></a>&nbsp;&nbsp;
    	        	<a href='?accion=add&id=$id_categories'><i class=\"fa fa-plus-circle\" style='color:#1565C0;'></i></a>
            	</div>";
            }
            if ($nivel==5) {
            	echo "<div style='width:100%; float:left; margin-left:210px; font-size:14px;'>$name_categories
            		&nbsp;&nbsp;<a onclick='return eliminar(this);' href='?accion=del&id=$id_categories'><i class=\"fa fa-trash-o\" style='color:red;'></i></a>&nbsp;&nbsp;
    	        	&nbsp;&nbsp;&nbsp;&nbsp;<a href='?accion=edt&id=$id_categories'><i class=\"fa fa-pencil\" style='color:#8BC34A;'></i></a>&nbsp;&nbsp;
    	        	<a href='?accion=add&id=$id_categories'><i class=\"fa fa-plus-circle\" style='color:#1565C0;'></i></a>
            	</div>";
            }
             if ($nivel==6) {
            	echo "<div style='width:100%; float:left; margin-left:250px; font-size:14px;'>$name_categories
            		&nbsp;&nbsp;<a onclick='return eliminar(this);' href='?accion=del&id=$id_categories'><i class=\"fa fa-trash-o\" style='color:red;'></i></a>&nbsp;&nbsp;
    	        	&nbsp;&nbsp;&nbsp;&nbsp;<a href='?accion=edt&id=$id_categories'><i class=\"fa fa-pencil\" style='color:#8BC34A;'></i></a>&nbsp;&nbsp;
    	        	<a href='?accion=add&id=$id_categories'><i class=\"fa fa-plus-circle\" style='color:#1565C0;'></i></a>
            	</div>";
            }

            arbol($id_categories, $nivel);
        } $result=NULL;
    }
$nivel = 0;
arbol( 0, $nivel );
?>