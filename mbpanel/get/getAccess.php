<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-material-design/4.0.2/bootstrap-material-design.css">
<?php
$_SESSION["path"] = "https://albertopetersen.com.ar/mbpanel/";

if (isset($_POST["user"]) AND isset($_POST["pass"])) {
	require_once("class/Access.class.php");
	require_once("functions/limpiaPost.php");

	$passPost=filtrado($_POST["pass"]);
	$user=filtrado($_POST["user"]);
	
	$objAccess=new Access();
	$result=$objAccess->getUserLogin($user);

	if ($row=$result->fetchObject()) {
		$id_access = $row->id_access;
		$user_access = $row->user_access;
		$pass_access = $row->pass_access;
		$permission_access = $row->permission_access;
		//echo $pass_base;
		//echo "<br>";
		$passKey = $objAccess->encrypt($passPost);
		//$passenc=md5($pass_post . "myc" . $email_usuario);
		//echo $passenc;
		//echo $passenc.": ".$pass_base;
		if ($permission_access==2 or $permission_access==1) {
			if ($pass_access==$passKey) {

				// Guardo en Cookie
				define("TIEMPOVIDA",time()+60*60*24*365);
				define("TIEMPONEGATIVO",time()-1);

				$_SESSION["id_access"]=$id_access;
				$_SESSION["user_access"]=$user_access;
				$_SESSION["pass_access"]=$pass_access;

				if ($recordar=="si") {
					setcookie("id_access",$id_access,TIEMPOVIDA);
					setcookie("recordar","si",TIEMPOVIDA);
					setcookie("pass_access",$pass_access,TIEMPOVIDA);
				}
				echo "<script>";
					echo "document.location.href ='abm/products/index.php';";
				echo "</script>";
				setcookie('id_access', $id_usuario, time() + 365 * 24 * 60 * 60);
			} else {
				echo "Contrase&ntilde;a o Usuario Incorrecto";
			}
		} else {
			echo "Usuario no habilitado";
		}
	}
}
?>