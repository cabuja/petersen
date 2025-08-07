<?php 

if ($paginaActual!=1)
{
        $anterior=$paginaActual - 1;
        $link="?pagina=$anterior";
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
                $link="?pagina=$i";
        	echo "<div class='btnPag' onclick=\"location.href='$link';\">
			<b>$i</b>";
        	echo "</div>";
        }
}

if ($paginaActual!=$cantPaginas)
{
        $sgte=$paginaActual + 1;
        $link="?pagina=$sgte";
        	echo "<div class='pagSig' onclick=\"location.href='$link';\">
        		<i class='fa fa-arrow-right'></i>";
        	echo "</div>";
}
   
?>