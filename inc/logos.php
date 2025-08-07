<?php
$path = 'images/logos';
$limit = 100; # Cuantas imáenes se mostraran por pagina
//$limit_file = 5; # Imágenes a mostrar por linea en la tabla
//$multi = false; #Poner a true si quieres usar subcarpetas

function view_gallery($folder){
	    global $limit, $limit_file, $multi, $path;
	    $desde;
	    $hasta;
	    //$list = Array();
	    $listZoom = Array();
	    # Recorremos los ficheros que hay en el directorio y cogemos solamente aquellos cuya extensión
	    # sea jpg, gif y png y la guardamos en una lista
	    //$images = glob("$path/*",  GLOB_BRACE);
	    $image = glob("$path/*",  GLOB_BRACE);
	    if ($image){
	        if ($image){
	            // GUARDO IMAGENES ZOOM EN ARRAY
	            foreach($image as $images) {
	                if (preg_match("#([\w\s]+)\.(gif|GIF|jpg|JPG|png|PNG)#is",$images)){
	                    $list[] = $images;
	                }
	            }
	        }
	        
	        //var_dump($imagesZoom);
	        # Contamos el total de elementos en la lista
	        $total = count($list);
	        if ($total > 0){
	            $paginas = ceil($total/$limit);
	            if (!isset($_GET['pg'])){
	                $desde = 0;
	                $hasta = $desde + $limit;
	            }else if((int)$_GET['pg'] > ($paginas-1)){
	                # Si pg es mayor que el total de paginas se muestra un error
	                print "<b>No existe esta pagina en la galería</b>
	                <a href='index.php'>Volver a la galería</a>";
	                die();
	            }else{
	                $desde = (int)$_GET['pg'];
	            }
	            # Y generamos los enlaces con los thumbnails
	            $n = 0;
	            for ($i=($desde*$limit);($i<=$total) && ($i<($desde*$limit)+$limit);$i++){
	            # Comprobamos si existe en la lista una llave con el valor actual de $i para evitar errores
	                if(array_key_exists($i, $list)){
	                    $list[$i]=utf8_encode($list[$i]);
	                    print "<div class='contentLogosClientes mbt-hover'>";
							if ($list[$i]=="images/logos/stahlwille.jpg") {
	                    		echo "
		                    	<div class=\"mbt-tooltip\">
								    <p>
								    Por m&aacute;s de 150 a&ntilde;os, la marca STAHLWILLE ha representado un constante impulso a la perfecci&oacute;n. El fundador de la empresa, Eduard Wille, estableci&oacute; el principio rector que ha sido constantemente aplicado por nuestro personal desde entonces: desarrollar y producir las mejores herramientas posibles para y con el cliente.
								    </p>
								</div>";
							}
							if ($list[$i]=="images/logos/usatco.png") {
	                    		echo "
		                    	<div class=\"mbt-tooltip\">
								    <p>
								    US Air Tool Company (tambi&eacute;n conocida como USATCO) ha sido una empresa familiar y operada desde 1951. El fundador de USATCO, Joseph Percz, comenz&oacute; la empresa en el s&oacute;tano de su casa reparando el excedente de herramientas de aviones. Ahora somos un fabricante estadounidense y distribuidor mundial de herramientas de alta calidad para la industria de la aviaci&oacute;n con oficinas en Nueva York, California. Adem&aacute;s, desde el comienzo de la era del constructor en la d&eacute;cada de 1970, USATCO ha estado proporcionando herramientas y equipos a los artesanos de todo el mundo que construyen y vuelan sus propios aviones. Estos \"artistas de chapa\" ahora est&aacute;n volando miles de aviones construidos y mantenidos con las herramientas de USATCO.
								    </p>
								</div>";
							}
							if ($list[$i]=="images/logos/pan-american-tool.jpg") {
	                    		echo "
		                    	<div class=\"mbt-tooltip\">
								    <p>
								    Pan American Tool Corporation fue fundada en 1986 para suministrar herramientas especializadas de corte de metal de precisi&oacute;n expresamente para la aviaci&oacute;n y las industrias aeroespaciales. Desde sus modestos comienzos como proveedor familiar de herramientas de precisi&oacute;n para aeronaves, la Compa&ntilde;&iacute;a ha surgido como un est&aacute;ndar global para la calidad y el valor de los productos, el conocimiento de las aplicaciones y la capacidad de respuesta a las necesidades de los clientes para una gran variedad de aplicaciones cr&iacute;ticas, Negocios, aviaci&oacute;n comercial y militar.
								    </p>
								</div>";
							}
						echo "
	                    	<div class='centerImg'>
	                    		<img src='thumb.php?img=$list[$i]' style='height:auto;'/>
	                    	</div>
	                    </div>
	                    ";
	                    $n++;
	                    if ($n == $limit_file){
	                        print "</tr>\n<tr>\n";
	                        $n = 0;
	                    }
	                }
	            }
	            print "\n<p class=\"float\">";

	            //print "</p>\nHay un total de $total imagen(es) en $paginas paginas(s)";
	        }else{
	            print "No hay ninguna imagen en $path, están dañadas o no están soportadas";
	        }
	    }else{
	        print "No hay ninguna imagen en $path, están dañadas o no están soportadas";
	    }
	}

	if (is_dir($path)){
	    if ($multi == false){
	        if (!isset($_GET['gal'])){
	            view_gallery($path);
	        }else{
	            print 'Esta galería no existe';
	        }
	    }else if ($multi == true){
	        if (!isset($_GET['gal'])){
	            $folders = glob("$path/*", GLOB_ONLYDIR);
	            if ($folders){
	                foreach($folders as $folder) {
	                    $folder = preg_replace("/$path\//" ,'', $folder);
	                    print "<a href=\"?gal=$folder\">" . $folder . "</a><br />\n";
	                }
	            }else{
	                print "$path no contiene ninguna subcarpeta";
	            }
	        }else{
	            $dir = $path.'/'.$_GET['gal'];
	            view_gallery($dir);
	        }
	    }
	}else{
	    print "$path no es un directorio";
	}
?>