<div class="contentPages">
<?php 
if ($paginaActual!=1)
{
        $anterior=$paginaActual - 1;
        //$link="onclick=\"getListProducts('$search','$cat','$anterior')\"";
        	echo "<div class='btnAtras' onClick='getList(\"$search\",\"$state\",\"$anterior\");'>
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
                //$link="onclick=\"getListProducts('$search','$cat','$i')\"";
        	echo "<div class='btnPag' onClick='getList(\"$search\",\"$state\",\"$i\");'>
			<b>$i</b>";
        	echo "</div>";
        }
}

if ($paginaActual!=$cantPaginas)
{
        $sgte=$paginaActual + 1;
        //$link="onclick=\"getListProducts('$search','$cat','$sgte')\"";
        	echo "<div class='pagSig' onClick='getList(\"$search\",\"$state\",\"$sgte\");'>
        		<i class='fa fa-arrow-right'></i>";
        	echo "</div>";
}
?>
</div>