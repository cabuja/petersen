<div class="contentLogin">
	<div class="titleForm">LOGIN DE ACCESO</div>
	<form method="post" action="" name="form" id="form">
		<div class="contentInput">
			<input type="text" name="user" placeholder="Ingrese Usuario" />
		</div>
		<div class="contentInput">
			<input type="password" name="pass" placeholder="Ingrese Password" />
		</div>

		<div class="float">
			<div class="contentLabel">
				<label for="recordar">No cerrar Sesion&nbsp;<i class="fa fa-unlock"></i></label>
			</div>
			<div class="contentCheckbox" style="text-align: left;">
				<input type="checkbox" name="recordar" value="si" 
				class="checkbox" id="recordar"
	            <?php
	                if ($_COOKIE["recordar"]=="si")
	                {
	                    echo "checked";
	                }
	                ?>
	            />
			</div>
		</div>

		<div class="btnForm" onclick="submitForm();">
			INGRESAR <i class="fa fa-sign-in"></i>
		</div>
	</form>
	<div class="contentHelpPass">
		<a href="contrasena" target="_self" style="color:#333; text-decoration:underline;">
			Olvidaste tu contrase&ntilde;a ?
		</a>
	</div>
</div>