<div class="floatKeyPad">
	<div class="contentMenu">
		<?php
		if ($_SERVER['SCRIPT_NAME']==$_SESSION["path"]."abm/task/") {
		?>
			<div class="btnHover">
			<i class="fa fa-tasks"></i> TAREAS
			</div>
		<?php
		} else {
		?>
		<a href="<?php echo $_SESSION["path"]; ?>abm/task/" target="_self">
			<div class="btnNav">
			<i class="fa fa-tasks"></i> TAREAS
			</div>
		</a>
		<?php
		}
		?>

		<?php
		if ($_SERVER['SCRIPT_NAME']==$_SESSION["path"]."abm/download/") {
			?>
			<div class="btnHover"><i class="fa fa-file-text"></i> ARCHIVOS WEB</div>
			<?php
		} else {
		?>
			<a href="<?php echo $_SESSION["path"]; ?>abm/download/" target="_self">
				<div class="btnNav"><i class="fa fa-file-text"></i> ARCHIVOS WEB</div>
			</a>
		<?php
		}
		?>

		<?php
		if ($_SERVER['SCRIPT_NAME']==$_SESSION["path"]."abm/news/") {
		?>
			<div class="btnHover">
			<i class="fa fa-bullhorn"></i> NOTICIAS WEB
			</div>
		<?php
		} else {
		?>
		<a href="<?php echo $_SESSION["path"]; ?>abm/news/" target="_self">
			<div class="btnNav">
			<i class="fa fa-bullhorn"></i> NOTICIAS WEB
			</div>
		</a>
		<?php
		}
		?>

		<div class="btnNav">
		<i class="fa fa-users"></i> USUARIOS WEB
		</div>
		<?php
		if ($_SERVER['SCRIPT_NAME']==$_SESSION["path"]."abm/suppliers/") {
		?>
			<div class="btnHover">
			<i class="fa fa-user"></i> PROVEEDORES
			</div>
		<?php
		} else {
		?>
		<a href="<?php echo $_SESSION["path"]; ?>abm/suppliers/" target="_self">
			<div class="btnNav">
			<i class="fa fa-user"></i> PROVEEDORES
			</div>
		</a>
		<?php
		}
		?>

		<div class="btnNav">
		<i class="fa fa-th-list"></i> LISTADOS
		</div>
		<div class="btnNav">
		<i class="fa fa-cart-arrow-down"></i> PEDIDOS
		</div>

		<?php
		if ($_SERVER['SCRIPT_NAME']==$_SESSION["path"]."abm/categories/") {
			?>
			<div class="btnHover"><i class="fa fa-sitemap"></i> CATEGORIAS</div>
			<?php
		} else {
		?>
			<a href="<?php echo $_SESSION["path"]; ?>abm/categories/" target="_self">
				<div class="btnNav"><i class="fa fa-sitemap"></i> CATEGORIAS</div>
			</a>
		<?php
		}
		?>

		<?php
		if ($_SERVER['SCRIPT_NAME']==$_SESSION["path"]."abm/products/") {
			?>
			<div class="btnHover"><i class="fa fa-tags"></i> PRODUCTOS</div>
			<?php
		} else {
		?>
			<a href="<?php echo $_SESSION["path"]; ?>abm/products/" target="_self">
				<div class="btnNav"><i class="fa fa-tags"></i> PRODUCTOS</div>
			</a>
		<?php
		}
		?>

		<?php
		if ($_SERVER['SCRIPT_NAME']==$_SESSION["path"]."/") {
			?>
			<div class="btnHover"><i class="fa fa-home"></i> INICIO</div>
			<?php
		} else {
		?>
			<a href="<?php echo $_SESSION["path"]; ?>/" target="_self">
				<div class="btnNav"><i class="fa fa-home"></i> INICIO</div>
			</a>
		<?php
		}
		?>
	</div>
</div>