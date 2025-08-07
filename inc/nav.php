<ul>
	<?php
	if ($_SERVER['SCRIPT_NAME']=="/mbpanel/index.php") {
		echo "<li class='btnHover'><i class=\"fa fa-home\" aria-hidden=\"true\"></i></li>";
	}
	else
	{
		echo "<li onclick=\"location.href='index.php';\"><i class=\"fa fa-home\" aria-hidden=\"true\"></i></li>";
	}

	if ($_SERVER['SCRIPT_NAME']=="/mbpanel/noticias.php") {
		echo "<li class='btnHover'>NOTICIAS</li>";
	}
	else
	{
		echo "<li onclick=\"location.href='noticias';\">NOTICIAS</li>";
	}

	if ($_SERVER['SCRIPT_NAME']=="/mbpanel/catalogos.php") {
		echo "<li class='btnHover'>CATALOGOS</li>";
	}
	else
	{
		echo "<li onclick=\"location.href='catalogos';\">CATALOGOS</li>";
	}

	if ($_SERVER['SCRIPT_NAME']=="/mbpanel/products.php") {
		echo "<li class='btnHover'>PRODUCTOS</li>";
	}
	else
	{
		echo "<li onclick=\"location.href='products';\">PRODUCTOS</li>";
	}

	if ($_SERVER['SCRIPT_NAME']=="sobre-nosotros.php") {
		echo "<li class='btnHover'>SOBRE NOSOTROS</li>";
	}
	else
	{
		echo "<li onclick=\"location.href='sobre-nosotros';\">SOBRE NOSOTROS</li>";
	}
	

	if ($_SERVER['SCRIPT_NAME']=="/mbpanel/contacto.php") {
		echo "<li class='btnHover'>CONTACTO</li>";
	}
	else
	{
		echo "<li onclick=\"location.href='contacto';\">CONTACTO</li>";
	}
	?>
	<div class="socialIcon facebook"
	onclick="window.open('https://www.facebook.com/albertopetersensrl','_blank');"><i class="fa fa-facebook" aria-hidden="true"></i></div>
</ul>