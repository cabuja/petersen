<?php 
$categorias=$_GET["cat"];
$url = $title_articulo;
// mostramos la url terminada 
$url_full= "products?cat=".$categorias."&/" . urls_amigables($url);
//$id_empresas = base64_encode($idcat);
//include "functions/url_amigables.php";
//$url_full= "?cat=".$categorias."&/". urls_amigables($url) . "/";

if ($paginaActual!=1)
{
        $anterior=$paginaActual - 1;
        $link="$url_full&pagina=$anterior";
        	echo "<div class='btnAtras'
        		onclick=\"location.href='$link';\">
        		<i class='fa fa-arrow-left'></i>";
        	echo "</div>";
}
for ($i=1;$i<=$cantPaginas;$i++) 
{
        if ($i==$paginaActual) {
                echo "<div class='btnPagActual'>";
                        echo "<b>$i</b>";
		echo "</div>";
                
        } else
        {
                $link="$url_full&pagina=$i";
        	echo "<div class='btnPag' onclick=\"location.href='$link';\">
			<b>$i</b>";
        	echo "</div>";
        }
}

if ($paginaActual!=$cantPaginas)
{
        $sgte=$paginaActual + 1;
        $link="$url_full&pagina=$sgte";
        	echo "<div class='pagSig' onclick=\"location.href='$link';\">
        		<i class='fa fa-arrow-right'></i>";
        	echo "</div>";
}
   
?>